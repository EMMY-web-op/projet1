@extends('layouts.app')
@section('content')
  <div class="mb-4">
    <a href="{{ route('messages.index') }}" class="text-indigo-600 hover:underline">← Retour</a>
  </div>
  <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <div class="text-sm text-gray-600 mb-2">De: {{ optional($message->sender)->name }} → À: {{ optional($message->recipient)->name }}</div>
    <h1 class="text-xl font-semibold mb-4">{{ $message->subject ?: '(Sans objet)' }}</h1>
    <div class="prose max-w-none whitespace-pre-line">{{ $message->body }}</div>
    <div class="mt-4 text-xs text-gray-500">Envoyé le {{ optional($message->created_at)->format('Y-m-d H:i') }}</div>
    <div class="mt-6 flex gap-3">
      <form method="POST" action="{{ route('messages.destroy', $message) }}" onsubmit="return confirm('Supprimer ce message ?')">
        @csrf @method('DELETE')
        <button class="text-red-600 hover:underline">Supprimer</button>
      </form>
      <a href="{{ route('messages.index') }}" class="text-indigo-600 hover:underline">Retour</a>
    </div>
  </div>
@endsection


