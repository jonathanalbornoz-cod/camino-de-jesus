<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BriefSubmissionAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'brief_submission_id',
        'file_name',
        'file_path',
        'file_type',
        'mime_type',
        'file_size',
    ];

    public function submission()
    {
        return $this->belongsTo(BriefSubmission::class, 'brief_submission_id');
    }
}
