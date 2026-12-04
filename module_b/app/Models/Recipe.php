<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Recipe extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'cooking_time',
        'difficulty',
        'price',
        'category_id',
        'user_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cooking_time' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RecipeImage::class);
    }

    public function steps(): HasMany
    {
        return $this->hasMany(Step::class)->orderBy('order');
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class)
            ->withPivot(['quantity', 'unit'])
            ->withTimestamps();
    }

    public function defaultImage()
    {
        return $this->images()->where('is_default', true)->first()
            ?? $this->images()->first();
    }

    /** Человекочитаемое время */
    public function getFormattedTimeAttribute(): string
    {
        $minutes = $this->cooking_time;

        if ($minutes < 60) {
            return $minutes . ' минут';
        }

        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;

        if ($mins === 0) {
            return $hours . ' ' . ($hours === 1 ? 'час' : ($hours < 5 ? 'часа' : 'часов'));
        }

        return $hours . ' час' . ($hours > 1 ? 'а' : '') . ' ' . $mins . ' минут';
    }
}
