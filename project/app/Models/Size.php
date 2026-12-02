<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Size extends Model {
    protected $fillable = ['value'];
    protected $casts = ['value' => 'decimal:1'];
    public function productVariants(): HasMany { return $this->hasMany(ProductVariant::class); }
}