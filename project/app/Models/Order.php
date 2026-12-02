<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model {
    protected $fillable = ['number', 'user_id', 'customer_last_name', 'customer_first_name', 'customer_middle_name', 'order_date', 'total'];
    protected $casts = ['order_date' => 'datetime', 'total' => 'decimal:2'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function getCustomerFullNameAttribute(): string { return trim("{$this->customer_last_name} {$this->customer_first_name} {$this->customer_middle_name}"); }
    public function recalculateTotal(): void {
        $this->total = $this->items()->sum(\DB::raw('quantity * unit_price'));
        $this->save();
    }
}