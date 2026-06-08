<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GovtTaskAttachment extends Model
{
    protected $table = 'govt_task_attachments';

    protected $fillable = [
        'govt_site_task_id',
        'field_key',
        'original_name',
        'path',
        'mime',
        'size',
        'uploaded_by',
    ];

    public function task()
    {
        return $this->belongsTo(GovtSiteTask::class, 'govt_site_task_id');
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    public function url(): string
    {
        return route('government.task-attachments.download', $this->id);
    }
}
