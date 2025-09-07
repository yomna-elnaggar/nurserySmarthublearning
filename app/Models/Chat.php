<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function AdTeacherChat()
    {
        return $this->belongsTo(AdTeacherChat::class, 'ad_teacher_chat_id');
    }

    public function AdParentChat()
    {
        return $this->belongsTo(AdParentChat::class, 'ad_parent_chat_id');
    }

    public function TrParentChat()
    {
        return $this->belongsTo(TrParentChat::class, 'tr_parent_chat_id');
    }
}
