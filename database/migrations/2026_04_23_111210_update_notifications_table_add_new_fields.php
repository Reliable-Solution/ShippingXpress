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
        Schema::table('notifications', function (Blueprint $table) {
            if (!Schema::hasColumn('notifications', 'message')) {
                $table->text('message')->nullable()->after('title');
            }
            if (!Schema::hasColumn('notifications', 'type')) {
                $table->string('type')->default('system')->after('message');
            }
            if (!Schema::hasColumn('notifications', 'is_admin_only')) {
                $table->boolean('is_admin_only')->default(false)->after('type');
            }
            if (!Schema::hasColumn('notifications', 'is_read') && Schema::hasColumn('notifications', 'read_status')) {
                $table->renameColumn('read_status', 'is_read');
            } elseif (!Schema::hasColumn('notifications', 'is_read')) {
                 $table->boolean('is_read')->default(false)->after('is_admin_only');
            }
            if (!Schema::hasColumn('notifications', 'link') && Schema::hasColumn('notifications', 'click_url')) {
                $table->renameColumn('click_url', 'link');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Reversing might be tricky if we renamed columns, but for now we focus on up
        });
    }
};
