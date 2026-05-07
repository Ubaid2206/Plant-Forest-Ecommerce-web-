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
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->string('PlantName');
            $table->integer('PlantPrice');
            $table->string('PlantDescription');
            $table->string('PlantFeatured');
            $table->string('PlantImage');
            $table->unsignedBigInteger('Fk_category')->nullable();
            $table->foreign('Fk_category')->references('id')->on('categories')
            ->onDelete("cascade")->onUpdate("cascade");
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
        Schema::dropIfExists('plants');
    }
};
