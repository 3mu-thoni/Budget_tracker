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
        Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->enum('type', ['income', 'expense']);
        $table->decimal('amount', 12, 2);
        $table->string('description')->nullable();
        $table->date('date');
        $table->boolean('is_recurring')->default(false)->after('date');
        $table->enum('recurring_frequency', ['daily','weekly','monthly','yearly'])->nullable()->after('is_recurring');
        $table->date('recurring_ends_at')->nullable()->after('recurring_frequency');

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
