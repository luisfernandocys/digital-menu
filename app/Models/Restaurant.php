<?php

namespace App\Models;

use App\Category;
use App\Item;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\LogsActivity;
use App\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Restaurant extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
        'address',
        'phone',
        'logo',
        'banner',
        'settings',
        'is_active',
        'qr_scans',
        'currency',
        'facebook',
        'instagram',
        'tiktok'
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($restaurant) {
            // Si el slug no viene definido, lo creamos del nombre
            if (empty($restaurant->slug)) {
                $restaurant->slug = Str::slug($restaurant->name);
            }
        });
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación: Un restaurante tiene muchas categorías.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Relación: Un restaurante tiene muchos platillos (items).
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }
}
