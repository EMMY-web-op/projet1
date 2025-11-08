@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.suppliers.title') }}</h1>
    <a href="{{ url('fournisseurs/create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('app.actions.add') }}</a>
  </div>

  @if(session('success'))
    <div class="mb-4 rounded-md bg-green-50 text-green-800 border border-green-200 px-4 py-2 text-sm">
      {{ session('success') }}
    </div>
  @endif

  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('app.suppliers.search') }}" class="rounded-md border-gray-300">
    <button class="rounded-md bg-gray-800 text-white px-4 py-2">{{ __('app.actions.filter') }}</button>
  </form>

  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.columns.name') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.suppliers.contact') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.suppliers.phone') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.suppliers.email') }}</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @isset($suppliers)
          @forelse($suppliers as $s)
          <tr>
            <td class="px-4 py-3">{{ $s->name }}</td>
            <td class="px-4 py-3">{{ $s->contact_name ?? '—' }}</td>
            <td class="px-4 py-3">{{ $s->phone ?? '—' }}</td>
            <td class="px-4 py-3">{{ $s->email ?? '—' }}</td>
            <td class="px-4 py-3 text-right">
              <form method="POST" action="{{ route('fournisseurs.delete', ['fournisseur' => $s->getRouteKey()]) }}" onsubmit="return confirm('{{ __('app.suppliers.confirm_delete') }}')" class="inline">
                @csrf
                <button class="text-red-600 hover:text-red-800">{{ __('app.actions.delete') }}</button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('app.suppliers.none') }}</td></tr>
          @endforelse
        @else
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('app.suppliers.none') }}</td></tr>
        @endisset
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    @isset($suppliers)
      {{ $suppliers->links() }}
    @endisset
  </div>
@endsection
