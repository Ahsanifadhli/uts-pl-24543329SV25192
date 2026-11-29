<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorits', function (Blueprint $table) {
            $table->id();
            // Favorit selalu terikat pada pengguna dan catatan yang nyata.
            // Jika pengguna atau catatannya dihapus, baris favorit ikut terhapus.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('catatan_id')->constrained('catatans')->cascadeOnDelete();
            $table->timestamps();

            // Satu pengguna tidak boleh menandai catatan yang sama lebih dari sekali.
            // Aturan ini ditegakkan langsung oleh database.
            $table->unique(['user_id', 'catatan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorits');
    }
};
