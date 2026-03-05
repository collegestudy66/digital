<?php
namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }
    public function dashboard()
    {
        return view('admin.dashboard');
    }
    public function blog()
    {
        return view('admin.blog');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'blog_title'       => 'required|string|max:255',
            'blog_description' => 'required',
            'publish_date'     => 'required|date',
            'post_image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('post_image')) {
            $imageName = time() . '.' . $request->post_image->extension();
            $request->post_image->move(public_path('uploads/blogs'), $imageName);
        }
        // Save Blog
        Blog::create([
            'blog_title'       => $request->blog_title,
            // 'slug'             => Str::slug($request->blog_title),
            'blog_description' => $request->blog_description,
            'publish_date'     => $request->publish_date,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keyword'     => $request->meta_keyword,
            'meta_img_url'     => $request->meta_img_url,
            'post_image'       => $imageName,
        ]);
        notify()->success('Blog Added Submitted Successfully!');
        return redirect('/blog');

    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        //
    }
}
