@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6 no-print">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.nav.movements') }}</h1>
    <div class="flex gap-2 no-print">
      @if(empty($readOnly))
        <a href="{{ url('mouvements/create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('app.actions.add') }}</a>
      @endif
      @if(!empty($readOnly) && $readOnly)
        <a href="{{ route('exports.mouvements') }}" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Exporter Excel</a>
        <a href="{{ route('mouvements.export') }}" class="hidden">Alt</a>
        <button onclick="window.print()" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Imprimer</button>
        <button onclick="downloadPdf()" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Télécharger PDF</button>
      @endif
    </div>
  </div>

  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <select name="product_id" class="rounded-md border-gray-300">
      <option value="">{{ __('app.actions.filter') }} {{ __('app.columns.product') }}</option>
      @isset($products)
        @foreach($products as $id=>$name)
          <option value="{{ $id }}" @selected(request('product_id')==$id)>{{ $name }}</option>
        @endforeach
      @endisset
    </select>
    <select name="direction" class="rounded-md border-gray-300">
      <option value="">{{ __('app.columns.type') }}</option>
      <option value="in" @selected(request('direction')==='in')>{{ __('app.movements.in') }}</option>
      <option value="out" @selected(request('direction')==='out')>{{ __('app.movements.out') }}</option>
      <option value="initial" @selected(request('direction')==='initial')>Initiale</option>
    </select>
    <select name="client_id" class="rounded-md border-gray-300">
      <option value="">Client</option>
      @isset($clients)
        @foreach($clients as $id=>$name)
          <option value="{{ $id }}" @selected(request('client_id')==$id)>{{ $name }}</option>
        @endforeach
      @endisset
    </select>
    <select name="culture" class="rounded-md border-gray-300">
      <option value="">Culture</option>
      @isset($cultures)
        @foreach($cultures as $culture)
          <option value="{{ $culture }}" @selected(request('culture')==$culture)>{{ $culture }}</option>
        @endforeach
      @endisset
    </select>
    <div>
      <label class="block text-xs text-gray-600 mb-1">De</label>
      <input type="date" name="from" value="{{ request('from') }}" class="rounded-md border-gray-300 w-full">
    </div>
    <div>
      <label class="block text-xs text-gray-600 mb-1">À</label>
      <input type="date" name="to" value="{{ request('to') }}" class="rounded-md border-gray-300 w-full">
    </div>
    <select name="user_id" class="rounded-md border-gray-300">
      <option value="">{{ __('app.columns.user') }}</option>
      @isset($users)
        @foreach($users as $id=>$name)
          <option value="{{ $id }}" @selected(request('user_id')==$id)>{{ $name }}</option>
        @endforeach
      @endisset
    </select>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2">{{ __('app.actions.filter') }}</button>
  </form>

  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden print-area">
    <!-- En-tête impression: date à gauche, logo à droite -->
    <div class="pdf-header" style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #e5e7eb">
      <div style="font-size:12px;color:#6b7280">{{ now()->format('Y-m-d H:i') }}</div>
      <div class="print-logo" style="height:40px;line-height:0">@include('partials.logo')</div>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.date') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.product') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.lot') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.type') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.quantity') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix total</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.user') }}</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @isset($mouvements)
          @forelse($mouvements as $m)
          <tr>
            <td class="px-4 py-3">{{ optional($m->movement_date)->format('Y-m-d') ?? $m->created_at->format('Y-m-d') }}</td>
            <td class="px-4 py-3">{{ optional($m->product)->name }}</td>
            <td class="px-4 py-3">{{ optional($m->lot)->lot_number ?? '—' }}</td>
            <td class="px-4 py-3">
              @if($m->direction==='in') {{ __('app.movements.in') }}
              @elseif($m->direction==='out') {{ __('app.movements.out') }}
              @else Initiale @endif
            </td>
            <td class="px-4 py-3">{{ $m->quantity }} {{ $m->unit }}</td>
            <td class="px-4 py-3">
              @php $price = $m->product ? $m->product->price_ttc : 0; @endphp
              @if($price > 0)
                {{ number_format($price, 2, ',', ' ') }} DH
              @else
                —
              @endif
            </td>
            <td class="px-4 py-3">
              @php 
                $price = $m->product ? $m->product->price_ttc : 0;
                $quantity = $m->quantity;
                $totalPrice = $price * $quantity;
              @endphp
              @if($price > 0)
                {{ number_format($totalPrice, 2, ',', ' ') }} DH
              @else
                —
              @endif
            </td>
            <td class="px-4 py-3">{{ optional($m->user)->name ?? '—' }}</td>
            @if(empty($readOnly))
            <td class="px-4 py-3 text-right">
                <a href="{{ route('mouvements.show', $m) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('app.lots.view') }}</a>
                <a href="{{ route('mouvements.edit', $m) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('app.actions.edit') }}</a>
                <form method="post" action="{{ route('mouvements.delete', ['mouvement'=>$m->getRouteKey()]) }}" class="inline" onsubmit="return confirm('{{ __('app.movements.confirm_delete') }}')">
                  @csrf
                  <button class="text-red-600 hover:text-red-800">{{ __('app.actions.delete') }}</button>
                </form>
              </td>
            @else
              <td class="px-4 py-3 text-right no-print"></td>
            @endif
          </tr>
          @empty
          <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">{{ __('app.movements.none') }}</td></tr>
          @endforelse
        @else
          <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500">{{ __('app.movements.none') }}</td></tr>
        @endisset
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    @isset($mouvements)
      {{ $mouvements->links() }}
    @endisset
  </div>
@endsection
