<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippingRatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_zone_id')->constrained(); // Foriegn Key
            $table->integer('minimum_weight');
            $table->integer('maximum_weight');
            $table->enum('rate_type', [ 'Fixed', 'Slab' ])->default('Fixed');
            $table->double('fixed_rate')->default(0);
            $table->double('slab_rate')->default(0);
            $table->integer('slab')->default(0);
            $table->enum('status', [ 'Active', 'Inactive'])->default('Active');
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
        Schema::dropIfExists('shipping_rates');
    }
}
