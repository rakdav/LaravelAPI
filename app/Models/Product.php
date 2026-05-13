<?php

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property mixed $id
 * @property mixed $name
 * @property mixed $description
 * @property mixed $price
 * @property mixed $status
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'count',
        'price',
        'status'
    ];
    protected $casts = [
        'status' => ProductStatus::class
    ];
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function reviews():HasMany
    {
        return $this->hasMany(Review::class);
    }
    public function images():HasMany
    {
        return $this->hasMany(Image::class);
    }
    public function rating(): int|float
    {
        return round($this->reviews()->avg('rating'), 1);
    }
}
