@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h1>
    <div class="flex gap-2">
      <a href="{{ route('produits.edit', ['produit'=>$product->getRouteKey()]) }}" class="btn-primary text-sm">{{ __('app.actions.edit') }}</a>
      <form method="post" action="{{ route('produits.delete', ['produit'=>$product->getRouteKey()]) }}" onsubmit="return confirm('Supprimer ce produit ?')">
        @csrf
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm">{{ __('app.actions.delete') }}</button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.products.unit') }}</div>
      <div class="text-gray-900">{{ $product->unit }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.products.supplier') }}</div>
      <div class="text-gray-900">{{ optional($product->supplier)->name ?? '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">Prix unitaire TTC</div>
      <div class="text-gray-900">{{ $product->price_ttc !== null ? number_format($product->price_ttc, 2) . ' / ' . $product->unit : '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.products.barcode') }}</div>
      <div class="text-gray-900">{{ $product->barcode ?? '—' }}</div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">{{ __('app.products.threshold_min') }}</div>
      @php $th = $product->threshold; @endphp
      <div class="text-gray-900">{{ $th ? number_format($th->minimum_quantity, 3) . ' ' . $th->unit : '—' }}</div>
    </div>
  </div>
  @if($product->description)
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-1">{{ __('app.products.description') }}</div>
    <div class="text-gray-800">{{ $product->description }}</div>
  </div>
  @endif

  @php $files = $product->files()->latest()->get(); @endphp
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-3">Pièces jointes</div>
    @if($files->isEmpty())
      <div class="text-gray-500">—</div>
    @else
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($files as $f)
          @if(str_starts_with($f->mime_type ?? '', 'image/'))
            <a href="{{ route('produits.files.download', $f) }}" class="block border rounded overflow-hidden">
              <img src="{{ asset('storage/'.$f->path) }}" alt="{{ $f->original_name }}" class="w-full h-32 object-cover">
            </a>
          @else
            <a href="{{ route('produits.files.download', $f) }}" class="block p-3 border rounded text-blue-700 hover:underline">
              {{ $f->original_name }}
            </a>
          @endif
        @endforeach
      </div>
    @endif
  </div>

  @php $lots = $product->lots()->latest('entry_date')->get(); @endphp
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-3">{{ __('app.nav.lots') }}</div>
    @if($lots->isEmpty())
      <div class="text-gray-500">{{ __('app.lots.none') }}</div>
    @else
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.number') }}</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.entry_date') }}</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.expiry_date') }}</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.remaining') }}</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            @foreach($lots as $lot)
            <tr>
              <td class="px-4 py-2">{{ $lot->lot_number }}</td>
              <td class="px-4 py-2">{{ optional($lot->entry_date)->format('Y-m-d') ?? '—' }}</td>
              <td class="px-4 py-2">{{ optional($lot->expiration_date)->format('Y-m-d') ?? '—' }}</td>
              <td class="px-4 py-2">{{ number_format($lot->quantity_remaining, 3) }} {{ $lot->unit }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection


