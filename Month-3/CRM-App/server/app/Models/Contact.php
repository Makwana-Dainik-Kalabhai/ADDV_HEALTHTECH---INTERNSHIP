<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    public $fillable = ["client_id", "name", "email", 'phone', "designation"];
    //
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
