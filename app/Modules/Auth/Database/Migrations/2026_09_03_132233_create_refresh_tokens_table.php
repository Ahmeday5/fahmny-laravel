<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Polymorphic (`authenticatable_type` + `authenticatable_id`), not a
     * hard `user_id` foreign key — a refresh token can belong to either a
     * `Staff` or a `ParentAccount` account now that those are two separate
     * tables (see App\Models\Staff / App\Models\ParentAccount and the
     * "one users table" → "staff + parents" split). No `constrained()`/
     * `cascadeOnDelete()` FK either: a morph column can't reference two
     * different tables at once, so cleanup on account deletion is handled
     * in application code (see UserService::delete) instead of the DB.
     */
    public function up(): void
    {
        Schema::create('refresh_tokens', function (Blueprint $table) {
            $table->id();
            // Creates authenticatable_type + authenticatable_id (uuid) plus
            // its own index on both columns together.
            $table->uuidMorphs('authenticatable');
            $table->string('token', 64)->unique();
            $table->string('device_name')->nullable();
            $table->timestamp('expires_at')->index();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refresh_tokens');
    }
};
