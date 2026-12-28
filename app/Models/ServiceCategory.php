<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_addon',
    ];

    protected function casts(): array
    {
        return [
            'is_addon' => 'boolean',
        ];
    }

    public function scopeMain(Builder $query): Builder
    {
        return $query->where('is_addon', false);
    }

    public function scopeAddon(Builder $query): Builder
    {
        return $query->where('is_addon', true);
    }

    public function laundryServices(): HasMany
    {
        return $this->hasMany(LaundryService::class, 'category_id');
    }
}
