<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordForget extends Model
{
    protected $fillable = ["email", "code"];
    protected $hidden = ["code"];
}
