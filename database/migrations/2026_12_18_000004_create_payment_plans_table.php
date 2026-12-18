<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('budget_categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('vendor', 191);
            $table->string('item', 191);
            $table->string('kategori', 150);
            $table->unsignedBigInteger('total')->default(0);
            $table->unsignedBigInteger('sudah_bayar')->default(0);
            $table->date('jatuh_tempo')->nullable();
            $table->text('syarat')->nullable();
            $table->timestamps();

            $table->index('jatuh_tempo');
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_plans');
    }
};
