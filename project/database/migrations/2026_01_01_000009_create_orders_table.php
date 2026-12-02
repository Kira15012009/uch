<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->nullable(); // Добавлено поле номера заказа
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_last_name', 100);
            $table->string('customer_first_name', 100);
            $table->string('customer_middle_name', 100)->nullable();
            $table->timestamp('order_date');
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamps();
            $table->index('order_date');
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};