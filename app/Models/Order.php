<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reservation_id',
        'total_amount',
        'status',
        'payment_method',
        'payment_status',
        'payment_code',
        'confirmed_by',
        'confirmed_at',
        'payment_note',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function confirmedByUser()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    /**
     * Get or generate the dynamic reconciliation code (e.g. TAMTHANH HD0015)
     */
    public function getFormattedPaymentCodeAttribute(): string
    {
        if (! empty($this->payment_code)) {
            return $this->payment_code;
        }

        return 'TAMTHANH HD'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }
}
