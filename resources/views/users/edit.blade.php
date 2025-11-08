@extends('layouts.app')

@section('content')
  <h1 class="text-xl font-semibold mb-4">{{ __('app.users_mgmt.edit') }}</h1>
  <form method="POST" action="{{ route('users.update', $user) }}" class="bg-white rounded-lg shadow p-6 max-w-lg">
    @csrf @method('PUT')
    <div class="mb-4">
      <label class="block text-sm mb-1">{{ __('app.users_mgmt.name') }}</label>
      <input name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2" required />
      @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1">{{ __('app.users_mgmt.email') }}</label>
      <input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2" required />
      @error('email')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1">{{ __('app.users_mgmt.role') }}</label>
      <select name="role" class="w-full border rounded px-3 py-2" required>
        <option value="user" {{ old('role', $user->role)==='user'?'selected':'' }}>{{ __('app.nav.users') }}</option>
        <option value="admin" {{ old('role', $user->role)==='admin'?'selected':'' }}>Administrateur</option>
      </select>
      @error('role')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1">{{ __('app.users_mgmt.password_new_optional') }}</label>
      <input name="password" type="password" class="w-full border rounded px-3 py-2" />
      @error('password')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
    </div>
    <div class="mb-6">
      <label class="block text-sm mb-1">{{ __('app.users_mgmt.password_confirm') }}</label>
      <input name="password_confirmation" type="password" class="w-full border rounded px-3 py-2" />
    </div>
    <div class="flex items-center justify-end gap-2 mt-2">
      <a href="{{ route('users.index') }}" class="btn-secondary">{{ __('app.actions.cancel') }}</a>
      <button type="submit" class="btn-primary">{{ __('app.users_mgmt.update') }}</button>
    </div>
  </form>
@endsection



