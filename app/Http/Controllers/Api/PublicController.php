<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Post;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function news()
    {
        $posts = Post::with(['category', 'author'])
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        return response()->json($posts);
    }

    public function newsShow($slug)
    {
        $post = Post::with(['category', 'author'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return response()->json($post);
    }

    public function members()
    {
        $members = Member::select('id', 'member_number', 'name', 'position', 'status')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return response()->json($members);
    }

    public function gallery()
    {
        $galleries = Gallery::latest()->get();

        return response()->json($galleries);
    }

    public function categories()
    {
        $categories = Category::withCount('posts')->get();

        return response()->json($categories);
    }
}
