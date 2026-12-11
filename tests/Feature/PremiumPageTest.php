<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PremiumPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_premium_is_public_and_displays_the_three_packages(): void
    {
        config(['premium.qris_image_path' => null]);
        $this->assertSame(url('/premium'), route('premium.index'));

        $this->get(route('premium.index'))
            ->assertOk()
            ->assertViewIs('premium.index')
            ->assertSeeInOrder(['Starter', 'Rp9.900', '<strong>5</strong>', 'Family', 'Rp29.900', '<strong>20</strong>', 'Plus', 'Rp49.900', '<strong>40</strong>'], false)
            ->assertSee('Paling direkomendasikan')
            ->assertSee('QRIS belum tersedia')
            ->assertSee('css/premium.css')
            ->assertSee('js/premium.js')
            ->assertDontSee('Saldo analisis AI Anda');
    }

    public function test_guests_are_prompted_to_sign_in_to_choose_a_package(): void
    {
        $html = $this->get(route('premium.index'))->assertOk()->getContent();
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);

        $this->assertCount(3, $xpath->query('//article[starts-with(@class, "premium-plan")]/a[@href="'.route('login').'"]'));
        $this->assertCount(0, $xpath->query('//form[@action]'));
        $this->assertCount(0, $xpath->query('//img[contains(@src, "qris")]'));
    }

    public function test_dashboard_has_desktop_and_mobile_links_to_premium(): void
    {
        $user = new User(['name' => 'Orang Tua', 'email' => 'parent@example.test']);
        $user->id = 1;
        $user->setRelation('anaks', new Collection);

        $html = $this->actingAs($user)->get(route('dashboard'))->assertOk()->getContent();
        $dom = new \DOMDocument;
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $premiumUrl = route('premium.index');

        $this->assertCount(1, $xpath->query('//div[@class="nav-right"]/a[@class="btn-peach" and @href="'.$premiumUrl.'"]'));
        $this->assertCount(1, $xpath->query('//div[@id="mobileMenu"]/a[@class="mobile-highlight" and @href="'.$premiumUrl.'"]'));
        $this->get($premiumUrl)
            ->assertOk()
            ->assertSee(route('dashboard'))
            ->assertSee('Riwayat Pembelian')
            ->assertDontSee('Temani bermain.')
            ->assertDontSee('Saldo analisis AI Anda');
    }

    public function test_existing_public_pages_and_authenticated_route_guards_remain_available(): void
    {
        foreach (['home', 'login', 'register'] as $name) {
            $this->get(route($name))->assertOk();
        }

        foreach (['/dashboard', '/game', '/game/antar-si-domba', '/game/pasang-kartu/main', '/game/urutkan-angka/main'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
    }
}
