<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('ads') && !Schema::hasColumn('ads', 'category_values')) {
            Schema::table('ads', function (Blueprint $table) {
$table->json('category_values')->nullable()->after('description');
            });
        }
        if (!Schema::hasTable('favorites')) {
            Schema::create('favorites', function (Blueprint $table) {
$table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->foreignId('ad_id')->constrained('ads')->cascadeOnDelete();
                $table->timestamps();
$table->unique(['user_id', 'ad_id']);
            });
        }
    }
    public function down(): void {
        Schema::dropIfExists('favorites');
        if (Schema::hasTable('ads') && Schema::hasColumn('ads', 'category_values')) {
            Schema::table('ads', fn (Blueprint $table) =>$table->dropColumn('category_values'));
        }
    }
};
