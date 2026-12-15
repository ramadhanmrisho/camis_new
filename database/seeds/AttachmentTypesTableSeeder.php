<?php

//namespace Database\Seeders;

use App\Models\AttachmentType;
use Illuminate\Database\Seeder;

class AttachmentTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $attachments_type = [
            ['name'=>'Supporting Document','description'=>'other supporting Document','scope'=>'Internal','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Letter','description'=>'Any Letter','scope'=>'Internal','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Application Letter','description'=>'Any Letter','scope'=>'External','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Supporting Document','description'=>'other supporting Document','scope'=>'External','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Communication Letter ','description'=>'Communication Letter','scope'=>'Internal','status' =>'Active','editable_status'=>'True'],
            ['name'=>'WCC 6','description'=>'WCC 6','scope'=>'Internal','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Applicant’s Invitation Letter','description'=>'Applicant’s invitation letter','scope'=>'Internal','status' =>'Active','editable_status'=>'False'],
            ['name'=>'Applicant’s Response Letter ','description'=>'Applicant’s response letter ','scope'=>'Internal','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Response Letter','description'=>'Response letter','scope'=>'Internal','status' =>'Active','editable_status'=>'True'],
            ['name'=>'Decision Letter','description'=>'Decision letter','scope'=>'Internal','status' =>'Active','editable_status'=>'False'],
        ];
        foreach ($attachments_type as $key => $value) {
            AttachmentType::create($value);
        }
    }
}
