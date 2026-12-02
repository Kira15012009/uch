<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model {
    protected $fillable = ['order_id', 'product_variant_id', 'quantity', 'unit_price'];
    protected $casts = ['quantity' => 'integer', 'unit_price' => 'decimal:2'];

    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function variant(): BelongsTo { return $this->belongsTo(ProductVariant::class, 'product_variant_id'); }
    public function getLineTotalAttribute(): float { return (float) $this->quantity * (float) $this->unit_price; }
}