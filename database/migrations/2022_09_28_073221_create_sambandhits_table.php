<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSambandhitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sambandhits', function (Blueprint $table) {
            $table->id();
            $table->string('case_prakar');
            $table->string('nibedan_id');
            $table->string('sambandhit_prakar');
           $table->text('sambandhit_full_name');
           // $table->string('sambandhit_Mname');
           // $table->string('sambandhit_Lname');
           $table->integer('sambandhit_age');
           $table->string('sambandhit_phone');
           // $table->string('sambandhit_province');
           // $table->string('sambandhit_district');
           $table->string('sambandhit_municipality');
           $table->string('sambandhit_ward');
           $table->string('sambandhit_tole');
           $table->string('sambandhit_father_name');
           $table->string('sambandhit_bajeko_name');
           $table->string('sambandhit_citizenship_no');
           $table->string('sambandhit_NagariktaJari_Miti');
           $table->string('sambandhit_Nagariktajari_jilla');

           $table->string('sambandhit_sastha_name');
           $table->string('sambandhit_sastha_darta_no');
           $table->string('sambandhit_sastha_darta_miti');
           $table->string('sambandhit_sastha_darta_karyelaye');
           $table->string('sambandhit_sastha_municipality');
           // $table->string('sambandhit_sastha_province');
           // $table->string('sambandhit_sastha_district');
           $table->string('sambandhit_sastha_ward');
           $table->string('sambandhit_sastha_tole');
           $table->string('sambandhit_sastha_phone');
           $table->string('fiscal_year');
           $table->boolean('status')->default(true);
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
        Schema::dropIfExists('sambandhits');
    }
}
