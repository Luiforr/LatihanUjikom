<?php

namespace App\Models;

use App\Models\produk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class category extends Model

{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    
    public function produks(): HasMany
    {
        return $this->hasMany(related: produk::class);
    }

    public function setNameAttribute($value):void
    {
        $this->attributes['name']= $value;
        $this->attributes['slug']= Str::slug(title: $value);
    }
}
