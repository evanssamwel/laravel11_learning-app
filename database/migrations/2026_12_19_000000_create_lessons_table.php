<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('module');
            $table->unsignedSmallInteger('module_order');
            $table->unsignedSmallInteger('position');
            $table->string('title');
            $table->text('summary');
            $table->longText('content');
            $table->longText('code_example')->nullable();
            $table->text('exercise');
            $table->unsignedTinyInteger('duration_minutes')->default(5);
            $table->timestamps();

            $table->unique(['module_order', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
