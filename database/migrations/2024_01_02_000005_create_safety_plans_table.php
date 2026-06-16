<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('question_one')->nullable();
            $table->text('question_two')->nullable();
            $table->text('thinking_feelings')->nullable();
            $table->text('self_help')->nullable();
            $table->text('others_help')->nullable();
            $table->text('close_people_list')->nullable();
            $table->text('close_friends_thoughts')->nullable();
            $table->text('phone_calls')->nullable();
            $table->text('protected_places')->nullable();
            $table->date('date');
            $table->string('time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('safety_plans');
    }
};
