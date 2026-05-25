<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_id')->constrained('jobs')->cascadeOnDelete();
            $table->decimal('proposed_price', 12, 2);
            $table->string('estimated_delivery_time');
            $table->text('cover_letter');
            $table->text('relevant_experience');
            $table->timestamps();

            $table->unique(['user_id', 'job_id']);
            $table->index('user_id');
            $table->index('job_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
