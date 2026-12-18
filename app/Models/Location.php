<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable =[
        'code',
        'description',
        'user_id',
        'warehouse_id',
    ];
    
    // Relacion con la tabla user m-1
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
    //Relacion con la tabla warehouse m-1
    public function warehouse(): BelongsTo{
        return $this->belongsTo(Warehouse::class);
    }
}
