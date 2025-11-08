<?php

namespace App\Http\Controllers;

use App\Models\Models\Client;
use Illuminate\Http\Request;
use App\Models\Models\Product;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Client::query();
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('contact_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }
        $clients = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'brochures' => ['nullable', 'array', 'max:10'],
            'brochures.*' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:10240'],
        ]);
        $client = Client::create($data);

        if ($request->hasFile('brochures')) {
            foreach ($request->file('brochures') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $storedPath = $uploaded->store('clients', 'public');
                \App\Models\Models\ClientFile::create([
                    'client_id' => $client->id,
                    'path' => $storedPath,
                    'original_name' => $uploaded->getClientOriginalName(),
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }
        }
        return redirect()->route('clients.index')
            ->with('success', 'Client créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return view('clients.show', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'brochures' => ['nullable', 'array', 'max:10'],
            'brochures.*' => ['nullable', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:10240'],
        ]);
        $client->update($data);

        if ($request->hasFile('brochures')) {
            foreach ($request->file('brochures') as $uploaded) {
                if (!$uploaded->isValid()) { continue; }
                $storedPath = $uploaded->store('clients', 'public');
                \App\Models\Models\ClientFile::create([
                    'client_id' => $client->id,
                    'path' => $storedPath,
                    'original_name' => $uploaded->getClientOriginalName(),
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }
        }
        return redirect()->route('clients.index')
            ->with('success', 'Client mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $client_param)
    {
        $client = Client::where('id', $client_param)
            ->orWhere('name', $client_param)
            ->first();

        if (!$client) {
            return redirect()->route('clients.index')
                ->with('success', 'Client supprimé définitivement.');
        }

        DB::transaction(function () use ($client) {
            $client->forceFill([]);
            $client->forceDelete();
        });

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé définitivement.');
    }

    public function downloadFile(\App\Models\Models\ClientFile $file)
    {
        $path = storage_path('app/public/' . $file->path);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $file->original_name);
    }
}


