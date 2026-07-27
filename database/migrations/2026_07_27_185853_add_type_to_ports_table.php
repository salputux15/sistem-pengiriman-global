<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('ports', function (Blueprint $table) {
            $table->string('type')->default('Laut')->after('country_code'); // Laut, Udara, Darat
            $table->string('city')->nullable()->after('type');
            $table->string('description')->nullable()->after('city');
        });
    }
    public function down(): void {
        Schema::table('ports', function (Blueprint $table) {
            $table->dropColumn(['type','city','description']);
        });
    }
};
