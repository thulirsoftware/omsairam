<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id'); // Foriegn Key
            $table->foreignId('address_id')->nullable(); // Foriegn Key
            $table->foreignId('shipping_rate_id')->nullable(); // Foriegn Key
            $table->integer('items');
            $table->double('sub_total');
            $table->foreignId('promo_code_id')->nullable(); // Foriegn Key
            $table->double('discount_percent')->default(0);
            $table->double('discount_amount')->default(0);
            $table->double('tax')->default(0);
            $table->double('shipping_charge')->default(0);
            $table->double('net_amount');
            $table->string('tracking_number')->nullable();
            $table->string('courier')->nullable();
            $table->enum('status', [ 'Created', 'Paid', 'Cancelled' ])->default('Created');
            $table->enum('delivery_status', [ 'Not Applicable', 'Order Received', 'Processed', 'Shipped', 'Delivered' ])->default('Not Applicable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
