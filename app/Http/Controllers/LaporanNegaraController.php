<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanNegaraController extends Controller
{
    private const PERIODS = ['all', 'day', 'week', 'month', 'year', 'custom'];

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

        $bookings = $query->get(['id', 'country_of_origin', 'number_of_passengers', 'price', 'status']);

        $cancelStatuses = ['cancelled', 'cancel', 'batal'];

        $countries = [];
        $unknownCount = 0;
        $unknownPassengers = 0;

        foreach ($bookings as $booking) {
            $name = trim((string) ($booking->country_of_origin ?? ''));
            $passengers = (int) ($booking->number_of_passengers ?? 0);
            $price = (float) ($booking->price ?? 0);

            if ($name === '') {
                $unknownCount++;
                $unknownPassengers += $passengers;
                continue;
            }

            $key = mb_strtolower($name);
            if (!isset($countries[$key])) {
                $countries[$key] = [
                    'country' => $name,
                    'count' => 0,
                    'passengers' => 0,
                    'revenue' => 0.0,
                    'cancelled' => 0,
                ];
            }

            $countries[$key]['count']++;
            $countries[$key]['passengers'] += $passengers;
            $countries[$key]['revenue'] += $price;
            if (in_array(strtolower((string) $booking->status), $cancelStatuses, true)) {
                $countries[$key]['cancelled']++;
            }
        }

        $totalBookings = $bookings->count();
        $totalKnown = $totalBookings - $unknownCount;

        $rows = collect($countries)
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
                    $cmp = strcmp($a['country'], $b['country']);
                }
                return $cmp;
            })
            ->values();

        $uniqueCountries = $rows->count();
        $topCountry = $rows->first();

        $chartData = $rows->take(10)->map(fn ($row) => [
            'label' => $row['country'],
            'count' => $row['count'],
            'passengers' => $row['passengers'],
        ])->values();

        return view('laporan-negara.index', [
            'rows' => $rows,
            'chartData' => $chartData,
            'period' => $period,
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
            'rangeLabel' => $rangeLabel,
            'totalBookings' => $totalBookings,
            'uniqueCountries' => $uniqueCountries,
            'unknownCount' => $unknownCount,
            'unknownPassengers' => $unknownPassengers,
            'topCountry' => $topCountry,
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
