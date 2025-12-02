<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePakshyasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pakshyas', function (Blueprint $table) {
            $table->id();
             $table->string('case_prakar');
             $table->string('nibedan_id');
             $table->string('pakshya_prakar');
            $table->text('pakshya_full_name');
            // $table->string('pakshya_Mname');
            // $table->string('pakshya_Lname');
            $table->integer('pakshya_age');
            $table->string('pakshya_phone');
            // $table->string('pakshya_province');
            // $table->string('pakshya_district');
            $table->string('pakshya_municipality');
            $table->string('pakshya_ward');
            $table->string('pakshya_tole');
            $table->string('pakshya_father_name');
            $table->string('pakshya_bajeko_name');
            $table->string('pakshya_citizenship_no');
            $table->string('pakshya_NagariktaJari_Miti');
            $table->string('pakshya_Nagariktajari_jilla');

            $table->string('pakshya_sastha_name');
            $table->string('pakshya_sastha_darta_no');
            $table->string('pakshya_sastha_darta_miti');
            $table->string('pakshya_sastha_darta_karyelaye');
            $table->string('pakshya_sastha_municipality');
            // $table->string('pakshya_sastha_province');
            // $table->string('pakshya_sastha_district');
            $table->string('pakshya_sastha_ward');
            $table->string('pakshya_sastha_tole');
            $table->string('pakshya_sastha_phone');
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
        Schema::dropIfExists('pakshyas');
    }
}
