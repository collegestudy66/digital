<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpcService extends Model
{
    protected $table = 'ppcservices'; // important

    protected $fillable = [
        'name',
        'email',
        'phone',
        'website',
        'description'
    ];
}
