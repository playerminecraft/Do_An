<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Functions extends Model
{
    protected $table = 'functions';
    protected $fillable = ['name', 'description'];

    public function roles()
    {
        return $this->hasMany(Role::class, 'functions_id');
    }
}
