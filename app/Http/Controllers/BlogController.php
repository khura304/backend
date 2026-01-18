<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::published()->with('author')->latest()->paginate(9); 

        $blogs->getCollection()->transform(function ($blog) {
            if ($blog->image && !Str::startsWith($blog->image, 'http')) {
                $blog->image_url = asset('storage/' . $blog->image);
            } else {
                 $blog->image_url = $blog->image;
            }
            return $blog;
        });

        return response()->json($blogs);
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $blog = Blog::published()->with('author')->where('slug', $slug)->firstOrFail();
        
        if ($blog->image && !Str::startsWith($blog->image, 'http')) {
            $blog->image_url = asset('storage/' . $blog->image);
        } else {
             $blog->image_url = $blog->image;
        }
        
        return response()->json($blog);
    }
}
