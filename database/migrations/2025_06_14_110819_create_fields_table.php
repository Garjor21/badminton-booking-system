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
        Schema::create('fields', function (Blueprint $table) {
    $table->id(); // ID_lapangan
    $table->string('name', 100); // namalapangan
    $table->string('image', 100)->nullable(); // gambar
    $table->string('description', 200)->nullable();
    $table->integer('rate')->default(0); // rating
    $table->decimal('price', 10, 2); // hargasewa
    $table->timestamps(); // termasuk tgldibuat
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
