<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * A coffee product available in the coffee shop.
 */
class Coffee extends Model
{
    use HasFactory;

    protected $fillable = [
        'coffee',
        'description',
        'status',
        'user_id',
    ];

    /**
     * Get the user who owns the coffee.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}