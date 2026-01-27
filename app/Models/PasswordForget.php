<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordForget extends Model
{
    protected $fillable = ["email", "code", "user_id"];
    protected $hidden = ["code"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
