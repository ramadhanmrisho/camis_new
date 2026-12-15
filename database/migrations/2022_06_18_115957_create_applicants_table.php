<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable(false);
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable(false);
            $table->string('phone_number')->nullable(false);
            $table->string('email')->nullable();
            $table->string('region_id');
            $table->string('district_id');
            $table->string('physical_address')->nullable(false);
            $table->string('postal_address')->nullable();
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
        Schema::dropIfExists('applicants');
    }
}
