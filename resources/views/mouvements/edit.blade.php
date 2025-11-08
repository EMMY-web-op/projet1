@extends('layouts.app')
@section('content')
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">Modifier mouvement</h1>
  <form method="post" action="{{ url('mouvements/'.$movement->getKey()) }}" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    @method('PUT')
    <div>
      <label class="block text-sm font-medium text-gray-700">Type</label>
      <select name="direction" class="mt-1 w-full rounded-md border-gray-300" required>
        <option value="initial" @selected(old('direction', $movement->direction)==='initial')>Initiale</option>
        <option value="in" @selected(old('direction', $movement->direction)==='in')>Entree</option>
        <option value="out" @selected(old('direction', $movement->direction)==='out')>Sortie</option>
      </select>
      @error('direction')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Produit</label>
      <select name="product_id" class="mt-1 w-full rounded-md border-gray-300" required>
        @foreach(($products ?? []) as $id=>$name)
          <option value="{{ $id }}" @selected(old('product_id', $movement->product_id)==$id)>{{ $name }}</option>
        @endforeach
      </select>
      @error('product_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Lot (optionnel)</label>
      <select name="lot_id" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        @foreach(($lots ?? []) as $id=>$label)
          <option value="{{ $id }}" @selected(old('lot_id', $movement->lot_id)==$id)>{{ $label }}</option>
        @endforeach
      </select>
      @error('lot_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Numéro de lot (si créer)</label>
      <input name="lot_number" value="{{ old('lot_number') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="ex: L-2025-001">
      @error('lot_number')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Date</label>
      <input type="date" name="movement_date" value="{{ old('movement_date', optional($movement->movement_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('movement_date')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Quantite</label>
      <input name="quantity" type="number" step="0.001" min="0" value="{{ old('quantity', $movement->quantity) }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('quantity')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Unite</label>
      <input name="unit" value="{{ old('unit', $movement->unit) }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('unit')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Numéro de lot (si créer)</label>
      <input name="lot_number" value="{{ old('lot_number') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="ex: L-2025-001">
      @error('lot_number')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Usage prevu</label>
      <input name="intended_use" value="{{ old('intended_use', $movement->intended_use) }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('intended_use')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Notes</label>
      <textarea name="notes" rows="3" class="mt-1 w-full rounded-md border-gray-300">{{ old('notes', $movement->notes) }}</textarea>
      @error('notes')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2 flex items-center justify-end gap-2">
      <a href="{{ route('mouvements.index') }}" class="px-4 py-2 rounded-md border border-gray-300">Annuler</a>
      <button class="px-4 py-2 rounded-md bg-indigo-600 text-white">Enregistrer</button>
    </div>
  </form>
@endsection


