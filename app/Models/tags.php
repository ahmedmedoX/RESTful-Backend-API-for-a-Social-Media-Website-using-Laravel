<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tags extends Model
{    
    protected $hidden = ['pivot','created_at','updated_at'];
    protected $fillable = ['name'];
    /** @use HasFactory<\Database\Factories\TagsFactory> */
    use HasFactory;
    public function post(){
        return $this->belongsToMany(Post::class, 'posttag','tag_id','post_id');
    }
}
