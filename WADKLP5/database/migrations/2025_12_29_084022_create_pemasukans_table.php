<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pemasukans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');

            $table->string('kategori');
            $table->string('metode');
            $table->date('tanggal');
            $table->bigInteger('nominal');
            $table->text('catatan')->nullable();
        
            $table->timestamps();
        });        
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasukans');
    }
};
