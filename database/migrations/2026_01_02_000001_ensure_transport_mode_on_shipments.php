<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('shipments') && ! Schema::hasColumn('shipments', 'transport_mode')) {
            Schema::table('shipments', function (Blueprint $table) {
                $table->enum('transport_mode', ['land', 'air', 'sea'])->default('air')->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('shipments') && Schema::hasColumn('shipments', 'transport_mode')) {
            Schema::table('shipments', function (Blueprint $table) {
                $table->dropColumn('transport_mode');
            });
        }
    }
};
