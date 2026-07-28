<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Vehicle;
use App\Models\Alert;
use App\Models\Contact;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    

    public function index()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd   = Carbon::now()->endOfWeek();

        // KPI cards
        $kpis = [
            'today_appointments'   => Appointment::whereDate('scheduled_at', $today)->count(),
            'week_appointments'    => Appointment::whereBetween('scheduled_at', [$weekStart, $weekEnd])->count(),
            'vehicles_checked'     => Appointment::where('status', 'termine')->whereMonth('scheduled_at', $today->month)->count(),
            'vehicles_pending'     => Appointment::where('status', 'planifie')->count(),
            'new_clients'          => Client::whereMonth('created_at', $today->month)->count(),
            'unread_messages'      => Contact::where('read', false)->count(),
            'critical_alerts'      => Vehicle::whereNotNull('next_check_date')
                                       ->whereDate('next_check_date', '<=', now()->addDays(7))
                                       ->count(),
            'total_clients'        => Client::count(),
        ];

        // Monthly controls chart data (last 6 months)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $chartData[] = [
                'month' => $month->translatedFormat('M Y'),
                'count' => Appointment::where('status', 'termine')
                            ->whereYear('scheduled_at', $month->year)
                            ->whereMonth('scheduled_at', $month->month)
                            ->count(),
            ];
        }

        // Upcoming appointments today
        $todayAppointments = Appointment::with(['client', 'vehicle', 'service'])
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at')
            ->limit(10)
            ->get();

        // Critical vehicles (due within 30 days)
        $criticalVehicles = Vehicle::with('client')
            ->whereNotNull('next_check_date')
            ->whereDate('next_check_date', '<=', now()->addDays(30))
            ->orderBy('next_check_date')
            ->limit(8)
            ->get();

        // Recent contacts
        $recentContacts = Contact::where('read', false)->latest()->limit(5)->get();

        return view('admin.dashboard', compact('kpis', 'chartData', 'todayAppointments', 'criticalVehicles', 'recentContacts'));
    }
}
