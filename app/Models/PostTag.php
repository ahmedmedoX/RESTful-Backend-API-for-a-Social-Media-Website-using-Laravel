<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostTag extends Model
{
    public $table = 'PostTag';
    protected $fillable = ['tag_id','post_id'];
    /** @use HasFactory<\Database\Factories\PostTagFactory> */
    use HasFactory;
}
