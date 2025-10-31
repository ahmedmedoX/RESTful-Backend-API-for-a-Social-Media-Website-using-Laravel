<?php

namespace App\Http\Controllers;
use App\Models\tags;
use App\Http\Resources\TagCollection;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function view(){
        return new TagCollection(tags::orderby('name')->get('name'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name'=> 'required|string|unique:tags,name'
        ]);
        tags::create(['name'=>$request->name]);
        return redirect()->route('tags.names');
    }

    public function update(Request $request, $id){
        $validated = $request->validate([
            'name'=> 'required|string|unique:tags,name'
        ]);
        tags::find($id)->update(['name' => $validated['name']]);
        return redirect()->route('tags.names');
    }

    public function delete(Request $request){
        $validated = $request->validate([
            'id'=> 'required|exists:tags,id'
        ]);
        $x = tags::find($request->id);
        $x->post()->detach();
        $x->delete();
        return redirect()->route('tags.names');
    }
}
