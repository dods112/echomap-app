<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('location_stories', function (Blueprint $table) {
            $table->string('source', 12)->default('template')->after('quote_author');
        });
    }

    public function down(): void
    {
        Schema::table('location_stories', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};