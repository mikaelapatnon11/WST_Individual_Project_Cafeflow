<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
 * The user who created the coffee. Each coffee belongs to one user,
 * found through the user_id column.
 */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the user who owns the coffee.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}