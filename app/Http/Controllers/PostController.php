<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\tags;
use App\Http\Resources\PostCollection;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function view(Request $request){
        $user_id = $request->user()['id'];
        return new PostCollection(Post::with('tag:name')->where('user_id','=', $user_id)->orderby('pinned','desc')->get());
    }

    public function singlePost(Request $request,$id){
        $user_id = $request->user()['id'];
        return new PostCollection(Post::with('tag:name')->where([['user_id','=', $user_id],['id','=',$id]])->orderby('pinned','desc')->get());
    }

    public function deleted(Request $request){
        $user_id = $request->user()['id'];
        return new PostCollection(Post::with('tag:name')->onlyTrashed()->where('user_id','=', $user_id)->get());
    }

    public function store(Request $request){
        $validated = $request->validate([
            'title'=> 'required|string|max:255',
            'body' => 'required|string',
            'cover_image_url'=> 'required|string',
            'pinned'=> 'required|boolean',
            'tag.*.name'=> 'required|string|exists:tags,name'
        ]);
        $file_headers = @get_headers($request['cover_image_url']);
        if(!(!$file_headers || $file_headers[0] == 'HTTP/1.1 404 Not Found')) 
        {
            $a=array();
            foreach ($validated['tag'] as $x){
                array_push($a,tags::where('name','=',$x['name'])->get('id')[0]['id']);
            }
            unset($validated['tag']);
            $post= new Post($validated);
            $post->user_id = $request->user()['id'];
            $post->save();
            $post->tag()->attach($a);
        }
        return redirect()->route('posts');
    }

    public function update(Request $request,$id){
        $validated = $request->validate([
            'title'=> 'required|string|max:255',
            'body' => 'required|string',
            'cover_image_url'=> 'nullable|string',
            'pinned'=> 'required|boolean',
            'tag.*.name'=> 'required|string|exists:tags,name'
        ]);
        
        $user_id = $request->user()['id'];
        $x = Post::with('tag:name')->where([['user_id','=', $user_id],['id','=',$id]])->get();
        $cover_image_url=$validated['cover_image_url'];
        if($cover_image_url==null){
            $cover_image_url=$x[0]['cover_image_url'];
        }
        $a=array();
        foreach ($validated['tag'] as $b){
            array_push($a,tags::where('name','=',$b['name'])->get('id')[0]['id']);
        }
        $x[0]->title = $validated['title'];
        $x[0]->body = $validated['body'];       
        $x[0]->cover_image_url = $cover_image_url ;
        $x[0]->pinned = $validated['pinned'];    
        $x[0]->update();         
        $x[0]->tag()->sync($a);
        return redirect()->route('posts');
    }   

    public function softDelete(Request $request){
        $validated = $request->validate([
            'id'=> 'required|exists:posts,id'
        ]);
        $user_id = $request->user()['id'];
        $x=Post::where([['id','=',$request->id],['user_id','=',$user_id]])->get();
        $x[0]->delete();
        return redirect()->route('posts',1);
    }

    public function restoreDeleted(Request $request,$id){
        $user_id = $request->user()['id'];
        $x=Post::onlyTrashed()->where([['id','=',$id],['user_id','=',$user_id]])->get();
        $x[0]->restore();
        return redirect()->route('posts',1);
    }
}
