<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop old image column if exists
            if (Schema::hasColumn('products', 'image')) {
                $table->dropColumn('image');
            }
            // Add new images column (JSON array)
            $table->json('images')->nullable()->after('condition');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('images');
            $table->text('image')->nullable();
        });
    }
};