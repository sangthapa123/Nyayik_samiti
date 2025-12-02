<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDateFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('date_files', function (Blueprint $table) {
            $table->id();
            $table->string('nibedan_id');
            $table->string('tarekh_miti');
            $table->string('myad_jari_miti');
            $table->string('myad_bujheko_miti');
            $table->string('pesi_miti');
            $table->string('faisala_miti');
            $table->string('nibedan_baris');
            $table->string('nagariktako_pratilipi');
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
        Schema::dropIfExists('date_files');
    }
}
