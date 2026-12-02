<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model {
    protected $fillable = ['product_id', 'size_id', 'quantity'];
    protected $casts = ['quantity' => 'integer'];

    public function product(): BelongsTo { return $this->belongsTo(Product::class); }
    public function size(): BelongsTo { return $this->belongsTo(Size::class); }
    public function orderItems(): HasMany { return $this->hasMany(OrderItem::class); }
    public function getDisplayNameAttribute(): string { return "{$this->product->name} — размер {$this->size->value}"; }
}