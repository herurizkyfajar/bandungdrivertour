<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanSumberController extends Controller
{
    private const PERIODS = ['all', 'day', 'week', 'month', 'year', 'custom'];

    private const SOURCE_LABELS = [
        'instagram' => 'Instagram',
        'ai' => 'AI',
        'website' => 'Website',
        'other' => 'Other',
    ];

    public function index(Request $request)
    {
        $period = $request->input('period', 'all');
        if (!in_array($period, self::PERIODS, true)) {
            $period = 'all';
        }

        [$rangeStart, $rangeEnd, $rangeLabel] = $this->resolveRange($period, $request);

        $query = Booking::query();

        if ($rangeStart) {
            $query->whereDate('created_at', '>=', $rangeStart->toDateString());
        }
        if ($rangeEnd) {
            $query->whereDate('created_at', '<=', $rangeEnd->toDateString());
        }

        $bookings = $query->get(['id', 'info_source', 'info_source_other', 'number_of_passengers', 'status']);

        $cancelStatuses = ['cancelled', 'cancel', 'batal'];

        $sources = [];
        $unknownCount = 0;
        $unknownPassengers = 0;

        foreach ($bookings as $booking) {
            $raw = trim((string) ($booking->info_source ?? ''));
            $passengers = (int) ($booking->number_of_passengers ?? 0);

            if ($raw === '') {
                $unknownCount++;
                $unknownPassengers += $passengers;
                continue;
            }

            $key = mb_strtolower($raw);
            $label = self::SOURCE_LABELS[$key] ?? ucfirst(str_replace('_', ' ', $raw));

            if ($key === 'other') {
                $other = trim((string) ($booking->info_source_other ?? ''));
                if ($other !== '') {
                    $key = 'other:' . mb_strtolower($other);
                    $label = 'Other: ' . $other;
                } else {
                    $key = 'other';
                    $label = 'Other (tanpa keterangan)';
                }
            }

            if (!isset($sources[$key])) {
                $sources[$key] = [
                    'source' => $label,
                    'count' => 0,
                    'passengers' => 0,
                    'cancelled' => 0,
                ];
            }

            $sources[$key]['count']++;
            $sources[$key]['passengers'] += $passengers;
            if (in_array(strtolower((string) $booking->status), $cancelStatuses, true)) {
                $sources[$key]['cancelled']++;
            }
        }

        $totalBookings = $bookings->count();
        $totalKnown = $totalBookings - $unknownCount;

        $rows = collect($sources)
            ->map(function ($row) use ($totalKnown) {
                $row['share'] = $totalKnown > 0 ? round($row['count'] / $totalKnown * 100, 1) : 0.0;
                return $row;
            })
            ->sort(function ($a, $b) {
                $cmp = $b['count'] <=> $a['count'];
                if ($cmp === 0) {
                    $cmp = $b['passengers'] <=> $a['passengers'];
                }
                if ($cmp === 0) {
                    $cmp = strcmp($a['source'], $b['source']);
                }
                return $cmp;
            })
            ->values();

        $uniqueSources = $rows->count();
        $topSource = $rows->first();

        $chartData = $rows->take(10)->map(fn ($row) => [
            'label' => $row['source'],
            'count' => $row['count'],
            'passengers' => $row['passengers'],
        ])->values();

        return view('laporan-sumber.index', [
            'rows' => $rows,
            'chartData' => $chartData,
            'period' => $period,
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
            'rangeLabel' => $rangeLabel,
            'totalBookings' => $totalBookings,
            'uniqueSources' => $uniqueSources,
            'unknownCount' => $unknownCount,
            'unknownPassengers' => $unknownPassengers,
            'topSource' => $topSource,
        ]);
    }

    private function resolveRange(string $period, Request $request): array
    {
        $today = Carbon::today();

        if ($period === 'day') {
            return [$today->copy(), $today->copy(), $today->format('d M Y')];
        }

        if ($period === 'week') {
            $start = $today->copy()->startOfWeek();
            $end = $today->copy()->endOfWeek();

            return [$start, $end, $start->format('d M Y') . ' - ' . $end->format('d M Y')];
        }

        if ($period === 'month') {
            $start = $today->copy()->startOfMonth();
            $end = $today->copy()->endOfMonth();

            return [$start, $end, $start->format('d M Y') . ' - ' . $end->format('d M Y')];
        }

        if ($period === 'year') {
            $start = $today->copy()->startOfYear();
            $end = $today->copy()->endOfYear();

            return [$start, $end, $start->format('d M Y') . ' - ' . $end->format('d M Y')];
        }

        if ($period === 'custom') {
            $start = $this->parseDate($request->input('start_date'));
            $end = $this->parseDate($request->input('end_date'));

            if ($start && $end && $start->greaterThan($end)) {
                [$start, $end] = [$end, $start];
            }

            if ($start && $end) {
                $label = $start->format('d M Y') . ' - ' . $end->format('d M Y');
            } elseif ($start) {
                $label = 'Sejak ' . $start->format('d M Y');
            } elseif ($end) {
                $label = 'Sampai ' . $end->format('d M Y');
            } else {
                $label = 'Semua tanggal';
            }

            return [$start, $end, $label];
        }

        return [null, null, 'Semua data'];
    }

    private function parseDate(?string $value): ?Carbon
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
