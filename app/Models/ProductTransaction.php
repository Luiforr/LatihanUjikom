<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTransaction extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function generateUniqueTrxId()
    {
        $prefix = 'TJH';
        do {
            $randomString = $prefix . mt_rand(10001, 99999);
        }while (self::where('booking_trx_id',$randomString)->exists());
        return $randomString;
    }

    public function produk():BelongsTo
    {
        return $this->belongsto(produk::class, 'produk_id');
    }

    public function promoCode():BelongsTo
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }
}
