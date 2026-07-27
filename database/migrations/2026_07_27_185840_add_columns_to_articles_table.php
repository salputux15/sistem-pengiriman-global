<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('title');
            $table->string('excerpt', 300)->nullable()->after('slug');
            $table->string('cover_image')->nullable()->after('excerpt');
            $table->string('category')->default('Umum')->after('cover_image');
            $table->string('status')->default('draft')->after('category'); // draft | published
            $table->timestamp('published_at')->nullable()->after('status');
            $table->unsignedBigInteger('user_id')->nullable()->after('published_at');
        });
    }
    public function down(): void {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn(['slug','excerpt','cover_image','category','status','published_at','user_id']);
        });
    }
};
