<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryReportTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_report', function (Blueprint $table) {
            $table->id();
            $table->integer('appeal_application_id');
            $table->integer('created_by');
            $table->text('requirement_type');
            $table->text('reasons_for_requiring');
            $table->text('claim_appeal_summary');
            $table->text('institution_name')->nullable();
            $table->integer('attachment_type_id')->nullable();
            $table->text('path')->nullable();
            $table->text('status');
            $table->foreign('appeal_application_id')->references('id')->on('appeal_applications')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('summary_report');
    }
}
