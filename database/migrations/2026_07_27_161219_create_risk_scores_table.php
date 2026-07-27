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
        Schema::create('risk_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId("country_id")->constrained()->onDelete("cascade");
            $table->decimal("weather_risk", 5, 2)->nullable();
            $table->decimal("inflation_risk", 5, 2)->nullable();
            $table->decimal("exchange_rate_risk", 5, 2)->nullable();
            $table->decimal("news_risk", 5, 2)->nullable();
            $table->decimal("total_risk", 5, 2)->nullable();
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_scores');
    }
};
