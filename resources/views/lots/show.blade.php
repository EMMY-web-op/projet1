@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.lots.detail') }}</h1>
    <div class="flex gap-2">
      <a href="{{ route('lots.edit', $lot) }}" class="px-3 py-2 rounded-md bg-indigo-600 text-white text-sm">{{ __('app.actions.edit') }}</a>
      <form method="post" action="{{ route('lots.destroy', $lot) }}" onsubmit="return confirm('{{ __('app.lots.confirm_delete') }}')">
        @csrf
        @method('DELETE')
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm">{{ __('app.actions.delete') }}</button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Gauche: dates et lot -->
    <div class="space-y-4">
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500">{{ __('app.lots.number') }}</div>
        <div class="text-gray-900">{{ $lot->lot_number }}</div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500">{{ __('app.lots.entry_date') }}</div>
        <div class="text-gray-900">{{ optional($lot->entry_date)->format('Y-m-d') ?? '—' }}</div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500">{{ __('app.lots.expiry_date') }}</div>
        <div class="text-gray-900">{{ optional($lot->expiration_date)->format('Y-m-d') ?? '—' }}</div>
      </div>
    </div>
    <!-- Droite: infos produit et quantités -->
    <div class="space-y-4">
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500">{{ __('app.lots.product') }}</div>
        <div class="text-gray-900">{{ optional($lot->product)->name }}</div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500">{{ __('app.nav.suppliers') }}</div>
        <div class="text-gray-900">{{ optional($lot->supplier)->name ?? '—' }}</div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500">{{ __('app.lots.remaining') }}</div>
        <div class="text-gray-900">{{ $lot->quantity_remaining }} {{ $lot->unit }}</div>
      </div>
    </div>
  </div>
@endsection
