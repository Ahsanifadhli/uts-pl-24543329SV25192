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
}
