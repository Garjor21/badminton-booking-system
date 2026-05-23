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
       Schema::create('confirmations', function (Blueprint $table) {
    $table->id(); // idkonfirmasi
    $table->string('order_code', 100); // orderid
    $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
    $table->string('payment_method', 12); // payment
    $table->string('account_name', 25); // namarekening
    $table->date('payment_date'); // tglbayar
    $table->timestamp('submitted_at')->useCurrent(); // tglsubmit
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('confirmations');
    }
};
