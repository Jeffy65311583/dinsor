<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TagController extends Controller
{
    public function index()
    {
        return Tag::where('user_id', Auth::id())->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ]);

        $tag = Tag::create([
            'name' => $request->name,
            'color' => $request->color ?? '#64748b', // Default slate-500
            'user_id' => Auth::id(),
        ]);

        return $tag;
    }

    public function update(Request $request, $id)
    {
        $tag = Tag::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ]);

        $tag->update($request->only('name', 'color'));

        return $tag;
    }

    public function destroy($id)
    {
        $tag = Tag::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $tag->delete();

        return response()->noContent();
    }
}
