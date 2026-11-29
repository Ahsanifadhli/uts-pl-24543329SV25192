<?php

namespace Tests\Feature;

use App\Models\Catatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritTest extends TestCase
{
    use RefreshDatabase;

    public function test_favorit_keempat_ditolak_dengan_422(): void
    {
        $user = User::factory()->create();
        $catatans = Catatan::factory()->count(4)->for($user)->create();

        // Tiga catatan pertama berhasil ditandai sebagai favorit.
        foreach ($catatans->take(3) as $catatan) {
            $this->actingAs($user)
                ->postJson("/api/catatan/{$catatan->id}/favorit")
                ->assertStatus(201);
        }

        // Catatan favorit keempat melewati batas tiga dan ditolak.
        $this->actingAs($user)
            ->postJson("/api/catatan/{$catatans[3]->id}/favorit")
            ->assertStatus(422);

        // Jumlah favorit pengguna tetap tiga.
        $this->assertDatabaseCount('favorits', 3);
    }

    public function test_tidak_bisa_memfavoritkan_catatan_milik_orang_lain(): void
    {
        $user = User::factory()->create();
        $orangLain = User::factory()->create();
        $catatanOrangLain = Catatan::factory()->for($orangLain)->create();

        $this->actingAs($user)
            ->postJson("/api/catatan/{$catatanOrangLain->id}/favorit")
            ->assertStatus(404);

        $this->assertDatabaseCount('favorits', 0);
    }

    public function test_catatan_yang_sama_tidak_bisa_difavoritkan_dua_kali(): void
    {
        $user = User::factory()->create();
        $catatan = Catatan::factory()->for($user)->create();

        // Favorit pertama berhasil.
        $this->actingAs($user)
            ->postJson("/api/catatan/{$catatan->id}/favorit")
            ->assertStatus(201);

        // Favorit kedua atas catatan yang sama ditolak.
        $this->actingAs($user)
            ->postJson("/api/catatan/{$catatan->id}/favorit")
            ->assertStatus(409);

        $this->assertDatabaseCount('favorits', 1);
    }
}
