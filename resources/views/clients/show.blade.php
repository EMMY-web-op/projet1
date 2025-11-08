@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ $client->name }}</h1>
    <div class="flex gap-2">
      <a href="{{ url('clients/'.$client->getKey().'/edit') }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white text-sm">Modifier</a>
      <form method="POST" action="{{ route('clients.delete', ['client' => $client->getRouteKey()]) }}" onsubmit="return confirm('Supprimer ce client ?')">
        @csrf
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm">Supprimer</button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">Contact</div>
      <div class="text-gray-900">{{ $client->contact_name ?? '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">Téléphone</div>
      <div class="text-gray-900">{{ $client->phone ?? '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">Email</div>
      <div class="text-gray-900">{{ $client->email ?? '—' }}</div>
    </div>
  </div>
  @if($client->address || $client->notes)
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-1">Adresse</div>
    <div class="text-gray-800">{{ $client->address ?? '—' }}</div>
    @if($client->notes)
      <div class="text-sm text-gray-500 mt-4 mb-1">Notes</div>
      <div class="text-gray-800">{{ $client->notes }}</div>
    @endif
  </div>
  @endif

  @php $files = $client->files()->latest()->get(); @endphp
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-3">Documents</div>
    @if($files->isEmpty())
      <div class="text-gray-500">—</div>
    @else
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($files as $f)
          @if(str_starts_with($f->mime_type ?? '', 'image/'))
            <a href="{{ route('clients.files.download', $f) }}" class="block border rounded overflow-hidden">
              <img src="{{ asset('storage/'.$f->path) }}" alt="{{ $f->original_name }}" class="w-full h-32 object-cover">
            </a>
          @else
            <a href="{{ route('clients.files.download', $f) }}" class="block p-3 border rounded text-blue-700 hover:underline">
              {{ $f->original_name }}
            </a>
          @endif
        @endforeach
      </div>
    @endif
  </div>
@endsection


