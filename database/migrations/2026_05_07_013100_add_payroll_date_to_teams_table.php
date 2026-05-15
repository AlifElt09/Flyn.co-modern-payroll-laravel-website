<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->integer('payroll_date')->default(25); // Default day of the month
        });
    }
    public function down(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('payroll_date');
        });
    }
};
