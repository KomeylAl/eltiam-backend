<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_problems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('problem');
            $table->text('reason')->nullable();
            $table->text('solutions')->nullable();
            $table->text('evaluations')->nullable();
            $table->integer('bestindex')->nullable();
            $table->text('plan')->nullable();
            $table->date('date');
            $table->string('time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_problems');
    }
};
