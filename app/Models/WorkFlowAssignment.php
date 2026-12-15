<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkFlowAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['id','role_id','workflow_id'];

    public function workflow()
    {
        return $this->belongsTo(WorkflowLevel::class, 'workflow_id','id');
    }
}
