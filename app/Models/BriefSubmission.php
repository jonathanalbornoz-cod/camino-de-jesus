<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BriefSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'company_name',
        'email',
        'phone',
        'message',
        'answers',
        'status',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'answers' => 'array',
    ];

    public function attachments()
    {
        return $this->hasMany(BriefSubmissionAttachment::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
