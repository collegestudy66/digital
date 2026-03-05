<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{

    protected $fillable = [
        'blog_title',
        // 'slug',
        'blog_description',
        'publish_date',
        'meta_title',
        'meta_description',
        'meta_keyword',
        'meta_img_url',
        'post_image',
    ];
}
