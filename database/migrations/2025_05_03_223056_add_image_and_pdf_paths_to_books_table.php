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
        if (Schema::hasColumn('books', 'image_path')) {
            return;
        }

        Schema::table('books', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('id_editor');
            $table->string('pdf_path')->nullable()->after('image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('image_path');
            $table->dropColumn('pdf_path');
        });
    }
};
