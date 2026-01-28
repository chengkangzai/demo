<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['referrer_id', 'referred_user_id', 'team_id']);
            $table->index(['referrer_id', 'team_id']);
            $table->index(['referred_user_id', 'team_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referrals');
    }
};
