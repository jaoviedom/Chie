@extends('layouts.app')

@section('title', 'Usuarios y Roles — SENA')
@section('header_title', 'Usuarios y Roles')

@section('content')
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
        <label for="q" class="sr-only">Buscar usuario</label>
        <input id="q" name="q" type="search" value="{{ $search ?? '' }}" placeholder="Buscar por nombre o correo..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#39A900]">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#00324D] hover:bg-[#002235] text-white text-xs font-semibold">
            Buscar
        </button>
    </form>

    <div class="flex flex-col gap-3">
        @foreach ($users as $user)
            <form method="POST" action="{{ route('admin.users.role', $user) }}" class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                @csrf
                @method('PATCH')
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-sm font-bold text-slate-900">{{ $user->name }}</p>
                        @if ($user->role === 'Pendiente')
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Pendiente</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <label for="role-{{ $user->id }}" class="sr-only">Rol de {{ $user->name }}</label>
                    <select id="role-{{ $user->id }}" name="role" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#39A900]">
                        @foreach (['Pendiente', 'Aprendiz', 'Instructor', 'Coordinador', 'Admin'] as $roleOption)
                            <option value="{{ $roleOption }}" @selected($user->role === $roleOption)>{{ $roleOption }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#39A900] hover:bg-[#2e8800] text-white text-xs font-semibold shadow-sm transition">
                        Guardar
                    </button>
                </div>
            </form>
        @endforeach
    </div>

    <div class="mt-2">
        {{ $users->links() }}
    </div>
@endsection
