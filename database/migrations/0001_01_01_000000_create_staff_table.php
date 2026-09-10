<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Everyone who can sign into the admin dashboard — admin, teacher, and
     * any future custom role (editor, viewer, ...) an admin creates via the
     * Roles module. Deliberately its OWN table, separate from `parents`:
     * the two audiences never share columns beyond the handful every
     * account needs (name/email/password/active-flag), and each will
     * accumulate its own role-specific data over time (teacher subject
     * specialties, admin-only settings) that has no meaning for the other.
     *
     * See App\Models\Staff and the Auth/Users modules' docblocks for how
     * this replaces the old single `users` table.
     */
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            // UUID, not an auto-incrementing integer: a sequential id leaks
            // how many accounts exist and lets one be guessed from another
            // — see App\Models\Staff's HasUuid trait.
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
