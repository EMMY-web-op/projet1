@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">Messages</h1>
    <a href="{{ route('messages.create') }}" class="btn-primary rounded px-3 py-2 text-sm">Nouveau</a>
  </div>
  @if (session('status'))
    <div class="mb-4 text-sm text-green-700">{{ session('status') }}</div>
  @endif
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-lg shadow">
      <div class="px-4 py-3 border-b font-semibold">Reçus</div>
      <ul>
        @foreach($inbox as $m)
          <li class="px-4 py-3 border-b">
            <a class="hover:underline" href="{{ route('messages.show', $m) }}">{{ $m->subject ?: '(Sans objet)' }}</a>
            <div class="text-xs text-gray-600">De: {{ optional($m->sender)->name }} • {{ optional($m->created_at)->diffForHumans() }}</div>
          </li>
        @endforeach
      </ul>
      <div class="p-3">{{ $inbox->links() }}</div>
    </div>
    <div class="bg-white rounded-lg shadow">
      <div class="px-4 py-3 border-b font-semibold">Envoyés</div>
      <ul>
        @foreach($sent as $m)
          <li class="px-4 py-3 border-b flex items-center justify-between">
            <div>
              <a class="hover:underline" href="{{ route('messages.show', $m) }}">{{ $m->subject ?: '(Sans objet)' }}</a>
              <div class="text-xs text-gray-600">À: {{ optional($m->recipient)->name }} • {{ optional($m->created_at)->diffForHumans() }}</div>
            </div>
            <form method="POST" action="{{ route('messages.destroy', $m) }}" onsubmit="return confirm('Supprimer ce message ?')">
              @csrf @method('DELETE')
              <button class="text-red-600 hover:underline text-sm">Supprimer</button>
            </form>
          </li>
        @endforeach
      </ul>
      <div class="p-3">{{ $sent->links() }}</div>
    </div>
  </div>
@endsection


