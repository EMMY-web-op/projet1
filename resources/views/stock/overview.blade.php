@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6 no-print">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.stock.overview') }}</h1>
    <div class="flex gap-2">
      <a href="{{ route('stock.export.csv') }}?{{ http_build_query(request()->query()) }}" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Exporter Excel</a>
      <button type="button" onclick="window.print()" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Imprimer</button>
      <button type="button" onclick="downloadPdf('stock.pdf')" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Télécharger PDF</button>
    </div>
  </div>
  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-6 gap-3">
    <select name="type" class="rounded-md border-gray-300">
      <option value="">{{ __('app.products.type') }}</option>
      <option value="fertilizer" @selected(request('type')==='fertilizer')>{{ __('app.products.types.fertilizer') }}</option>
      <option value="phytosanitary" @selected(request('type')==='phytosanitary')>{{ __('app.products.types.phytosanitary') }}</option>
    </select>
    <select name="supplier_id" class="rounded-md border-gray-300">
      <option value="">{{ __('app.products.supplier') }}</option>
      @isset($suppliers)
        @foreach($suppliers as $id=>$name)
          <option value="{{ $id }}" @selected(request('supplier_id')==$id)>{{ $name }}</option>
        @endforeach
      @endisset
    </select>
    <div>
      <label class="block text-xs text-gray-600 mb-1">Péremption De</label>
      <input type="date" name="expiry_from" value="{{ request('expiry_from') }}" class="rounded-md border-gray-300 w-full">
    </div>
    <div>
      <label class="block text-xs text-gray-600 mb-1">À</label>
      <input type="date" name="expiry_to" value="{{ request('expiry_to') }}" class="rounded-md border-gray-300 w-full">
    </div>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2">{{ __('app.actions.filter') }}</button>
  </form>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden print-area">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.product') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.nav.suppliers') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock total</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.products.threshold_min') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alerte</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @forelse($rows as $r)
        <tr class="{{ $r['isLow'] ? 'bg-red-50' : '' }}">
          <td class="px-4 py-3">{{ $r['product']->name }}</td>
          <td class="px-4 py-3">{{ optional($r['product']->supplier)->name ?? '—' }}</td>
          <td class="px-4 py-3">{{ number_format($r['total'], 3) }} {{ $r['unit'] }}</td>
          <td class="px-4 py-3">{{ $r['threshold'] !== null ? number_format($r['threshold'], 3) . ' ' . $r['unit'] : '—' }}</td>
          <td class="px-4 py-3">
            @if($r['isLow'])
              <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">Bas</span>
            @else
              <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">OK</span>
            @endif
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('app.products.none') }}</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection







