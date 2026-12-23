<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalRequest extends Model
{
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Menunggu Konfirmasi',
        'approved' => 'Disetujui',
        'active' => 'Sedang Disewa',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'tool_id',
        'user_id',
        'customer_name',
        'phone',
        'start_date',
        'days',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'days' => 'integer',
    ];

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getBookingCodeAttribute(): string
    {
        return 'BS-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getEndDateAttribute()
    {
        if (! $this->start_date) {
            return null;
        }

        return $this->start_date->copy()->addDays(max(0, (int) $this->days - 1));
    }

    public function getTotalPriceAttribute(): int
    {
        $price = (int) ($this->tool?->price_per_day ?? 0);

        return $price * (int) $this->days;
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp' . number_format($this->total_price, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'status-approved',
            'active' => 'status-active',
            'completed' => 'status-completed',
            'rejected' => 'status-rejected',
            default => 'status-pending',
        };
    }

    public function getWhatsappNumberAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    public function canBeCancelledByUser(): bool
    {
        return $this->status === 'pending';
    }
}
