<?php

namespace App\Http\Controllers;

use App\Models\CommentReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Comment;

class CommentsRepliesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        $user = Auth::user();
        $input = $request->all();

        $request->validate([
            'body' => ['required', 'string', 'max:255']
        ]);

        $data = [
            'comment_id' => $input['comment_id'],
            'is_active' => 0,
            'email'     => $user->email,
            'author'    =>  $user->name,
            'body'      =>  $input['body'],
            'photo'     =>  $user->photo->file
        ];

        if(CommentReply::create($data)){
            return redirect()->back()->with('success', 'Comment reply sent and is waiting moderation');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $replies = Comment::findOrFail($id)->replies;
        return view('admin.comments.replies.show', compact('replies'));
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
    public function update(Request $request, string $id)
    {
    
        $replyIsActive = CommentReply::findOrFail($id);

        if($replyIsActive->is_active == 1)  {
            $replyIsActive->update(['is_active' => 0]);
            return redirect()->back()->with('warning', 'Comment reply has been disapproved');
        } else {
            $replyIsActive->update(['is_active' => 1]);
            return redirect()->back()->with('success', 'Comment reply has been approved');
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CommentReply::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Reply has been deleted');
    }
}
