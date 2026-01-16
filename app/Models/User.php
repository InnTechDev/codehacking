<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
        'photo_id'
    ];

    public function setPasswordAttribute($value) {
        trim($value) != ''?$this->attributes['password'] = bcrypt( $value):'';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    

    public function role() {
        return $this->belongsTo(\App\Models\Role::class);
    }

    public function photo() {
        return $this->belongsTo(\App\Models\Photo::class);
    }

    public function posts() {
       return $this->hasMany(\App\Models\Post::class);
    }

    public function isAdmin() {
        if($this->role && $this->role->name == 'Administrator' && $this->is_active == 1){
            return true;
        }
        return false;
    }

    public function getGravatarAttribute() {
        $hash = md5(trim(strtolower($this->attributes['email']))). '?=mm';
        return "http://www.gravatar.com/avatar/$hash";
    }
}
