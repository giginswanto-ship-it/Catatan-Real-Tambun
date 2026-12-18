<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('budget_categories')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->date('tanggal');
            $table->string('kategori', 150);
            $table->string('item', 191);
            $table->decimal('qty', 12, 2)->default(1);
            $table->string('satuan', 50)->default('Unit');
            $table->unsignedBigInteger('harga')->default(0);
            $table->unsignedBigInteger('total')->default(0);
            $table->string('metode', 100)->nullable();
            $table->string('nota', 150)->nullable();
            $table->text('ket')->nullable();
            $table->timestamps();

            $table->index('tanggal');
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
