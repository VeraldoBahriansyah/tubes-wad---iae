<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreignId('account_id')->constrained('accounts')->cascadeOnDelete();

            $table->date('tanggal');
            $table->string('kategori', 100);
            $table->string('metode', 50)->default('Tunai');
            $table->decimal('nominal', 15, 2);
            $table->string('catatan', 500)->nullable();

            $table->timestamps();

            $table->index(['user_id', 'tanggal']);
            $table->index(['user_id', 'account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
