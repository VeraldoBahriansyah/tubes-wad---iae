<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('category', 120);
            $table->unsignedBigInteger('amount'); // anggaran
            $table->date('period')->index();      // simpan sebagai tanggal 1 tiap bulan
            $table->timestamps();

            $table->unique(['user_id', 'category', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
