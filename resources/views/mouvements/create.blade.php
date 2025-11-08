@extends('layouts.app')
@section('content')
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">Nouveau mouvement</h1>
  <form method="post" action="{{ route('mouvements.store') }}" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    <div>
      <label class="block text-sm font-medium text-gray-700">Type</label>
      <select name="direction" class="mt-1 w-full rounded-md border-gray-300" required>
        <option value="initial">Initiale</option>
        <option value="in">Entree</option>
        <option value="out">Sortie</option>
      </select>
      @error('direction')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Produit</label>
      <select name="product_id" class="mt-1 w-full rounded-md border-gray-300" required>
        @foreach($products as $id=>$name)
          <option value="{{ $id }}">{{ $name }}</option>
        @endforeach
      </select>
      @error('product_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Lot (optionnel)</label>
      <select name="lot_id" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        @foreach($lots as $id=>$label)
          <option value="{{ $id }}">{{ $label }}</option>
        @endforeach
      </select>
      @error('lot_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Client (pour sortie)</label>
      <select name="client_id" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        @foreach($clients as $id=>$name)
          <option value="{{ $id }}">{{ $name }}</option>
        @endforeach
      </select>
      @error('client_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    
    <div>
      <label class="block text-sm font-medium text-gray-700">Quantite</label>
      <input name="quantity" type="number" step="0.001" min="0" value="{{ old('quantity', 0) }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('quantity')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Unite</label>
      <input name="unit" value="{{ old('unit') }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('unit')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Date</label>
      <input name="movement_date" type="date" value="{{ old('movement_date', now()->toDateString()) }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('movement_date')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Culture</label>
      <input name="culture" value="{{ old('culture') }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('culture')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Notes</label>
      <textarea name="notes" rows="3" class="mt-1 w-full rounded-md border-gray-300">{{ old('notes') }}</textarea>
      @error('notes')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2 flex items-center justify-end gap-2">
      <a href="{{ route('mouvements.index') }}" class="btn-secondary">Annuler</a>
      <button type="submit" class="btn-primary">Enregistrer</button>
    </div>
  </form>
@endsection


