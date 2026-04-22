<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained()->onDelete('cascade');
    $table->decimal('amount_paid', 8, 2);
    $table->string('status')->default('unpaid');
    $table->timestamps();
});
    }
    public function down() {
        Schema::dropIfExists('payments');
    }
};