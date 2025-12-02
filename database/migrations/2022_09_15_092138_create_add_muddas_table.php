<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddMuddasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('add_muddas', function (Blueprint $table) {
            $table->id();
            $table->string('aarthik_barsha');
            $table->string('darta_miti');
            $table->string('darta_number');
            $table->string('muddako_kisim');
            $table->string('bisaye');
            $table->integer('ward');
            $table->boolean('status')->default(true);
            $table->string('fiscal_year');
            $table->timestamps();
            $table->softDeletes(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('add_muddas');
    }
}
