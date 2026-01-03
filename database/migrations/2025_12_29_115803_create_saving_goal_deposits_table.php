<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('saving_goal_deposits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();

            $table->unsignedBigInteger('saving_goal_id')->index();
            $table->unsignedBigInteger('account_id')->nullable()->index(); // relasi akun keuangan

            $table->unsignedBigInteger('amount'); // nominal tabungan
            $table->date('date');                 // waktu menabung
            $table->string('method', 30)->default('Simpan'); // Simpan / Transfer
            $table->string('note', 255)->nullable();

            $table->timestamps();

            $table->foreign('saving_goal_id')->references('id')->on('saving_goals')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saving_goal_deposits');
    }
};
    