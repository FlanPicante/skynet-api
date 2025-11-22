<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\VisitEvent;
use Illuminate\Http\Request;

class VisitController extends Controller
{

    public function index(Request $request)
    {
        $query = Visit::with(['client', 'user', 'supervisor', 'statuss'])
            ->orderByDesc('scheduled_at');


        if ($request->user()->hasRole('Supervisor')) {
            $query->where('supervisor_id', $request->user()->id);
        }

        // Fecha
        $from = $request->query('from');
        $to = $request->query('to');
        if ($from) {

            $query->whereDate('scheduled_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('scheduled_at', '<=', $to);
        }

        // Estado
        if ($status = $request->query('status')) {
            $query->where('status', '=', $status);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('client', function ($qc) use ($search) {
                    $qc->where('name', 'like', '%' . $search . '%');
                })
                    ->orWhereHas('user', function ($qt) use ($search) {
                        $qt->where('name', 'like', '%' . $search . '%')
                            ->whereHas('role', function ($qr) {
                                $qr->where('id', 3);
                            });
                    });

            });
        }


        return response()->json($query->paginate(10));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:Clients,id',
            'technician_id' => 'required|exists:Users,id',
            'scheduled_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $data['supervisor_id'] = $request->user()->id;
        $data['created_by'] = $request->user()->id;
        $data['status'] = 1;

        $visit = Visit::create($data);
        return response()->json($visit->load(['client', 'user']), 201);
    }

    public function show(Visit $visit)
    {
        return $visit->load('client', 'user', 'supervisor', 'statuss');
    }


    public function update(Request $request, Visit $visit)
    {
        $data = $request->validate([
            'scheduled_at' => 'sometimes|date',
            'notes' => 'nullable|string',
            'status' => 'required|exists:Status,id',
            'technician_id' => 'required',
        ]);

        $visit->update($data);
        return response()->json($visit->fresh());
    }


    public function destroy(Visit $visit)
    {
        $visit->update(['status' => 5]);
        return response()->json(['message' => 'Visita cancelada']);
    }


    public function todayForMe(Request $request)
    {
        $today = now()->toDateString();

        $visits = Visit::with('client', 'statuss')
            ->where('technician_id', $request->user()->id)
            ->whereDate('scheduled_at', $today)
            ->whereIn('status', [1, 2, 3])
            ->orderBy('scheduled_at')
            ->get();

        return response()->json($visits);
    }


    public function checkIn(Request $request, Visit $visit)
    {
        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);


        $distance = $this->calculateDistance($visit->client->lat, $visit->client->lng, $data['lat'], $data['lng']);

        //Guardar 
        VisitEvent::create([
            'visit_id' => $visit->id,
            'user_id' => $request->user()->id,
            'event_type' => 'check_in',
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'distance_m' => (int) $distance,
            'status_from' => $visit->status,
            'status_to' => '3',
        ]);

        $visit->update(['status' => '3']);
        return response()->json([
            'message' => 'Check-in registrado',
            'distance_m' => round($distance, 2)
        ]);
    }


    public function addEvent(Request $request, Visit $visit)
    {
        $data = $request->validate([
            'event_type' => 'required|string',
            'status' => 'nullable|string',
        ]);


        $visit->status = $data['status'];
        $visit->save();

        //LOG DE REGISTRO
        VisitEvent::create([
            'visit_id' => $visit->id,
            'user_id' => $request->user()->id,
            'event_type' => $data['event_type'],
            'happened_at' => now()
        ]);

        return response()->json(['message' => 'Evento registrado']);
    }


    public function checkOut(Request $request, Visit $visit)
    {
        $data = $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'summary' => 'nullable|string'
        ]);

        $distance = $this->calculateDistance($visit->client->lat, $visit->client->lng, $data['lat'], $data['lng']);


        VisitEvent::create([
            'visit_id' => $visit->id,
            'user_id' => $request->user()->id,
            'event_type' => 'check_out',
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'distance_m' => (int) $distance,
            'status_from' => $visit->status,
            'status_to' => '4',
        ]);

        $visit->update(['status' => '4']);
        return response()->json([
            'message' => 'Check-out completado',
            'distance_m' => round($distance, 2)
        ]);
    }

    
    public function notify(Visit $visit)
    {
        return response()->json([
            'message' => 'Reporte generado y enviado al cliente',
            'visit' => $visit->id
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; 
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
