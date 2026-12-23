<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Tool extends Model
{
    use HasFactory;

    public const BLOCKING_STATUSES = ['pending', 'approved', 'active'];

    protected $fillable = [
        'category_id',
        'name',
        'image_url',
        'image_source',
        'description',
        'price_per_day',
        'stock',
    ];

    protected $casts = [
        'price_per_day' => 'integer',
        'stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function rentalRequests(): HasMany
    {
        return $this->hasMany(RentalRequest::class);
    }

    public function blockingRentals(): HasMany
    {
        return $this->hasMany(RentalRequest::class)
            ->whereIn('status', self::BLOCKING_STATUSES);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format((int) $this->price_per_day, 0, ',', '.');
    }

    public function getResolvedImageUrlAttribute(): string
    {
        $url = trim((string) $this->image_url);

        if ($url === '') {
            return '';
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return asset(ltrim($url, '/'));
    }

    /**
     * Ambil koleksi rental aktif yang masih memblokir unit (pending/approved/active).
     */
    public function getLoadedBlockingRentals(): Collection
    {
        if ($this->relationLoaded('blockingRentals')) {
            return $this->getRelation('blockingRentals');
        }

        return $this->blockingRentals()->orderBy('start_date')->get();
    }

    /**
     * Hitung jumlah unit terpakai pada satu tanggal tertentu.
     */
    public function bookedUnitsOnDate(CarbonInterface $date, ?Collection $rentals = null): int
    {
        $target = $date->copy()->startOfDay();
        $list = $rentals ?? $this->getLoadedBlockingRentals();
        $count = 0;

        foreach ($list as $rental) {
            if (! $rental->start_date) {
                continue;
            }

            $start = $rental->start_date->copy()->startOfDay();
            $end = $start->copy()->addDays(max(0, (int) $rental->days - 1));

            if ($target->betweenIncluded($start, $end)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Hitung puncak pemakaian unit pada rentang tanggal [startDate, startDate + days - 1].
     */
    public function maxBookedInRange(CarbonInterface $startDate, int $days, ?Collection $rentals = null): int
    {
        $list = $rentals ?? $this->getLoadedBlockingRentals();
        $start = $startDate->copy()->startOfDay();
        $days = max(1, $days);
        $max = 0;

        for ($i = 0; $i < $days; $i++) {
            $day = $start->copy()->addDays($i);
            $booked = $this->bookedUnitsOnDate($day, $list);
            if ($booked > $max) {
                $max = $booked;
            }
        }

        return $max;
    }

    /**
     * Jumlah unit tersedia pada rentang tanggal tertentu.
     */
    public function availableUnitsForRange(CarbonInterface $startDate, int $days, ?Collection $rentals = null): int
    {
        $booked = $this->maxBookedInRange($startDate, $days, $rentals);

        return max(0, (int) $this->stock - $booked);
    }

    /**
     * Jumlah unit tersedia hari ini.
     */
    public function getAvailableNowAttribute(): int
    {
        $booked = $this->bookedUnitsOnDate(Carbon::today());

        return max(0, (int) $this->stock - $booked);
    }

    /**
     * Jumlah unit sedang terpakai hari ini.
     */
    public function getBookedNowAttribute(): int
    {
        return $this->bookedUnitsOnDate(Carbon::today());
    }

    /**
     * Cari tanggal terdekat mulai dari $fromDate di mana minimal 1 unit tersedia
     * selama $days hari berturut-turut.
     */
    public function nextAvailableDate(CarbonInterface $fromDate, int $days = 1, ?Collection $rentals = null): Carbon
    {
        $list = $rentals ?? $this->getLoadedBlockingRentals();
        $candidate = $fromDate->copy()->startOfDay();
        $days = max(1, $days);

        // Batasi pencarian hingga 365 hari ke depan untuk mencegah loop tak terbatas.
        for ($i = 0; $i < 365; $i++) {
            if ($this->availableUnitsForRange($candidate, $days, $list) >= 1) {
                return $candidate;
            }
            $candidate->addDay();
        }

        return $candidate;
    }

    /**
     * Tanggal alat kembali tersedia jika hari ini seluruh unit sedang disewa.
     */
    public function getAvailableAgainDateAttribute(): ?Carbon
    {
        if ($this->available_now > 0) {
            return null;
        }

        return $this->nextAvailableDate(Carbon::today()->addDay(), 1);
    }

    /**
     * Daftar jadwal sewa yang sedang berjalan atau akan datang (belum selesai).
     */
    public function getUpcomingRentalsAttribute(): Collection
    {
        $today = Carbon::today();

        return $this->getLoadedBlockingRentals()
            ->filter(function (RentalRequest $rental) use ($today) {
                $end = $rental->end_date;

                return $end !== null && $end->copy()->startOfDay()->gte($today);
            })
            ->sortBy(fn (RentalRequest $rental) => $rental->start_date?->timestamp ?? 0)
            ->values();
    }

    /**
     * Label ringkas ketersediaan untuk ditampilkan pada kartu dan detail.
     */
    public function getAvailabilityBadgeTextAttribute(): string
    {
        $stock = (int) $this->stock;
        $available = $this->available_now;

        if ($stock <= 0) {
            return 'Stok kosong';
        }

        if ($available > 0) {
            return "Tersedia · {$available}/{$stock} unit";
        }

        $next = $this->available_again_date;
        if ($next) {
            return 'Sedang disewa · Tersedia ' . $next->format('d M Y');
        }

        return 'Sedang disewa penuh';
    }
}
