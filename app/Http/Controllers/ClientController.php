<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request) {
        $q = Client::query()->where('active', 1);
        if ($s = $request->get('search')) {
            $q->where('name','like',"%$s%");
        }
        return $q->orderBy('name')->paginate(20);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:40',
            'address' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);
        $client = Client::create($data + ['active' => 1]);
        return response()->json($client, 201);
    }

    public function show(Client $client) {
        return $client;
    }

    public function update(Request $request, Client $client) {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:160',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:40',
            'address' => 'nullable|string',
            'lat' => 'sometimes|required|numeric',
            'lng' => 'sometimes|required|numeric',
            'active' => 'boolean',
        ]);
        $client->update($data);
        return $client->fresh();
    }

    public function destroy(\App\Models\Client $client) {
        $client->update(['active' => 0]); 
        return response()->json(['message' => 'Cliente desactivado']);
    }
}
