<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('saving_goals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();

            $table->string('title');                 // Porsche GT3 RS
            $table->string('type')->default('Tabungan Bebas'); // sesuai figma
            $table->unsignedBigInteger('target_amount'); // 12000000000

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->string('image_path')->nullable();
            $table->string('note', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saving_goals');
    }
};
