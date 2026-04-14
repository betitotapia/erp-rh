@extends('layouts.admin')

@section('title', 'Usuarios')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Usuarios del sistema</h3>

            <div class="card-tools d-flex">

                <form method="GET" action="{{ route('users.index') }}" class="mr-2">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control"
                               placeholder="Buscar nombre o correo"
                               value="{{ $search }}">
                        <span class="input-group-append">
                            <button class="btn btn-default" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </span>
                    </div>
                </form>

                <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-user-plus"></i> Nuevo usuario
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Creado</th>
                        <th style="width: 140px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $roles[$user->role] ?? $user->role }}</td>
                            <td>{{ $user->created_at?->format('d-m-Y H:i') }}</td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}"
                                   class="btn btn-sm btn-info">
                                    Editar
                                </a>

                                @if (auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}"
                                          method="POST"
                                          style="display:inline"
                                          onsubmit="return confirm('¿Eliminar este usuario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
