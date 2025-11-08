@extends('layouts.app')
@section('content')
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ __('app.products.edit') }}</h1>
  @if(session('error'))
    <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</div>
  @endif
  @if(session('success'))
    <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">{{ session('success') }}</div>
  @endif
  <form method="post" action="{{ route('produits.update.post', ['produit'=>$product->getRouteKey()]) }}" enctype="multipart/form-data" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.columns.name') }}</label>
      <input name="name" value="{{ old('name', $product->name) }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('name')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.threshold_min') }}</label>
      <input type="number" step="0.001" min="0" name="threshold_min" value="{{ old('threshold_min', optional($product->threshold)->minimum_quantity) }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="0">
      @error('threshold_min')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.unit') }}</label>
      <select name="unit" class="mt-1 w-full rounded-md border-gray-300" required>
        @php $units = ['baril','bidon','boîte','carton','cL','cm','g','ha','kg','L','m','m²','mL','mg','mm','palette','pièce','sac','tonne']; @endphp
        <option value="" disabled>—</option>
        @foreach($units as $u)
          <option value="{{ $u }}" @selected(old('unit', $product->unit)===$u)>{{ $u }}</option>
        @endforeach
      </select>
      @error('unit')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.supplier') }}</label>
      <select name="supplier_id" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        @foreach($suppliers as $id=>$name)
          <option value="{{ $id }}" @selected(old('supplier_id', $product->supplier_id)==$id)>{{ $name }}</option>
        @endforeach
      </select>
      @error('supplier_id')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.barcode') }}</label>
      <input name="barcode" value="{{ old('barcode', $product->barcode) }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('barcode')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Prix unitaire TTC</label>
      <input type="number" step="0.01" min="0" name="price_ttc" value="{{ old('price_ttc', $product->price_ttc) }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="0.00">
      @error('price_ttc')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">{{ __('app.products.description') }}</label>
      <textarea name="description" class="mt-1 w-full rounded-md border-gray-300" rows="4">{{ old('description', $product->description) }}</textarea>
      @error('description')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Pièces jointes (images ou PDF)</label>
      <input type="file" name="files[]" multiple accept="image/*,application/pdf" class="mt-1 w-full rounded-md border-gray-300">
      <div class="text-xs text-gray-500 mt-1">Astuce: maintenez Ctrl (Cmd sur Mac) pour sélectionner plusieurs fichiers.</div>
      @error('files')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
      @error('files.*')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    @php $files = $product->files()->latest()->get(); @endphp
    @if($files->isNotEmpty())
    <div class="md:col-span-2">
      <div class="text-sm text-gray-700 mb-2">Pièces jointes existantes</div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($files as $f)
          <div class="border rounded p-2 flex flex-col gap-2">
            @if(str_starts_with($f->mime_type ?? '', 'image/'))
              <a href="{{ route('produits.files.download', $f) }}" class="block overflow-hidden">
                <img src="{{ asset('storage/'.$f->path) }}" alt="{{ $f->original_name }}" class="w-full h-32 object-cover">
              </a>
            @else
              <a href="{{ route('produits.files.download', $f) }}" class="block text-blue-700 hover:underline">
                {{ $f->original_name }}
              </a>
            @endif
            <form method="post" action="{{ route('produits.files.delete', $f) }}" onsubmit="return confirm('Supprimer ce fichier ?')">
              @csrf
              <button class="text-red-600 text-sm hover:text-red-800">Supprimer</button>
            </form>
          </div>
        @endforeach
      </div>
    </div>
    @endif
    <div class="md:col-span-2 flex items-center justify-end">
      <div class="flex gap-2">
        <a href="{{ route('produits.index') }}" class="btn-secondary">{{ __('app.actions.cancel') }}</a>
        <button type="submit" class="btn-primary">{{ __('app.actions.save') }}</button>
      </div>
    </div>
  </form>
@endsection


