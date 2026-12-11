<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Client extends Model
{
    use HasFactory;
    //
    public $fillable = ["user_id", "company_name", "email", "phone", "website", "address"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }


    public function scopeUserClients($query)
    {
        return $query->with("contacts")->withCount("notes")->where("user_id", Auth::id())->orderByDesc("created_at");
    }
}
