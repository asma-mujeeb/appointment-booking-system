<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('specialization');
            $table->text('bio')->nullable();
            $table->decimal('fee', 8, 2)->default(0);
            $table->string('address')->nullable();
            $table->string('category')->default('general'); // doctor, salon, consultant
            $table->boolean('is_approved')->default(false);
            $table->integer('experience_years')->default(0);
            $table->string('consultation_duration')->default('30'); // minutes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('providers');
    }
};
