<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('books', 'published_year')) {
            Schema::table('books', function (Blueprint $table) {
                $table->year('published_year')->nullable();
            });
        }

        if (Schema::hasColumn('books', 'year') && Schema::hasColumn('books', 'published_year')) {
            DB::table('books')
                ->whereNotNull('year')
                ->update(['published_year' => DB::raw('year')]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('books', 'published_year')) {
            Schema::table('books', function (Blueprint $table) {
                $table->dropColumn('published_year');
            });
        }
    }
};
