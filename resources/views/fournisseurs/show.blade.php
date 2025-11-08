@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ $supplier->name }}</h1>
    <div class="flex gap-2">
      <a href="{{ url('fournisseurs/'.$supplier->getKey().'/edit') }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white text-sm">{{ __('app.actions.edit') }}</a>
      <form method="POST" action="{{ route('fournisseurs.delete', ['fournisseur' => $supplier->getRouteKey()]) }}" onsubmit="return confirm('{{ __('app.suppliers.confirm_delete') }}')">
        @csrf
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm">{{ __('app.actions.delete') }}</button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.suppliers.contact') }}</div>
      <div class="text-gray-900">{{ $supplier->contact_name ?? '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.suppliers.phone') }}</div>
      <div class="text-gray-900">{{ $supplier->phone ?? '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.suppliers.email') }}</div>
      <div class="text-gray-900">{{ $supplier->email ?? '—' }}</div>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">Spécialité</div>
      <div class="text-gray-900">
        @if($supplier->specialty==='fertilizer') Fertilisant
        @elseif($supplier->specialty==='phytosanitary') Phytosanitaire
        @elseif($supplier->specialty==='both') Les deux
        @else — @endif
      </div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 md:col-span-2">
      <div class="text-sm text-gray-500">Site web</div>
      <div class="text-gray-900">
        @if($supplier->website)
          <a href="{{ $supplier->website }}" target="_blank" class="text-blue-700 hover:underline">{{ $supplier->website }}</a>
        @else — @endif
      </div>
    </div>
  </div>
  @if($supplier->address || $supplier->notes)
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-1">{{ __('app.suppliers.address') }}</div>
    <div class="text-gray-800">{{ $supplier->address ?? '—' }}</div>
    @if($supplier->notes)
      <div class="text-sm text-gray-500 mt-4 mb-1">{{ __('app.suppliers.notes') }}</div>
      <div class="text-gray-800">{{ $supplier->notes }}</div>
    @endif
  </div>
  @endif

  @php $files = $supplier->files()->latest()->get(); @endphp
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-3">Brochures</div>
    @if($files->isEmpty())
      <div class="text-gray-500">—</div>
    @else
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($files as $f)
          @if(str_starts_with($f->mime_type ?? '', 'image/'))
            <a href="{{ route('fournisseurs.files.download', $f) }}" class="block border rounded overflow-hidden">
              <img src="{{ asset('storage/'.$f->path) }}" alt="{{ $f->original_name }}" class="w-full h-32 object-cover">
            </a>
          @else
            <a href="{{ route('fournisseurs.files.download', $f) }}" class="block p-3 border rounded text-blue-700 hover:underline">
              {{ $f->original_name }}
            </a>
          @endif
        @endforeach
      </div>
    @endif
  </div>
@endsection


