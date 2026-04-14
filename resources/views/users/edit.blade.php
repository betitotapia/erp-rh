@extends('layouts.admin')

@section('title', 'Editar usuario')

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Editar usuario</h3>
        </div>

        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="form-group">
                    <label>Nombre completo *</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $user->name) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Correo electrónico *</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email', $user->email) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Rol *</label>
                    <select name="role" class="form-control" required>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('role', $user->role) === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <hr>

                <p class="text-muted">
                    Si no quieres cambiar la contraseña, deja estos campos en blanco.
                </p>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Nueva contraseña</label>
                        <input type="password"
                               name="password"
                               class="form-control">
                    </div>

                    <div class="form-group col-md-6">
                        <label>Confirmar nueva contraseña</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control">
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
