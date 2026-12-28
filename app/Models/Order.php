<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_AWAITING_VERIFICATION = 'awaiting_verification';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SHIPPED = 'shipped';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'order_number',
        'user_id',
        'promo_id',
        'promo_code',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_zone',
        'shipping_courier',
        'shipping_cost',
        'subtotal',
        'discount_amount',
        'total_amount',
        'payment_method',
        'bank_name',
        'sender_bank',
        'sender_account_name',
        'payment_proof',
        'payment_confirmed_at',
        'status',
        'tracking_number',
        'notes',
        'admin_notes',
        'verified_at',
        'shipped_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'integer',
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'total_amount' => 'integer',
            'payment_confirmed_at' => 'datetime',
            'verified_at' => 'datetime',
            'shipped_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_AWAITING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_PROCESSING => 'Diproses',
            self::STATUS_SHIPPED => 'Dikirim',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public static function statusBadgeClasses(): array
    {
        return [
            self::STATUS_PENDING_PAYMENT => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_AWAITING_VERIFICATION => 'bg-sky-100 text-sky-800 border-sky-200',
            self::STATUS_PROCESSING => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::STATUS_SHIPPED => 'bg-purple-100 text-purple-800 border-purple-200',
            self::STATUS_COMPLETED => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_CANCELLED => 'bg-rose-100 text-rose-800 border-rose-200',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return self::statusBadgeClasses()[$this->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (! $this->payment_proof) {
            return null;
        }

        return asset('storage/' . ltrim($this->payment_proof, '/'));
    }

    public function canBeReviewed(): bool
    {
        return in_array($this->status, [self::STATUS_SHIPPED, self::STATUS_COMPLETED], true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
