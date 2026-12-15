<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppealApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appeal_applications', function (Blueprint $table) {
            $table->id();
            $table->enum('applicant_type',['Appellant','On Behalf Of Appellant']);
            $table->string('letter_reference_number');
            $table->date('claim_review_decision_date');
            $table->date('receipt_date');
            $table->text('summary_of_decision_agreed');
            $table->text('reasons_for_appeal');
            $table->string('source');
            $table->enum('stages',['Registered','Pending Hearing','Heard','Determined','Decision Communicated'])->default('Registered');
            $table->enum('status',['received','on progress','completed']);
            $table->integer('applicant_id');
            $table->text('appeal_number');
            $table->text('review_number');
            $table->integer('created_by')->nullable();
            $table->date('heard_date')->nullable();
            $table->date('decision_date')->nullable();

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
        Schema::dropIfExists('appeal_applications');
    }
}
