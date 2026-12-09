<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ShoppingList extends Model
{
    // Белый список полей (пункт 6 чек-листа)
    protected $fillable = ['title', 'color', 'category'];

    // Список принадлежит создателю
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // В списке много товаров
    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function members(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
{
    return $this->belongsToMany(User::class, 'shopping_list_user');
}

    // Генерация токена для приглашения
    public static function boot()
    {
        parent::boot();
        static::creating(function ($list) {
            $list->share_token = Str::random(32);
        });
    }
  
}