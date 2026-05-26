<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function create(){
        return view('tag.create');
    }

    public function index(){
        $tags = Tag::all()->sortBy('name');
        return view('tag.index', compact('tags'));
    }

    public function show(Tag $tag){
        return view('tag.show', compact('tag'));
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required'
        ]);
        Tag::create([
            'name'=>$request->name
        ]);
        return redirect()->route('home')->with('successMessage', 'hai creato la tua categoria');
    }
}
