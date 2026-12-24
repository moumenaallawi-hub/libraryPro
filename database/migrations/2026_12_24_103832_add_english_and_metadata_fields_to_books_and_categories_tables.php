<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_en')->nullable()->after('name');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->string('author_en')->nullable()->after('author');
            $table->text('description_en')->nullable()->after('description');
            $table->unsignedInteger('page_count')->nullable()->after('quantity');
            $table->unsignedSmallInteger('publication_year')->nullable()->after('page_count');
            $table->decimal('rating', 3, 2)->default(0)->after('publication_year');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_en');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'title_en',
                'author_en',
                'description_en',
                'page_count',
                'publication_year',
                'rating',
            ]);
        });
    }
};