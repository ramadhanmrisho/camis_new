<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workflow extends Model
{
    use HasFactory;

    public function scopeActiveForRecommendation($query, $appealId)
    {
        return $query->where('appeal_application_id', $appealId)
            ->whereIn('category', ['panel', 'submitted_doc_by_wcf', 'recommendation'])
            ->where('action', 'create')->where('status', 'active')->latest('id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
