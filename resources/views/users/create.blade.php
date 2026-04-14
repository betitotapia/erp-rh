@extends('layouts.admin')

@section('title', 'Nuevo usuario')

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
            <h3 class="card-title">Nuevo usuario</h3>
        </div>

        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div class="card-body">
                <div class="form-group">
                    <label>Nombre completo *</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Correo electrónico *</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Rol *</label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Selecciona --</option>
                        @foreach ($roles as $value => $label)
                            <option value="{{ $value }}" {{ old('role') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <hr>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Contraseña *</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Confirmar contraseña *</label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               required>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
