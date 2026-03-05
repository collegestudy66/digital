<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contactus'; // 👈 Your custom table name

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'website_url',
        'service',
        'description',
        'hear_about_us',
    ];
}
