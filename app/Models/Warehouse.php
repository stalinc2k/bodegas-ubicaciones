<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    protected $fillable =[
        'code',
        'description',
        'user_id'
    ];

    //Relacion con la tabla user m-1
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    //Relacion con la tabla location 1-m
    public function location(): HasMany{
        return $this->hasMany(Location::class);
    }
}
