

<?php

use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Connection name for MongoDB.
     */
    protected $connection = 'mongodb';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Users Collection
        Schema::create('users', function (Blueprint $collection) {
            $collection->unique('email');
            $collection->index('role'); // For quick admin/user role filtering
        });

        // 2. Password Reset Tokens Collection
        Schema::create('password_reset_tokens', function (Blueprint $collection) {
            $collection->index('email');
            $collection->index('token');
        });

        // 3. Sessions Collection (if using database sessions)
        Schema::create('sessions', function (Blueprint $collection) {
            $collection->index('user_id');
            $collection->index('last_activity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};