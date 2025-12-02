<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfficeInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('office_infos', function (Blueprint $table) {
                $table->id();
                $table->string('name_np');
                $table->string('name_en');
                $table->string('sub_name_np');
                $table->string('sub_name_en');
                $table->string('address_np');
                $table->string('address_en');
                $table->string('local_logo')->nullable();
                $table->string('field_1')->nullable();
                $table->string('field_2')->nullable();
                $table->string('field_3')->nullable();
                $table->string('field_4')->nullable();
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
        Schema::dropIfExists('office_infos');
    }
}
