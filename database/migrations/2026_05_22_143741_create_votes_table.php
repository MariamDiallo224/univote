<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('sondage_id')->constrained('sondages')->onDelete('cascade');
            $table->foreignId('option_id')->constrained('options')->onDelete('cascade');
            $table->timestamp('date_vote')->useCurrent();

            // ⚠️ 1 seul vote par utilisateur par sondage
            $table->unique(['user_id', 'sondage_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
