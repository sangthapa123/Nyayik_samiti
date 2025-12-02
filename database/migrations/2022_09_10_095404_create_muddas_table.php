<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMuddasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('muddas', function (Blueprint $table) {
            $table->id();
            $table->string('darta_miti_dekhi');
            $table->string('darta_miti_samma');
            $table->string('aarthik_barsha');
            $table->string('darta_number');
            $table->string('bisaye');
            $table->string('muddako_kisim');
            $table->string('muddako_stithi');
            $table->string('ward');
            $table->string('pakshya');
            $table->string('bipakshya');
            $table->boolean('status')->default(true);
            $table->string('fiscal_year');
            $table->softDeletes();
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
        Schema::dropIfExists('muddas');
    }
}
