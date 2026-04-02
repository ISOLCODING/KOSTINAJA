<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function generateBookingReport(string $startDate, string $endDate, string $format = 'json')
    {
        $bookings = Booking::with(['kost', 'user'])
            ->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(), 
                Carbon::parse($endDate)->endOfDay()
            ])
            ->get();

        if ($format === 'excel') {
            return $this->exportToExcel($bookings, 'bookings_' . now()->format('Ymd') . '.xlsx');
        }

        return $bookings;
    }

    public function generateRevenueReport(int $year, int $month = null, string $format = 'json')
    {
        $query = Booking::where('status', 'completed')
            ->whereYear('completed_at', $year);
            
        if ($month) {
            $query->whereMonth('completed_at', $month);
        }

        $revenue = $query->select(
            DB::raw('SUM(final_price) as total_revenue'),
            DB::raw('COUNT(id) as total_bookings'),
            DB::raw('MONTH(completed_at) as month')
        )
        ->groupBy('month')
        ->get();

        if ($format === 'excel') {
            return $this->exportToExcel($revenue, "revenue_{$year}.xlsx");
        }

        return $revenue;
    }

    public function exportToExcel($data, string $filename)
    {
        // Implementation for Maatwebsite/Excel or simple CSV
        // For now, return CSV format as string response logic
        $csvData = "ID,Code,Price\n";
        return response($csvData)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function exportToPDF($view, $data, string $filename)
    {
        // Require barryvdh/laravel-dompdf
    }
}
