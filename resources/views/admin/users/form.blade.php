@extends('admin.layout')
@section('content')
<form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('superadmin.users.store') }}" class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 space-y-5">
@csrf @if ($user) @method('PUT') @endif
<div><label class="block mb-2 text-sm font-semibold">Nama</label><input name="name" required value="{{ old('name', $user?->name) }}" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-primary"></div>
<div><label class="block mb-2 text-sm font-semibold">Email</label><input type="email" name="email" required value="{{ old('email', $user?->email) }}" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-primary"></div>
<div><label class="block mb-2 text-sm font-semibold">Role</label><select name="role" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-primary">@foreach ($roles as $role)<option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>{{ $role }}</option>@endforeach</select></div>
<div><label class="block mb-2 text-sm font-semibold">Password <span class="font-normal text-on-surface-variant">{{ $user ? '(kosongkan jika tidak diubah)' : '' }}</span></label><input type="password" name="password" {{ $user ? '' : 'required' }} class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-primary"></div>
<div><label class="block mb-2 text-sm font-semibold">Konfirmasi Password</label><input type="password" name="password_confirmation" {{ $user ? '' : 'required' }} class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-primary"></div>
<div class="pt-2 flex justify-end"><button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-3 font-semibold hover:opacity-90"><span class="material-symbols-outlined text-[19px]">save</span>Simpan</button></div>
</form>
@endsection
