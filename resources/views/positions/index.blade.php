@extends('layouts.admin')

@section('title', 'Departamentos')

@section('content')

    @if (session('success'))
        <div style="color: green; margin-bottom: 10px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERRORES --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
 <div class="row">
    {{-- FORMULARIO DE ALTA --}}
  <div class="col-md-4">
    <div class="card card-primary">
                    <div class="card-header">
                         <h3>Nuevo puesto</h3>
                    </div>
        <form method="POST" action="{{ route('positions.store') }}">
        @csrf

      <div class="card-body">
                <div class="form-group">
                    <label>Departamento *</label><br>
                    <select class="form-control" name="departament_id" required>
                        <option value="">-- Selecciona --</option>
                        @foreach ($departaments as $departament)
                            <option value="{{ $departament->id }}" {{ old('departament_id') == $departament->id ? 'selected' : '' }}>
                                {{ $departament->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Nombre del puesto *</label><br>
                    <input class="form-control" type="text" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="form-group">
                    <label>Clave (opcional)</label><br>
                    <input class="form-control" type="text" name="code" value="{{ old('code') }}">
                </div>

                <div class="form-group">
                    <label>Sueldo base (opcional)</label><br>
                    <input class="form-control" type="number" step="0.01" name="base_salary" value="{{ old('base_salary') }}">
                </div>

                <div class="form-group">
                    <label>Descripción</label><br>
                    <textarea class="form-control" name="description">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>
                        <input class="form-check-input" type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}>
                        Activo
                    </label>
                </div>
            </div>
                <div class="card-footer">
                        <button class="btn btn-primary" type="submit">Guardar</button>
                    </div>
        </form>
     </div>
        
    </div>
    {{-- FIN FORMULARIO DE ALTA --}}
   

    {{-- LISTADO DE PUESTOS --}}
    <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Lista de Puestos</h3>
                </div>
    <div class="card-body p-0">

        <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Puesto</th>
                <th>Departamento</th>
                <th>Clave</th>
                <th>Sueldo base</th>
                <th>Activo</th>
                <th>Creado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($positions as $position)
                <tr>
                    <td>{{ $position->id }}</td>
                    <td>{{ $position->name }}</td>
                    <td>{{ $position->departament?->name }}</td>
                    <td>{{ $position->code }}</td>
                    <td>{{ $position->base_salary }}</td>
                    <td>{{ $position->active ? 'Sí' : 'No' }}</td>
                    <td>{{ $position->created_at }}</td>
                    <td>
                        <a href="{{ route('positions.edit', $position) }}" class="btn btn-sm btn-info">Editar</a>

                        <form action="{{ route('positions.destroy', $position) }}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('¿Seguro que deseas eliminar este puesto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"  class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No hay puestos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
                @if ($positions->hasPages())
                    <div class="card-footer">
                        {{ $positions->links() }}
                    </div>
                @endif
            </div>
    </div>
   </div> 
    {{-- FIN LISTADO DE PUESTOS --}}
@endsection

