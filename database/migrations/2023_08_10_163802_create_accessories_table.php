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
        Schema::create('accessories', function (Blueprint $table) {
            $table->id();
            $table->string('acessories_name');
            $table->double('acessories_price');
            $table->string('acessories_img');
            $table->string('acessories_description');
            $table->string('acessories_featured');
            $table->unsignedBigInteger('Fk_category')->nullable();
            $table->foreign('Fk_category')->references('id')->on('categories')->onDelete("cascade")->onUpdate("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accessories');
    }
};
