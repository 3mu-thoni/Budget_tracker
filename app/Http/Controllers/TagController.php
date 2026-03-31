<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TagController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:30']);
        auth()->user()->tags()->create($request->only('name'));
        return back()->with('success', 'Tag created.');
    }

    public function destroy(Tag $tag)
    {
        abort_if($tag->user_id !== auth()->id(), 403);
        $tag->delete();
        return back()->with('success', 'Tag deleted.');
    }
}