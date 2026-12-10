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
        Schema::table('users', function (Blueprint $table) {
           $table->timestamp('last_login_at')->nullable()->after('remember_token');
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->integer('viewed_count')->default(0)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('last_login_at');
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropColumn('viewed_count');
        });
    }
};
