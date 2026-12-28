<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promo extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'discount_type',
        'discount_value',
        'min_purchase',
        'max_discount',
        'usage_limit',
        'used_count',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'integer',
            'min_purchase' => 'integer',
            'max_discount' => 'integer',
            'usage_limit' => 'integer',
            'used_count' => 'integer',
            'valid_from' => 'datetime',
            'valid_until' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Validate promo eligibility against a cart subtotal and compute discount amount.
     *
     * @return array{valid: bool, discount: int, message: string}
     */
    public function evaluateForSubtotal(int $subtotal): array
    {
        if (! $this->is_active) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kode promo sedang tidak aktif.'];
        }

        $now = now();
        if ($this->valid_from && $now->lt($this->valid_from)) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kode promo belum mulai berlaku.'];
        }

        if ($this->valid_until && $now->gt($this->valid_until)) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kode promo sudah kedaluwarsa.'];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kuota penggunaan kode promo sudah habis.'];
        }

        if ($subtotal < $this->min_purchase) {
            $minFormatted = 'Rp ' . number_format($this->min_purchase, 0, ',', '.');
            return ['valid' => false, 'discount' => 0, 'message' => "Minimal belanja untuk promo ini adalah {$minFormatted}."];
        }

        if ($this->discount_type === 'percentage') {
            $discount = (int) floor($subtotal * ($this->discount_value / 100));
            if ($this->max_discount !== null && $this->max_discount > 0) {
                $discount = min($discount, $this->max_discount);
            }
        } else {
            $discount = $this->discount_value;
        }

        $discount = max(0, min($discount, $subtotal));

        return [
            'valid' => true,
            'discount' => $discount,
            'message' => "Promo {$this->code} berhasil diterapkan!",
        ];
    }
}
