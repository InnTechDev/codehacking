<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role extends Model
{
    //
    public function user() {
        return $this->hasMany(\App\Models\Role::class);
    }
}
