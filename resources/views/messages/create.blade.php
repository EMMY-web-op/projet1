@extends('layouts.app')
@section('content')
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <h1 class="text-xl font-semibold mb-4">Nouveau message</h1>
  <form method="POST" action="{{ route('messages.store') }}" class="bg-white rounded-lg shadow p-6 max-w-2xl">
    @csrf
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <div class="mb-4">
      <label class="block text-sm mb-1">Destinataire</label>
      <select name="recipient_id" class="w-full border rounded px-3 py-2" required>
        @foreach($users as $id=>$name)
          <option value="{{ $id }}" @selected(old('recipient_id')==$id)>{{ $name }}</option>
        @endforeach
      </select>
      @error('recipient_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1">Objet</label>
      <input name="subject" value="{{ old('subject') }}" class="w-full border rounded px-3 py-2" />
      @error('subject')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-6">
      <label class="block text-sm mb-1">Message</label>
      <textarea name="body" rows="6" class="w-full border rounded px-3 py-2" required>{{ old('body') }}</textarea>
      @error('body')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="flex gap-3">
      <button class="btn-primary">Envoyer</button>
      <a href="{{ route('messages.index') }}" class="px-4 py-2">Annuler</a>
    </div>
  </form>
@endsection












