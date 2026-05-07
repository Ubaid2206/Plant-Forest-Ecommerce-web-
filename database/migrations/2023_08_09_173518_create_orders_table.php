<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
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
            $table->string('Country');
            $table->string('Street_Address');
            $table->string('Apartment');
            $table->string('Suburb');
            $table->string('State');
            $table->integer('Postcode');
            $table->integer('Phone');
            $table->integer("status");
            $table->string('Email_address');
            $table->string('Notes')->nullable();
            $table->integer('quantity');
            $table->unsignedBigInteger('Fk_plant');
            $table->foreign('Fk_plant')->references('id')->on('plants')->onDelete("cascade")->onUpdate("cascade");
            $table->unsignedBigInteger('Fk_user');
            $table->foreign('Fk_user')->references('id')->on('users')->onDelete("cascade")->onUpdate("cascade");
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
};
