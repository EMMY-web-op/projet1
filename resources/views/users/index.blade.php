@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">{{ __('app.users_mgmt.title') }}</h1>
    <a href="{{ route('users.create') }}" class="btn-primary rounded px-3 py-2 text-sm">{{ __('app.users_mgmt.new') }}</a>
  </div>
  @if (session('status'))
    <div class="mb-4 text-sm text-green-700">{{ session('status') }}</div>
  @endif
  <div class="bg-white rounded-lg shadow">
    <table class="w-full text-sm">
      <thead>
        <tr class="border-b">
          <th class="text-left p-3">{{ __('app.users_mgmt.name') }}</th>
          <th class="text-left p-3">{{ __('app.users_mgmt.email') }}</th>
          <th class="text-left p-3">{{ __('app.users_mgmt.role') }}</th>
          <th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
          <tr class="border-b">
            <td class="p-3">{{ $user->name }}</td>
            <td class="p-3">{{ $user->email }}</td>
            <td class="p-3">{{ $user->role }}</td>
            <td class="p-3 text-right">
              <a href="{{ route('users.edit', $user) }}" class="link-primary hover:underline">{{ __('app.actions.edit') }}</a>
              @if(auth()->id() !== $user->id)
              <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline ml-3" onsubmit="return confirm('{{ __('app.users_mgmt.confirm_delete') }}')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline">{{ __('app.actions.delete') }}</button>
              </form>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-4">{{ $users->links() }}</div>
@endsection
