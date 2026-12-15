<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicantRepresentativesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applicant_representatives', function (Blueprint $table) {
            $table->id();
            $table->integer('applicant_id')->nullable(false);
            $table->foreign('applicant_id')->references('id')->on('applicants');
            $table->string('first_name')->nullable(false);
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable(false);
            $table->string('phone_number')->nullable(false);
            $table->string('email')->nullable();
            $table->integer('region_id')->nullable();
            $table->foreign('region_id')->references('id')->on('regions');
            $table->integer('district_id')->nullable();
            $table->foreign('district_id')->references('id')->on('districts');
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
        Schema::dropIfExists('applicant_representatives');
    }
}
