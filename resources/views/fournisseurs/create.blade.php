@extends('layouts.app')
@section('content')
  <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ __('app.suppliers.new') }}</h1>
  <form method="post" action="{{ route('fournisseurs.store') }}" enctype="multipart/form-data" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    @csrf
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.columns.name') }}</label>
      <input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border-gray-300" required>
      @error('name')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Spécialité</label>
      <select name="specialty" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        <option value="fertilizer" @selected(old('specialty')==='fertilizer')>Fertilisant</option>
        <option value="phytosanitary" @selected(old('specialty')==='phytosanitary')>Phytosanitaire</option>
        <option value="both" @selected(old('specialty')==='both')>Les deux</option>
      </select>
      @error('specialty')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Site web</label>
      <input name="website" value="{{ old('website') }}" placeholder="https://exemple.com" class="mt-1 w-full rounded-md border-gray-300">
      @error('website')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Brochures (images ou PDF)</label>
      <input type="file" name="brochures[]" multiple accept="image/*,application/pdf" class="mt-1 w-full rounded-md border-gray-300">
      <div class="text-xs text-gray-500 mt-1">Astuce: maintenez Ctrl (Cmd) pour sélectionner plusieurs fichiers (max 10).</div>
      @error('brochures')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
      @error('brochures.*')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.suppliers.contact') }}</label>
      <input name="contact_name" value="{{ old('contact_name') }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('contact_name')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.suppliers.phone') }}</label>
      <input name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('phone')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">{{ __('app.suppliers.email') }}</label>
      <input name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('email')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">{{ __('app.suppliers.address') }}</label>
      <input name="address" value="{{ old('address') }}" class="mt-1 w-full rounded-md border-gray-300">
      @error('address')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">{{ __('app.suppliers.notes') }}</label>
      <textarea name="notes" rows="3" class="mt-1 w-full rounded-md border-gray-300">{{ old('notes') }}</textarea>
      @error('notes')<div class="text-sm text-red-600">{{ $message }}</div>@enderror
    </div>
    <div class="md:col-span-2 flex items-center justify-end gap-2">
      <a href="{{ route('fournisseurs.index') }}" class="px-4 py-2 rounded-md border border-gray-300">{{ __('app.actions.cancel') }}</a>
      <button class="px-4 py-2 rounded-md bg-indigo-600 text-white">{{ __('app.actions.save') }}</button>
    </div>
  </form>
@endsection


