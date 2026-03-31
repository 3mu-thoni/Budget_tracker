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
        Schema::table('transactions', function (Blueprint $table) {
            $table->boolean('is_recurring')->default(false)->after('date');
            $table->enum('recurring_frequency', ['daily','weekly','monthly','yearly'])->nullable()->after('is_recurring');
            $table->date('recurring_ends_at')->nullable()->after('recurring_frequency');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
           $table->dropColumn(['is_recurring', 'recurring_frequency', 'recurring_ends_at']);  
        });
    }
};
