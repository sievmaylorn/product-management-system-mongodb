<?php

// database/migrations/2026_01_01_000003_create_personal_access_tokens_collection.php
use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $collection) {
            // Ensure API tokens are unique
            $collection->unique('token');
            
            // Compound index to look up tokens associated with a user quickly
            $collection->index(['tokenable_type', 'tokenable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};