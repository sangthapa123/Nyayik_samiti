<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMelmilapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('melmilaps', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('municipality');
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('phone');
            $table->string('email');
            $table->string('photo');
            $table->string('ward');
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
        Schema::dropIfExists('melmilaps');
    }
}
