<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatApparelProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apparel_product', function (Blueprint $table){
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->string('size');
            $table->string('color');
            $table->timestamps();
            $table->foreignId('category_id')
                  ->constrained('apparel_categories')
                  ->onDelete('cascade');
         });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apparel_product');
    }
}
