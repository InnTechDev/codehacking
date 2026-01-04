<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    //
    protected $fillable = [
        'file'
    ];

    protected $filepath = '/images/';

    public function getFileAttribute($photo) {
        if($photo){
            return $this->filepath . $photo;
        }
    }
}
