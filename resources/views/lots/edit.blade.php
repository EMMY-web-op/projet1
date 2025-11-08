@extends('layouts.app')
@section('content')
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ __('app.lots.edit') }}</h1>
  <form method="post" action="{{ route('lots.update', $lot) }}" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    @csrf
    @method('PUT')
    <!-- Colonne gauche: dates et n° de lot -->
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('app.lots.number') }}</label>
        <input value="{{ $lot->lot_number }}" class="mt-1 w-full rounded-md border-gray-300 bg-gray-100" disabled>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('app.lots.entry_date') }}</label>
        <input name="entry_date" type="date" value="{{ old('entry_date', optional($lot->entry_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-gray-300">
        @error('entry_date')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('app.lots.expiry_date') }}</label>
        <input name="expiration_date" type="date" value="{{ old('expiration_date', optional($lot->expiration_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-gray-300">
        @error('expiration_date')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
      </div>
    </div>

    <!-- Colonne droite: infos produit (sans quantités) -->
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">{{ __('app.lots.product') }}</label>
        <select name="product_id" class="mt-1 w-full rounded-md border-gray-300" required>
          @foreach($products as $id=>$name)
            <option value="{{ $id }}" @selected($lot->product_id==$id)>{{ $name }}</option>
          @endforeach
        </select>
        @error('product_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
      </div>
      <div class="text-sm text-gray-600">L'unité et le fournisseur suivront automatiquement le produit.</div>
    </div>
    <div class="md:col-span-2 flex items-center justify-end gap-2">
      <a href="{{ route('lots.show', $lot) }}" class="px-4 py-2 rounded-md border border-gray-300">{{ __('app.actions.cancel') }}</a>
      <button class="px-4 py-2 rounded-md bg-indigo-600 text-white">{{ __('app.actions.save') }}</button>
    </div>
  </form>
@endsection
