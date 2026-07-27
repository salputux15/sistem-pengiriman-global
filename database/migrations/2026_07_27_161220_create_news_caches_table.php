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
        Schema::create('news_caches', function (Blueprint $table) {
            $table->id();
            $table->string("country_code")->index();
            $table->string("title");
            $table->text("description")->nullable();
            $table->string("url");
            $table->string("category")->nullable();
            $table->string("sentiment")->nullable();
            $table->decimal("sentiment_score", 5, 2)->nullable();
            $table->timestamp("published_at")->nullable();
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_caches');
    }
};
