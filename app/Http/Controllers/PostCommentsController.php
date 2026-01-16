<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;
use App\Models\Post;

class PostCommentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::all();
        return view('admin.comments.index', ['comments' => $comments]);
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
        //
        
        if(!Auth::check()){
           return back()->with('warning', 'Please login first');
        }

        $input = $request->all();
        $user = Auth::user();
        request()->validate([
            'body' => ['required', 'max:255', 'string']
        ]);
        
        $data = [
            'post_id' => $input['post_id'],
            'is_active' => 0,
            'author' => $user->name,
            'email' => $user->email,
            'body' => $input['body'],
            'photo' =>  $user->photo->file
        ];
       
        if(Comment::create($data)){
            return back()->with('success', 'Your comment has been submited waiting for moderation');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        
        $comments = Post::findOrFail($id)->comments;
        return  view('admin.comments.show', compact('comments'));
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        //
        if($comment->is_active == 1){
            $comment->update(['is_active' => 0]);
            session()->flash('success', 'Comment has been unapproved');
            return redirect()->back();
        }else{
            $comment->update(['is_active' => 1]);
            session()->flash('success', 'Comment has been approved');
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        session()->flash('success', 'Comment deleted');
        return redirect()->route('comments.index');
    }
}
