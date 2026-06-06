<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class NavbarAlignmentTest extends TestCase
{
    public function test_page_navbars_use_the_shared_desktop_alignment(): void
    {
        $stylesheets = [
            'anak-bermain.css',
            'anak-create.css',
            'anak-index.css',
            'auth-login.css',
            'auth-pilih-peran.css',
            'auth-register.css',
            'dashboard.css',
            'game-show.css',
            'home.css',
        ];

        foreach ($stylesheets as $stylesheet) {
            $css = file_get_contents(dirname(__DIR__, 2)."/public/css/{$stylesheet}");

            $this->assertStringContainsString(
                'width: min(calc(100% - 48px), 1180px);',
                $css,
                "Navbar {$stylesheet} tidak menggunakan alignment desktop yang konsisten."
            );
        }
    }

    public function test_wide_page_containers_match_the_navbar_width(): void
    {
        foreach (['anak-index.css', 'dashboard.css'] as $stylesheet) {
            $css = file_get_contents(dirname(__DIR__, 2)."/public/css/{$stylesheet}");

            $this->assertStringContainsString(
                'max-width: 1180px;',
                $css,
                "Container {$stylesheet} tidak sejajar dengan navbar."
            );
        }
    }
}
