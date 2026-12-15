<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelectedSubjectMattersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('selected_subject_matters', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id');
            $table->integer('subject_matter_id');
            $table->integer('benefit_type_id');
            $table->enum('created_by',['applicant','officer']);
            $table->foreign('application_id')->references('id')->on('appeal_applications')->onDelete('cascade');
            $table->foreign('subject_matter_id')->references('id')->on('subject_matters')->onDelete('cascade');
            $table->foreign('benefit_type_id')->references('id')->on('benefit_types')->onDelete('cascade');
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
        Schema::dropIfExists('selected_subject_matters');
    }
}
