<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;

class AdminMediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $images = Photo::all();
        return view('admin.medias.index', compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.medias.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        if($files = $request->file('file')){
            $name = time() . $files->getClientOriginalName();
            $files->move('images', $name);
            
            Photo::create(['file' => $name]);
            return back()->with('success', 'Files uploaded');
        }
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       $photo = Photo::findOrFail($id)->first();
        
        if($photo->file){
            if(file_exists(public_path().$photo->file)){
                unlink(public_path().$photo->file);
                $photo->delete();
                return back()->with('success', 'Image Deleted');
            }
        }
    }


    public function deleteMedia(Request $request)   {

        if(isset($request->delete_single)){
           $photo = Photo::findOrFail($request->delete_single);
            if(file_exists(public_path() . $photo->file)){
                unlink(public_path() . $photo->file);
           }
            $photo->delete();
            return redirect()->back()->with('success', 'Deleted');
        }

        if($request->checkBoxArray){
            $photos = Photo::findOrFail($request->checkBoxArray);

            foreach ($photos as $photo) {

            if(file_exists(public_path() . $photo->file)){
                unlink(public_path() . $photo->file);
            }
            $photo->delete();
                
            }
            return redirect()->back()->with('success', 'Photos Deleted');
        }
       
    }
}
