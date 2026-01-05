<?php

namespace App\Http\Controllers;

use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Photo;
use App\Http\Requests\UserRequest;
use App\Http\Requests\UserEditRequest;

class AdminUsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $users = User::all();
        return view('admin.users.index', ['users' => $users]);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        //
        $input = $request->all();
        if($file = $request->file('photo_id')){
            $name = time() . $file->getClientOriginalName();
            $file->move('images', $name);
            //Storage::disk('public')->file($name)->store('images');
            $photo = Photo::create(['file'=> $name]);
            $input['photo_id'] = $photo->id;
        }
         User::create($input);
         return redirect()->route('users.index');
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
    public function edit(User $user)
    {
        //
        $roles = Role::all();
        return view('admin.users.edit', compact(['user', 'roles']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserEditRequest $request, User $user)
    {
        //
        $inputs = request()->all();
        if($file = request()->file('photo_id')){

            $name = time() . $file->getClientOriginalName();
            $file->move('images', $name);

            if($user->photo){

                if(file_exists(public_path(). $user->photo->file)){
                    unlink(public_path().$user->photo->file);
                }

                $user->photo()->update(['file' => $name]);
                $inputs = request()->except('photo_id');

            } else {
                $photo = Photo::create(['file' => $name]);
                $inputs['photo_id'] = $photo->id;
            }
        
        }

        if(trim(request()->password) == ''){
           $inputs = request()->except('password');
        } else {
            $inputs['password'] = bcrypt(request()->password);
        }
           
            $user->update($inputs);
            return back();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
        if($user->photo){
            if(file_exists(public_path() . $user->photo->file)){
                unlink(public_path() . $user->photo->file);
            }
            $user->photo->delete();
        }
        
        $user->delete();
        return redirect()->route('users.index');
    }
}
