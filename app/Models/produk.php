<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class produk extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function setNameAttribute($value):void
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug(title: $value);
    }

    
    public function brand() :BelongsTo
    {
        return $this->belongsTo(related: brand::class, foreignKey: 'brand_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(related: category::class, foreignKey: 'category_id');
    }

    public function produkPhotos(): HasMany
    {
        return $this->hasMany(related: ProdukPhoto::class);
    }

    public function produkSizes(): HasMany
    {
        return $this->hasMany(related: ProdukSize::class);
    }
}
