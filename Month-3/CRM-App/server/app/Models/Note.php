<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Note extends Model
{
    public $fillable = ["client_id", "user_id", "title", "description", "type"];
    //

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUserNotes($query)
    {
        return $query->with("client")->where("user_id", Auth::id())->orderByDesc("created_at");
    }
}
