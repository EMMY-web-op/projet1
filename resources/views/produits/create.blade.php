@extends('layouts.app')
@section('content')
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ __('app.products.new') }}</h1>
  <form method="post" action="{{ route('produits.store') }}" enctype="multipart/form-data" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.columns.name') }}</label>
      <input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('name')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.threshold_min') }}</label>
      <input type="number" step="0.001" min="0" name="threshold_min" value="{{ old('threshold_min') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="0">
      @error('threshold_min')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    
    
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.unit') }}</label>
      <select name="unit" class="mt-1 w-full rounded-md border-gray-300" required>
        @php $units = ['baril','bidon','boîte','carton','cL','cm','g','ha','kg','L','m','m²','mL','mg','mm','palette','pièce','sac','tonne']; @endphp
        <option value="" disabled @selected(!old('unit'))>—</option>
        @foreach($units as $u)
          <option value="{{ $u }}" @selected(old('unit')===$u)>{{ $u }}</option>
        @endforeach
      </select>
      @error('unit')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700">Prix unitaire TTC</label>
      <input type="number" step="0.01" min="0" name="price_ttc" value="{{ old('price_ttc') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="0.00">
      @error('price_ttc')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.supplier') }}</label>
      <select name="supplier_id" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        @foreach($suppliers as $id=>$name)
          <option value="{{ $id }}" @selected(old('supplier_id')==$id)>{{ $name }}</option>
        @endforeach
      </select>
      @error('supplier_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.barcode') }}</label>
      <input name="barcode" value="{{ old('barcode') }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('barcode')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.description') }}</label>
      <textarea name="description" class="mt-1 w-full rounded-md border-gray-300" rows="4">{{ old('description') }}</textarea>
      @error('description')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Pièces jointes (images ou PDF)</label>
      <input type="file" name="files[]" multiple accept="image/*,application/pdf" class="mt-1 w-full rounded-md border-gray-300">
      <div class="text-xs text-gray-500 mt-1">Astuce: maintenez Ctrl (Cmd sur Mac) pour sélectionner plusieurs fichiers.</div>
      @error('files')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
      @error('files.*')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2 flex items-center justify-end">
      <div class="flex gap-2">
        <a href="{{ route('produits.index') }}" class="btn-secondary">{{ __('app.actions.cancel') }}</a>
        <button type="submit" class="btn-primary">{{ __('app.actions.save') }}</button>
      </div>
    </div>
  </form>
@endsection


