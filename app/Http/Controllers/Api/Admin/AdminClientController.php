<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminClientController extends Controller
{
    /**
     * Listar todos los clientes (solo admin).
     */
    public function index()
    {
        Gate::authorize('acceso-admin');

        $clients = Client::with('user', 'purchases')->get();

        return response()->json([
            'clients' => $clients->map(function ($client) {
                return [
                    'id' => $client->id,
                    'first_name' => $client->first_name,
                    'last_name' => $client->last_name,
                    'email' => $client->user->email ?? null,
                    'phone' => $client->phone,
                    'address' => $client->address,
                    'dui' => $client->dui,
                    'total_purchases' => $client->purchases->count(),
                ];
            }),
        ]);
    }

    /**
     * Ver detalle de un cliente específico.
     */
    public function show(Client $client)
    {
        Gate::authorize('acceso-admin');

        $client->load('user', 'purchases.coupons.offer');

        return response()->json([
            'client' => [
                'id' => $client->id,
                'first_name' => $client->first_name,
                'last_name' => $client->last_name,
                'email' => $client->user->email ?? null,
                'phone' => $client->phone,
                'address' => $client->address,
                'dui' => $client->dui,
                'purchases' => $client->purchases,
            ],
        ]);
    }
}
