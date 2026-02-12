<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('_tender', function (Blueprint $table) {
        $table->renameColumn('image', 'tender_file');
    });
}

public function down(): void
{
    Schema::table('_tender', function (Blueprint $table) {
        $table->renameColumn('tender_file', 'image');
    });
}

};
