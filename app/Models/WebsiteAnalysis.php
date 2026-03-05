<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteAnalysis extends Model
{
    protected $table = 'website_analyses';

    protected $fillable = [
        'goal',
        'name',
        'email',
        'phone',
        'company',
        'website',
        'target',
        'service',
        'message',
        'form_title',
        'action'
    ];
}
