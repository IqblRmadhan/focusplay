<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateChildProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_name_age_and_avatar_are_required_to_create_a_child(): void
    {
        $user = User::create([
            'name' => 'Orang Tua',
            'email' => Str::uuid().'@example.com',
            'password' => 'password',
            'role' => 'parent',
        ]);

        $response = $this
            ->actingAs($user)
            ->from(route('anak.create'))
            ->post(route('anak.store'), []);

        $response
            ->assertRedirect(route('anak.create'))
            ->assertSessionHasErrors(['nama', 'usia', 'karakter']);

        $this->assertDatabaseCount('anaks', 0);
    }
}
