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
        Schema::table('contact_messages', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_messages', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            }
            if (!Schema::hasColumn('contact_messages', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('contact_messages', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('contact_messages', 'subject')) {
                $table->string('subject')->nullable();
            }
            if (!Schema::hasColumn('contact_messages', 'message')) {
                $table->text('message')->nullable();
            }
            if (!Schema::hasColumn('contact_messages', 'status')) {
                $table->string('status')->default('open'); // open, in_progress, resolved
            }
            if (!Schema::hasColumn('contact_messages', 'is_read')) {
                $table->boolean('is_read')->default(false);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'name', 'email', 'subject', 'message', 'status', 'is_read']);
        });
    }
};
