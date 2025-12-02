<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBiPakshyasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bi_pakshyas', function (Blueprint $table) {
            $table->id();
             $table->string('case_prakar');
             $table->string('nibedan_id');
             $table->string('bipakshya_prakar');
            $table->text('bipakshya_full_name');
            // $table->string('pakshya_Mname');
            // $table->string('pakshya_Lname');
            $table->integer('bipakshya_age');
            $table->string('bipakshya_phone');
            // $table->string('pakshya_province');
            // $table->string('pakshya_district');
            $table->string('bipakshya_municipality');
            $table->string('bipakshya_ward');
            $table->string('bipakshya_tole');
            $table->string('bipakshya_father_name');
            $table->string('bipakshya_bajeko_name');
            $table->string('bipakshya_citizenship_no');
            $table->string('bipakshya_NagariktaJari_Miti');
            $table->string('bipakshya_Nagariktajari_jilla');

            $table->string('bipakshya_sastha_name');
            $table->string('bipakshya_sastha_darta_no');
            $table->string('bipakshya_sastha_darta_miti');
            $table->string('bipakshya_sastha_darta_karyelaye');
            $table->string('bipakshya_sastha_municipality');
            // $table->string('pakshya_sastha_province');
            // $table->string('pakshya_sastha_district');
            $table->string('bipakshya_sastha_ward');
            $table->string('bipakshya_sastha_tole');
            $table->string('bipakshya_sastha_phone');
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
        Schema::dropIfExists('bi_pakshyas');
    }
}
