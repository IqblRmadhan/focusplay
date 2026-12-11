<?php

namespace Tests\Feature;

use App\Models\PremiumOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PremiumOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        config(['premium.qris_image_path' => null]);
    }

    public function test_packages_create_unique_orders_using_only_server_prices_and_credits(): void
    {
        $user = $this->signIn();
        $this->get(route('premium.index'))->assertOk()
            ->assertSee(route('premium.orders.index'))
            ->assertSee(route('premium.orders.store'));

        foreach ([
            'starter' => ['Starter', 9900, 5],
            'family' => ['Family', 29900, 20],
            'plus' => ['Plus', 49900, 40],
        ] as $code => [$name, $price, $credits]) {
            $response = $this->post(route('premium.orders.store'), [
                'package' => $code,
                'price' => 1,
                'credits' => 100000,
                'status' => 'approved',
                'user_id' => $user->id + 1,
                'payment_method' => 'other',
            ]);
            $order = $user->premiumOrders()->latest('id')->firstOrFail();
            $response->assertRedirect(route('premium.orders.show', $order->order_number));
            $this->assertSame($code, $order->package_code);
            $this->assertSame($name, $order->package_name);
            $this->assertSame($price, $order->price);
            $this->assertSame($credits, $order->credits);
            $this->assertSame('qris', $order->payment_method);
            $this->assertSame('pending_payment', $order->status);
        }

        $this->assertCount(3, PremiumOrder::query()->distinct()->pluck('order_number'));
        $this->postJson(route('premium.orders.store'), ['package' => 'unknown'])->assertUnprocessable();
        $this->assertDatabaseCount('premium_orders', 3);
        $this->assertDatabaseCount('ai_credit_wallets', 0);
        $this->assertDatabaseCount('ai_credit_transactions', 0);
    }

    public function test_missing_qris_allows_order_creation_but_blocks_payment_proof(): void
    {
        $this->signIn();
        config(['premium.qris_image_path' => 'premium/qris/missing.png']);
        $order = $this->createOrder();
        $checkout = route('premium.orders.show', $order->order_number);

        $this->get($checkout)->assertOk()->assertSee('QRIS belum tersedia')->assertDontSee('name="proof"', false);
        $this->get(route('premium.orders.qris', $order->order_number))->assertNotFound();
        $this->from($checkout)->post(route('premium.orders.proof', $order->order_number), [
            'proof' => UploadedFile::fake()->image('proof.png'),
        ])->assertRedirect($checkout)->assertSessionHasErrors('proof');

        $this->assertSame('pending_payment', $order->fresh()->status);
        $this->assertNull($order->fresh()->payment_proof_path);
        $this->assertSame([], Storage::disk('local')->allFiles('premium/proofs'));
    }

    public function test_upload_is_private_and_moves_order_to_verification_without_adding_credit(): void
    {
        $user = $this->signIn();
        $wallet = $user->aiCreditWallet()->firstOrCreate();
        $this->configureQrisImage();
        $order = $this->createOrder();
        $checkout = route('premium.orders.show', $order->order_number);
        $proofUrl = route('premium.orders.proof', $order->order_number);
        $qrisUrl = route('premium.orders.qris', $order->order_number);

        $this->get($qrisUrl)->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get($checkout)->assertOk()->assertSee($qrisUrl)->assertSee('name="_token"', false);
        $this->from($checkout)->post($proofUrl, [
            'proof' => UploadedFile::fake()->image('my-receipt.png'),
            'paid_at' => '2026-11-22T10:30',
            'status' => 'approved',
            'credits' => 100,
            'payment_proof_path' => 'public/test.png',
        ])->assertRedirect($checkout)->assertSessionHas('premium_success');

        $order->refresh();
        $this->assertSame('pending_verification', $order->status);
        $this->assertSame('2026-11-22 10:30', $order->claimed_paid_at->format('Y-m-d H:i'));
        $this->assertMatchesRegularExpression('~^premium/proofs/[a-zA-Z0-9]{40}\.png$~', $order->payment_proof_path);
        Storage::disk('local')->assertExists($order->payment_proof_path);
        $this->get($checkout)->assertOk()->assertSee('Menunggu pemeriksaan admin')
            ->assertDontSee($order->payment_proof_path)
            ->assertDontSee('name="proof"', false);
        $this->get($qrisUrl)->assertNotFound();
        $this->assertSame(0, $wallet->fresh()->balance);
        $this->assertSame(0, $user->aiCreditWallet()->value('balance'));
        $this->assertDatabaseCount('ai_credit_transactions', 0);

        foreach (['pending_verification', 'approved'] as $status) {
            PremiumOrder::whereKey($order->id)->update(['status' => $status]);
            $this->post($proofUrl, [
                'proof' => UploadedFile::fake()->image('duplicate.png'), 'paid_at' => '2026-11-22T10:30',
            ])->assertRedirect($checkout)->assertSessionHasErrors('proof');
            $this->assertSame($status, $order->fresh()->status);
        }

        $this->assertSame([$order->payment_proof_path], Storage::disk('local')->allFiles('premium/proofs'));
    }

    public function test_rejects_non_images_including_files_with_a_forged_extension_and_oversized_images(): void
    {
        $this->signIn();
        $this->configureQrisImage();
        $order = $this->createOrder();
        $proofUrl = route('premium.orders.proof', $order->order_number);
        $forged = UploadedFile::fake()->createWithContent('forged.png', 'This is plain text.');

        foreach ([
            new UploadedFile($forged->getPathname(), 'forged.png', 'image/png', null, true),
            UploadedFile::fake()->image('large.png')->size(2049),
            UploadedFile::fake()->image('unsupported.gif'),
        ] as $file) {
            $this->postJson($proofUrl, ['proof' => $file, 'paid_at' => '2026-11-22T10:30'])
                ->assertUnprocessable()->assertJsonValidationErrors('proof');
        }

        $this->postJson($proofUrl, ['proof' => UploadedFile::fake()->image('proof.webp'), 'paid_at' => 'invalid'])
            ->assertUnprocessable()->assertJsonValidationErrors('paid_at');
        $this->assertSame('pending_payment', $order->fresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('premium/proofs'));
    }

    public function test_order_detail_qris_upload_and_history_are_restricted_to_the_owner(): void
    {
        $this->signIn();
        $this->configureQrisImage();
        $order = $this->createOrder();
        $this->get(route('premium.orders.index'))->assertOk()->assertSee($order->order_number);

        $this->signIn('other');
        $this->get(route('premium.orders.index'))->assertOk()->assertDontSee($order->order_number);
        $this->get(route('premium.orders.show', $order->order_number))->assertNotFound();
        $this->get(route('premium.orders.qris', $order->order_number))->assertNotFound();
        $this->post(route('premium.orders.proof', $order->order_number))->assertNotFound();
        $this->assertSame('pending_payment', $order->fresh()->status);
    }

    public function test_guests_cannot_create_order_or_list_history(): void
    {
        $this->post(route('premium.orders.store'), ['package' => 'starter'])->assertRedirect(route('login'));
        $this->get(route('premium.orders.index'))->assertRedirect(route('login'));
        $this->assertDatabaseCount('premium_orders', 0);
    }

    public function test_creation_and_upload_are_rate_limited(): void
    {
        $this->signIn();
        $order = $this->createOrder();
        for ($attempt = 0; $attempt < 9; $attempt++) {
            $this->post(route('premium.orders.store'), ['package' => 'starter'])->assertRedirect();
        }
        $this->postJson(route('premium.orders.store'), ['package' => 'starter'])->assertTooManyRequests();

        $this->configureQrisImage();
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->postJson(route('premium.orders.proof', $order->order_number))->assertUnprocessable();
        }
        $this->postJson(route('premium.orders.proof', $order->order_number))->assertTooManyRequests();
    }

    private function signIn(string $name = 'parent'): User
    {
        $user = User::create([
            'name' => $name, 'email' => $name.'@example.test', 'password' => 'unused-password',
        ]);
        $this->actingAs($user);

        return $user;
    }

    private function createOrder(): PremiumOrder
    {
        $this->post(route('premium.orders.store'), ['package' => 'starter'])->assertRedirect();

        return PremiumOrder::latest('id')->firstOrFail();
    }

    private function configureQrisImage(): void
    {
        $path = 'premium/qris/test-image.png';
        $image = UploadedFile::fake()->image('test-image.png');
        Storage::disk('local')->put($path, file_get_contents($image->getPathname()));
        config(['premium.qris_image_path' => $path]);
    }
}
