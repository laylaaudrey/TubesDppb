<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'location')) {
                $table->string('location')->nullable()->after('content');
            }
            if (!Schema::hasColumn('news', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('location');
            }
            if (!Schema::hasColumn('news', 'status')) {
                $table->string('status')->default('pending')->after('photo_path');
                // pending | approved | rejected
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['location', 'photo_path', 'status']);
        });
    }
};
