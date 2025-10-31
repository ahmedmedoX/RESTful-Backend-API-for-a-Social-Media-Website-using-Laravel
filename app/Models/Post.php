<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;
    use MassPrunable;
    protected $hidden = ['pivot','user_id','created_at','updated_at'];
    protected $fillable = ['user_id','title','body','cover_image_url','pinned'];
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
    public function tag(){
        return $this->belongsToMany(tags::class, 'posttag','post_id','tag_id');
    }

    public function prunable(): void
    {
        $data=static::onlyTrashed()->where('deleted_at','<=',now()->subMonth());
        foreach ($data as &$x)
        {
            $x->tag()->detach();
        }
    }
}
