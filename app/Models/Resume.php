<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'template_id',
        'full_name',
        'job_title',
        'email',
        'phone',
        'address',
        'summary',
        'education',
        'experience',
        'skills',
        'section_order',
        'profile_photo',
        'primary_color',
        'secondary_color',
        'font_family',
        'section_spacing',
        'line_spacing',
        'heading_style',
    ];

    protected $casts = [
        'section_order' => 'array',
        'section_spacing' => 'integer',
        'line_spacing' => 'float',
    ];

    public function template()
    {
        return $this->belongsTo(ResumeTemplate::class, 'template_id');
    }
}
