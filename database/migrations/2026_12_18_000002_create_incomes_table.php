<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->date('tanggal');
            $table->string('sumber', 191);
            $table->string('kategori', 100);
            $table->unsignedBigInteger('jumlah')->default(0);
            $table->string('metode', 100)->nullable();
            $table->string('ref', 120)->nullable();
            $table->text('ket')->nullable();
            $table->timestamps();

            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
