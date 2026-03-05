<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserEnquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'budget',
        // 'website_link',

        // 'current_page_url',
    ];
}
