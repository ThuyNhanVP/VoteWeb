<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blockchain_blocks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('index')->default(0);
            $table->timestamp('timestamp')->useCurrent();
            $table->foreignId('election_id')->nullable()->constrained('elections')->onDelete('set null');
            $table->string('voter_hash')->nullable();
            $table->foreignId('candidate_id')->nullable()->constrained('candidates')->onDelete('set null');
            $table->string('previous_hash')->nullable();
            $table->unsignedBigInteger('nonce')->default(0);
            $table->string('hash')->unique();
            $table->string('difficulty')->default('0000');
            $table->integer('mining_time')->nullable()->comment('mining time in seconds');
            $table->timestamps();

            $table->index(['index']);
            $table->index(['hash']);
            $table->index(['previous_hash']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blockchain_blocks');
    }
};