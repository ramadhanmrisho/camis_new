<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_attachments', function (Blueprint $table) {
            $table->id();
            $table->integer('application_id');
            $table->integer('attachment_type_id');
            $table->text('path');
            $table->integer('created_by')->nullable();
            $table->enum('uploaded_by',['client','staff','wcf'])->default('staff');
            $table->foreign('application_id')->references('id')->on('appeal_applications')->onDelete('cascade');
            $table->foreign('attachment_type_id')->references('id')->on('attachment_types')->onDelete('cascade');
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
        Schema::dropIfExists('application_attachments');
    }
}
