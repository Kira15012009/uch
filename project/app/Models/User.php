<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use HasFactory, Notifiable;
    protected $fillable = ['role_id', 'last_name', 'first_name', 'middle_name', 'login', 'phone', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed']; }

    public function role(): BelongsTo { return $this->belongsTo(Role::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function isAdmin(): bool { return $this->role?->code === 'admin'; }
    public function isManager(): bool { return $this->role?->code === 'manager'; }
    public function isStaff(): bool { return in_array($this->role?->code, ['admin', 'manager'], true); }
    public function getFullNameAttribute(): string { return trim("{$this->last_name} {$this->first_name} {$this->middle_name}"); }
}