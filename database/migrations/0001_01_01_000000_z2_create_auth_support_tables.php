<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Framework-level tables that aren't specific to staff or parents —
     * split out of the old single `create_users_table` migration when the
     * `users` table itself was split into `staff` + `parents`.
     *
     * `password_reset_tokens` is keyed by email (not a user id), so it
     * naturally works for either audience without a `user_type` column.
     * `sessions` never had a real foreign-key constraint on `user_id` to
     * begin with (a session outliving its user isn't a hard DB error by
     * design) — its `user_id` column stays untyped-to-either-table on
     * purpose, same as before the split.
     */
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->uuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
