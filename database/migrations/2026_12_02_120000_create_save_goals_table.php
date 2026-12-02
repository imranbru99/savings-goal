<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('save_goals', function (Blueprint $table) {
            $table->id();
            $table->string('jar');
            $table->decimal('target', 12, 2)->default(0);
            $table->decimal('saved', 12, 2)->default(0);
            $table->date('full_by')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('save_goals');
    }
};
