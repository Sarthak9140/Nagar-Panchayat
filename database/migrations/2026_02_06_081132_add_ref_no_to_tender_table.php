<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('_tender', function (Blueprint $table) {
            $table->string('ref_no')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('_tender', function (Blueprint $table) {
            $table->dropColumn('ref_no');
        });
    }
};
