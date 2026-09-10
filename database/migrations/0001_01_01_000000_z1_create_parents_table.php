<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Parents — the public site's own users, entirely separate from
     * `staff`. Self-registered via POST /api/auth/register, never created
     * or provisioned by an admin (see App\Models\ParentAccount).
     *
     * Kept as its own table (not a row in `staff` with a "parent" role)
     * because a parent will accumulate its own data (children, bookings,
     * payment history) that has no meaning for staff, and vice versa —
     * splitting now, before either side has real data, is far cheaper
     * than migrating a shared table later.
     */
    public function up(): void
    {
        Schema::create('parents', function (Blueprint $table) {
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
        Schema::dropIfExists('parents');
    }
};
