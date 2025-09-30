<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('animals', function (Blueprint $table) {
            $table->id();
            $table->string('species'); // Вид
            $table->string('name');    // Имя
            $table->unsignedInteger('age'); // Возраст
            $table->text('description')->nullable(); // Описание
            $table->foreignId('cage_id')->constrained()->onDelete('cascade'); // Клетка
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('animals');
    }
};
