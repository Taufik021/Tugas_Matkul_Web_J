<?php

namespace App\Http\Controllers;

use App\Models\RentalRequest;
use App\Models\Tool;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tool_id' => ['required', 'integer', 'exists:tools,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'days' => ['required', 'integer', 'min:1', 'max:90'],
        ], [
            'tool_id.required' => 'Pilih alat bangunan yang ingin disewa.',
            'tool_id.exists' => 'Alat yang dipilih tidak tersedia.',
            'customer_name.required' => 'Nama penyewa wajib diisi.',
            'customer_name.max' => 'Nama penyewa maksimal 120 karakter.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.min' => 'Nomor HP / WhatsApp minimal 8 digit.',
            'phone.max' => 'Nomor HP / WhatsApp maksimal 20 karakter.',
            'phone.regex' => 'Format nomor HP / WhatsApp tidak valid.',
            'start_date.required' => 'Tanggal mulai sewa wajib diisi.',
            'start_date.date' => 'Format tanggal mulai sewa tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh di masa lalu.',
            'days.required' => 'Lama sewa wajib diisi.',
            'days.integer' => 'Lama sewa harus berupa angka hari.',
            'days.min' => 'Lama sewa minimal 1 hari.',
            'days.max' => 'Lama sewa maksimal 90 hari.',
        ]);

        $user = Auth::user();
        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $days = (int) $validated['days'];

        $result = DB::transaction(function () use ($validated, $user, $startDate, $days) {
            $tool = Tool::query()->lockForUpdate()->findOrFail($validated['tool_id']);

            if ((int) $tool->stock <= 0) {
                return [
                    'error' => "Maaf, stok {$tool->name} saat ini sedang kosong (0 unit).",
                    'field' => 'tool_id',
                ];
            }

            $blockingRentals = RentalRequest::query()
                ->where('tool_id', $tool->id)
                ->whereIn('status', Tool::BLOCKING_STATUSES)
                ->get();

            $available = $tool->availableUnitsForRange($startDate, $days, $blockingRentals);

            if ($available < 1) {
                $nextAvailable = $tool->nextAvailableDate($startDate->copy()->addDay(), $days, $blockingRentals);

                return [
                    'error' => "Maaf, seluruh unit {$tool->name} ({$tool->stock} unit) sudah disewa pada tanggal {$startDate->format('d M Y')} selama {$days} hari. Alat tersedia kembali mulai {$nextAvailable->format('d M Y')}.",
                    'field' => 'start_date',
                ];
            }

            $rental = RentalRequest::create([
                'tool_id' => $tool->id,
                'user_id' => $user->id,
                'customer_name' => trim($validated['customer_name']),
                'phone' => trim($validated['phone']),
                'start_date' => $startDate->toDateString(),
                'days' => $days,
                'status' => 'pending',
            ]);

            if (empty($user->phone)) {
                $user->update(['phone' => trim($validated['phone'])]);
            }

            return ['rental' => $rental];
        });

        if (isset($result['error'])) {
            return back()
                ->withErrors([$result['field'] => $result['error']])
                ->withInput();
        }

        $rental = $result['rental'];

        return redirect()
            ->route('rentals.success', $rental)
            ->with('rental_created', $rental->id)
            ->with('success', 'Pengajuan sewa berhasil dikirim! Simpan kode booking Anda untuk melacak status.');
    }

    public function success(RentalRequest $rental): View
    {
        $user = Auth::user();
        if (! $user->isAdmin() && $rental->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke bukti penyewaan ini.');
        }

        $rental->load(['tool.category', 'user']);

        return view('rentals.success', compact('rental'));
    }

    public function myRentals(): View
    {
        $user = Auth::user();

        $rentals = RentalRequest::query()
            ->with(['tool.category'])
            ->where('user_id', $user->id)
            ->orderByDesc('id')
            ->get();

        $summary = [
            'total' => $rentals->count(),
            'active' => $rentals->whereIn('status', Tool::BLOCKING_STATUSES)->count(),
            'completed' => $rentals->where('status', 'completed')->count(),
        ];

        return view('rentals.my-rentals', compact('rentals', 'summary'));
    }

    public function cancel(RentalRequest $rental): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->isAdmin() && $rental->user_id !== $user->id) {
            abort(403, 'Anda tidak dapat membatalkan penyewaan milik pengguna lain.');
        }

        if (! $rental->canBeCancelledByUser()) {
            return back()->with('error', "Pengajuan {$rental->booking_code} tidak dapat dibatalkan karena statusnya sudah \"{$rental->status_label}\".");
        }

        $rental->update(['status' => 'rejected']);

        return back()->with('success', "Pengajuan sewa {$rental->booking_code} berhasil dibatalkan dan unit kembali tersedia.");
    }

    public function track(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $rentals = collect();

        if ($query !== '') {
            $normalizedCode = strtoupper($query);
            $codeId = null;

            if (preg_match('/^BS-0*(\d+)$/', $normalizedCode, $matches)) {
                $codeId = (int) $matches[1];
            } elseif (ctype_digit($query) && strlen($query) <= 6) {
                $codeId = (int) $query;
            }

            $digitsOnly = preg_replace('/\D+/', '', $query) ?? '';

            $rentals = RentalRequest::query()
                ->with('tool.category')
                ->where(function ($builder) use ($query, $codeId, $digitsOnly) {
                    if ($codeId !== null) {
                        $builder->orWhere('id', $codeId);
                    }

                    $builder->orWhere('phone', 'like', "%{$query}%");

                    if (strlen($digitsOnly) >= 6) {
                        $builder->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '') LIKE ?", ["%{$digitsOnly}%"]);
                    }
                })
                ->orderByDesc('id')
                ->get();
        }

        return view('rentals.track', [
            'query' => $query,
            'rentals' => $rentals,
        ]);
    }

    public function adminIndex(Request $request): View
    {
        $statusFilter = trim((string) $request->query('status', ''));
        $keyword = trim((string) $request->query('q', ''));

        $counts = [
            'all' => RentalRequest::count(),
            'pending' => RentalRequest::where('status', 'pending')->count(),
            'approved' => RentalRequest::where('status', 'approved')->count(),
            'active' => RentalRequest::where('status', 'active')->count(),
            'completed' => RentalRequest::where('status', 'completed')->count(),
            'rejected' => RentalRequest::where('status', 'rejected')->count(),
        ];

        $rentals = RentalRequest::query()
            ->with(['tool.category', 'user'])
            ->when($statusFilter !== '' && array_key_exists($statusFilter, RentalRequest::STATUSES), function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->when($keyword !== '', function ($query) use ($keyword) {
                $codeId = null;
                if (preg_match('/^BS-0*(\d+)$/i', $keyword, $matches)) {
                    $codeId = (int) $matches[1];
                }

                $query->where(function ($builder) use ($keyword, $codeId) {
                    if ($codeId !== null) {
                        $builder->orWhere('id', $codeId);
                    }

                    $builder->orWhere('customer_name', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%")
                        ->orWhereHas('tool', function ($toolQuery) use ($keyword) {
                            $toolQuery->where('name', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('user', function ($userQuery) use ($keyword) {
                            $userQuery->where('email', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->get();

        $totalEstimatedRevenue = RentalRequest::query()
            ->with('tool')
            ->whereIn('status', ['approved', 'active', 'completed'])
            ->get()
            ->sum(fn (RentalRequest $rental) => $rental->total_price);

        return view('admin.rentals.index', compact(
            'rentals',
            'counts',
            'statusFilter',
            'keyword',
            'totalEstimatedRevenue'
        ));
    }

    public function updateStatus(Request $request, RentalRequest $rental): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(RentalRequest::STATUSES))],
        ]);

        $rental->update(['status' => $validated['status']]);

        return back()->with('success', "Status penyewaan {$rental->booking_code} diperbarui menjadi \"{$rental->status_label}\".");
    }

    public function destroy(RentalRequest $rental): RedirectResponse
    {
        $code = $rental->booking_code;
        $rental->delete();

        return back()->with('success', "Data penyewaan {$code} berhasil dihapus.");
    }
}
