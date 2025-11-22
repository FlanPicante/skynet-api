<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetricsController extends Controller
{
    public function summary(Request $request)
    {
        $today = now()->toDateString();

        $clientsTotal     = Client::count();
        $techniciansTotal = User::whereHas('role', fn($q) => $q->where('name', 'Tecnico'))->count();

        $visitsToday = Visit::whereDate('scheduled_at', $today)->count();

        $visitsTodayDone = Visit::whereDate('scheduled_at', $today)
            ->where('status', '4') 
            ->count();

        $visitsTodayByStatus = Visit::select('status', DB::raw('COUNT(*) as total'))
            ->whereDate('scheduled_at', $today)
            ->groupBy('status')
            ->get();

        return response()->json([
            'clients_total'        => $clientsTotal,
            'technicians_total'    => $techniciansTotal,
            'visits_today'         => $visitsToday,
            'visits_today_done'    => $visitsTodayDone,
            'visits_today_by_status' => $visitsTodayByStatus,
        ]);
    }
}
