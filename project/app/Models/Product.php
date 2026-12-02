<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model {
    protected $fillable = ['category_id', 'subcategory_id', 'manufacturer_id', 'name', 'image', 'description', 'composition', 'price'];
    protected $casts = ['price' => 'decimal:2'];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function subcategory(): BelongsTo { return $this->belongsTo(Subcategory::class); }
    public function manufacturer(): BelongsTo { return $this->belongsTo(Manufacturer::class); }
    public function variants(): HasMany { return $this->hasMany(ProductVariant::class); }
    public function getTotalQuantityAttribute(): int { return (int) $this->variants()->sum('quantity'); }
    public function getLowStockAttribute(): bool { return $this->total_quantity <= 3; }
}