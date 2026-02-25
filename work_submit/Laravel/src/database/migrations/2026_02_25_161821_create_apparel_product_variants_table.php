<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApparelProductVariantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apparel_product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apparel_product_id')
                  ->constrained('apparel_products')
                  ->onDelete('cascade');
            $table->timestamps();
            $table->string('color');
            $table->string('size');
            $table->integer('price');
            $table->integer('stock')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apparel_product_variants');
    }
}
