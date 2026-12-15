<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationAttachment extends Model
{
    use HasFactory;





    public function attachmentTypes()
    {
        return $this->belongsTo(AttachmentType::class,'attachment_type_id','id');
    }

    public function scopeDecisionLetterFor($query, $appealId)
    {
        return $query->where('application_id', $appealId)
            ->whereHas('attachmentTypes', fn ($type) => $type->where('name', 'Decision Letter'))
            ->latest('id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
