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
        Schema::table('blockchain_blocks', function (Blueprint $table) {
            if (!Schema::hasColumn('blockchain_blocks', 'vote_id')) {
                $table->foreignId('vote_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('votes')
                    ->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blockchain_blocks', function (Blueprint $table) {
            if (Schema::hasColumn('blockchain_blocks', 'vote_id')) {
                $table->dropForeign(['vote_id']);
                $table->dropColumn('vote_id');
            }
        });
    }
};