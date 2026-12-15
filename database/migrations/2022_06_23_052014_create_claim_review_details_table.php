<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClaimReviewDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('claim_review_details', function (Blueprint $table) {
            $table->id();
            $table->string('letter_reference_number');
            $table->string('review_number');
            $table->date('claim_review_decision_date');
            $table->date('receipt_date');
            $table->text('summary_of_decision_agreed');
            $table->text('first_name');
            $table->text('middle_name');
            $table->text('last_name');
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
        Schema::dropIfExists('claim_review_details');
    }
}
