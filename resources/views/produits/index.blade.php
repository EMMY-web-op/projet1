@extends('layouts.app')
@section('content')
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">{{ __('app.products.title') }}</h1>
    <a href="{{ url('produits/create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">{{ __('app.actions.add') }}</a>
  </div>

  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ __('app.products.search') }}" class="rounded-md border-gray-300">
    <select name="type" class="rounded-md border-gray-300">
      <option value="">{{ __('app.products.type') }}</option>
      <option value="fertilizer" @selected(request('type')==='fertilizer')>{{ __('app.products.types.fertilizer') }}</option>
      <option value="phytosanitary" @selected(request('type')==='phytosanitary')>{{ __('app.products.types.phytosanitary') }}</option>
    </select>
    <select name="supplier_id" class="rounded-md border-gray-300">
      <option value="">{{ __('app.products.supplier') }}</option>
      @isset($suppliers)
        @foreach($suppliers as $id=>$name)
          <option value="{{ $id }}" @selected(request('supplier_id')==$id)>{{ $name }}</option>
        @endforeach
      @endisset
    </select>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2">{{ __('app.actions.filter') }}</button>
  </form>

  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 table-agri">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="{{ request()->fullUrlWithQuery(['sort'=>'name','dir'=> request('dir')==='asc' ? 'desc':'asc']) }}">{{ __('app.columns.name') }}</a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="{{ request()->fullUrlWithQuery(['sort'=>'type','dir'=> request('dir')==='asc' ? 'desc':'asc']) }}">{{ __('app.products.type') }}</a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="{{ request()->fullUrlWithQuery(['sort'=>'unit','dir'=> request('dir')==='asc' ? 'desc':'asc']) }}">{{ __('app.products.unit') }}</a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.products.supplier') }}</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @isset($products)
          @forelse($products as $product)
          <tr>
            <td class="px-4 py-3">{{ $product->name }}</td>
            <td class="px-4 py-3">{{ $product->type === 'fertilizer' ? __('app.products.types.fertilizer') : __('app.products.types.phytosanitary') }}</td>
            <td class="px-4 py-3">{{ $product->unit }}</td>
            <td class="px-4 py-3">{{ optional($product->supplier)->name ?? '—' }}</td>
            <td class="px-4 py-3 text-right">
            <a href="{{ route('produits.show', ['produit'=>$product->getRouteKey()]) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('app.lots.view') }}</a>
            <a href="{{ route('produits.edit', ['produit'=>$product->getRouteKey()]) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('app.actions.edit') }}</a>
              <form method="post" action="{{ route('produits.delete', ['produit'=>$product->getRouteKey()]) }}" class="inline" onsubmit="return confirm('{{ __('app.actions.delete') }} ?')">
                @csrf
                <button class="text-red-600 hover:text-red-800">{{ __('app.actions.delete') }}</button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('app.products.none') }}</td></tr>
          @endforelse
        @else
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('app.products.none') }}</td></tr>
        @endisset
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    @isset($products)
      {{ $products->links() }}
    @endisset
  </div>
@endsection
