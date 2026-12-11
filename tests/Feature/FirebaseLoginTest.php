<?php

namespace Tests\Feature;

use App\Models\User;
use Beste\Clock\SystemClock;
use DateTimeImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Kreait\Firebase\JWT\Action\VerifyIdToken\WithLcobucciJWT;
use Kreait\Firebase\JWT\Contract\Keys;
use Kreait\Firebase\JWT\IdTokenVerifier;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Rsa\Sha256;
use Tests\TestCase;

class FirebaseLoginTest extends TestCase
{
    use RefreshDatabase;

    private static ?string $privateKey = null;
    private static string $publicKey;

    protected function setUp(): void
    {
        parent::setUp();

        if (self::$privateKey === null) {
            $options = ['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
            $opensslConfig = dirname(PHP_BINARY).'/extras/ssl/openssl.cnf';

            if (is_file($opensslConfig)) {
                $options['config'] = $opensslConfig;
            }

            $key = openssl_pkey_new($options);
            openssl_pkey_export($key, self::$privateKey, null, $options);
            self::$publicKey = openssl_pkey_get_details($key)['key'];
        }

        $keys = new class(self::$publicKey) implements Keys {
            public function __construct(private readonly string $publicKey) {}

            public function all(): array
            {
                return ['test-key' => $this->publicKey];
            }
        };

        $this->app->instance(IdTokenVerifier::class, new IdTokenVerifier(
            new WithLcobucciJWT('focusplay-20eb1', $keys, SystemClock::create()),
        ));
    }

    public function test_email_account_from_original_project_can_log_in_without_new_project_credentials(): void
    {
        config(['firebase.projects.app.credentials' => 'storage/app/firebase/missing-test-credentials.json']);

        $this->postJson(route('firebase.login'), ['idToken' => $this->signedToken(), 'is_admin' => true, 'role' => 'admin'])
            ->assertOk()
            ->assertJson(['success' => true, 'redirect' => route('pilih-peran')]);

        $user = User::where('firebase_uid', 'parent-uid')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('password', $user->provider);
        $this->assertFalse($user->is_admin);
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('pilih-peran'))->assertOk();
    }

    public function test_google_account_from_original_project_can_log_in(): void
    {
        $this->postJson(route('firebase.login'), ['idToken' => $this->signedToken(provider: 'google.com')])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['firebase_uid' => 'parent-uid', 'provider' => 'google.com']);
    }

    public function test_login_does_not_replace_an_existing_users_password_or_role(): void
    {
        $user = User::create([
            'firebase_uid' => 'parent-uid',
            'name' => 'Orang Tua',
            'email' => 'parent@example.com',
            'password' => Hash::make('existing-password'),
            'role' => 'admin',
        ]);
        $user->is_admin = true;
        $user->save();
        $passwordHash = $user->password;

        $this->postJson(route('firebase.login'), ['idToken' => $this->signedToken()])->assertOk();

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($passwordHash, $user->fresh()->password);
        $this->assertSame('admin', $user->fresh()->role);
        $this->assertTrue($user->fresh()->is_admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_a_signed_token_from_a_different_project_is_rejected(): void
    {
        $this->postJson(route('firebase.login'), ['idToken' => $this->signedToken(project: 'focusplay-86762')])
            ->assertUnauthorized()
            ->assertJson(['success' => false]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_expired_tokens_are_rejected(): void
    {
        $this->postJson(route('firebase.login'), ['idToken' => $this->signedToken(expired: true)])
            ->assertUnauthorized()
            ->assertJson(['success' => false]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_a_token_with_a_tampered_signature_is_rejected(): void
    {
        $parts = explode('.', $this->signedToken());
        $parts[2][0] = $parts[2][0] === 'A' ? 'B' : 'A';

        $this->postJson(route('firebase.login'), ['idToken' => implode('.', $parts)])
            ->assertUnauthorized()
            ->assertJson(['success' => false]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_invalid_token_input_is_rejected_without_creating_a_session(): void
    {
        $this->postJson(route('firebase.login'), ['idToken' => ['not-a-token']])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('idToken');

        $this->postJson(route('firebase.login'), ['idToken' => 'not-a-token'])
            ->assertUnauthorized()
            ->assertJson(['success' => false]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_and_registration_use_the_shared_web_configuration(): void
    {
        config(['firebase.web' => [
            'apiKey' => 'test-web-key',
            'authDomain' => 'focusplay-20eb1.firebaseapp.com',
            'projectId' => 'focusplay-20eb1',
            'appId' => 'test-web-app',
        ]]);

        foreach (['login', 'register'] as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('"projectId":"focusplay-20eb1"', false)
                ->assertSee('"apiKey":"test-web-key"', false)
                ->assertDontSee('focusplay-86762');
        }
    }

    private function signedToken(string $project = 'focusplay-20eb1', string $provider = 'password', bool $expired = false): string
    {
        $config = Configuration::forAsymmetricSigner(
            new Sha256(),
            InMemory::plainText(self::$privateKey),
            InMemory::plainText(self::$publicKey),
        );
        $now = new DateTimeImmutable();

        return $config->builder()
            ->withHeader('kid', 'test-key')
            ->issuedBy('https://securetoken.google.com/'.$project)
            ->permittedFor($project)
            ->relatedTo('parent-uid')
            ->issuedAt($now->modify('-1 hour'))
            ->expiresAt($now->modify($expired ? '-1 minute' : '+1 hour'))
            ->withClaim('auth_time', $now->modify('-1 hour')->getTimestamp())
            ->withClaim('name', 'Orang Tua')
            ->withClaim('email', 'parent@example.com')
            ->withClaim('firebase', ['sign_in_provider' => $provider])
            ->getToken($config->signer(), $config->signingKey())
            ->toString();
    }
}
