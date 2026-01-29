<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Todo extends Model
{
    protected $fillable = [
        "title",
        "content",
        "done",
        "expired_at",
        "deleted_at",
        "user_id"
    ];
    protected $hidden = ["user_id"];

    protected $casts = [
        "expired_at" => "datetime",
        "deleted_at" => "datetime",
        "updated_at" => "datetime",
        "done" => "boolean"
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
