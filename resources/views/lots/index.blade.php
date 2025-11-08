@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.lots.title') }}</h1>
    <a href="{{ url('lots/create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('app.actions.add') }}</a>
  </div>
  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <select name="product_id" class="rounded-md border-gray-300">
      <option value="">{{ __('app.lots.product') }}</option>
      @isset($products)
        @foreach($products as $id=>$name)
          <option value="{{ $id }}" @selected(request('product_id')==$id)>{{ $name }}</option>
        @endforeach
      @endisset
    </select>
    <select name="expiry" class="rounded-md border-gray-300">
      <option value="">{{ __('app.lots.expiry') }}</option>
      <option value="soon" @selected(request('expiry')==='soon')>{{ __('app.lots.soon_expiring') }}</option>
      <option value="expired" @selected(request('expiry')==='expired')>{{ __('app.lots.expired') }}</option>
    </select>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2">{{ __('app.actions.filter') }}</button>
  </form>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.product') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.lot') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.entry') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.expiry') }}</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.lots.remaining') }}</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @isset($lots)
          @forelse($lots as $lot)
          <tr>
            <td class="px-4 py-3">{{ optional($lot->product)->name }}</td>
            <td class="px-4 py-3">{{ $lot->lot_number }}</td>
            <td class="px-4 py-3">{{ optional($lot->entry_date)->format('Y-m-d') ?? '—' }}</td>
            <td class="px-4 py-3">{{ optional($lot->expiration_date)->format('Y-m-d') ?? '—' }}</td>
            <td class="px-4 py-3">{{ $lot->quantity_remaining }} {{ $lot->unit }}</td>
            <td class="px-4 py-3 text-right"><a href="{{ route('lots.show', $lot) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('app.lots.view') }}</a></td>
          </tr>
          @empty
          <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">{{ __('app.lots.none') }}</td></tr>
          @endforelse
        @else
          <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">{{ __('app.lots.none') }}</td></tr>
        @endisset
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    @isset($lots)
      {{ $lots->links() }}
    @endisset
  </div>
@endsection
