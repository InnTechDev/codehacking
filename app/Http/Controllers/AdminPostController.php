<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreatePostRequest;
use Illuminate\Cache\RateLimiting\Unlimited;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Photo;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class AdminPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $posts = Post::all();
        $categories = Category::all();
        return view('admin.posts.index', compact(['posts', 'categories']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $user = auth()->user();
        $categories = Category::all();
        return view('admin.posts.create', compact(['user', 'categories']));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreatePostRequest $request)
    {
        //
        $data = request()->all();
        $user = Auth::user();
       if($file = request()->file('photo_id')){

            $name = md5(time()) . $file->getClientOriginalName();
            $file->move('images', $name);

            $photo = Photo::create(['file' => $name]);
            $data['photo_id'] = $photo->id;
       }

       $user->posts->create($data);

       return redirect()->route('posts.index')
       ->with('success', 'New post created');
       
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
        $categories = Category::all();
         return view('admin.posts.edit', compact(['post', 'categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CreatePostRequest $request, Post $post)
    {
        //
        $data = request()->all();
        //$user = Auth::user();
        if($file = request()->file('photo_id')){
            $name = md5(time()) . $file->getClientOriginalName();
            if(file_exists(public_path(). $post->photo->file)){
                unlink(public_path() . $post->photo->file);
            }

            $file->move('images', $name);
            $post->photo->update(['file' => $name]);
        }
        $data = request()->except('photo_id');
        $post->update($data);
        
        return redirect()->route('posts.index')->with('success', 'Post updated');
    }

    /*
     *
     * Remove the specified resource from storage.
     * 
     */
    public function destroy(string $id)
    {
        //
    }
}
