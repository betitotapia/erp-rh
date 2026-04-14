@extends('layouts.app')

@section('title', 'Asistencias')

@section('content')
<div class="container">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <h4 class="mb-0">Asistencias</h4>
      <form class="d-flex gap-2" method="GET">
        <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control">
        <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control">
        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Nombre o # empleado">
        <select name="type" class="form-select">
          <option value="">Todos</option>
          <option value="in"  @selected($type==='in')>Entradas</option>
          <option value="out" @selected($type==='out')>Salidas</option>
        </select>
        <button class="btn btn-primary">Filtrar</button>
      </form>
    </div>

    <div class="card-body table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Fecha/Hora</th>
            <th>Empleado</th>
            <th>Tipo</th>
            <th>Horario</th>
            <th>Estatus</th>
            <th>Origen</th>
          </tr>
        </thead>
        <tbody>
        @forelse($records as $r)
          <tr>
            <td>{{ $r->registered_at->format('d/m/Y H:i:s') }}</td>
            <td>
              <div class="fw-bold">
                {{ $r->employee?->last_name_1 }} {{ $r->employee?->last_name_2 }} {{ $r->employee?->first_names }}
              </div>
              <small class="text-muted">#{{ $r->employee?->employee_number }}</small>
            </td>
            <td>
              <span class="badge bg-{{ $r->type==='in' ? 'success' : 'secondary' }}">
                {{ $r->type==='in' ? 'Entrada' : 'Salida' }}
              </span>
            </td>
            <td>
              @if($r->schedule_start)
                {{ $r->schedule_start }} (tol {{ $r->tolerance }}m)
              @else
                <span class="text-muted">Sin horario</span>
              @endif
            </td>
            <td>
              @if($r->type !== 'in')
                <span class="text-muted">—</span>
              @else
                @if($r->punctuality === 'on_time')
                  <span class="badge bg-success">A tiempo</span>
                @elseif($r->punctuality === 'late')
                  <span class="badge bg-danger">Retardo</span>
                @else
                  <span class="badge bg-warning text-dark">Sin horario</span>
                @endif
              @endif
            </td>
            <td>{{ $r->source }}</td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted">Sin registros</td></tr>
        @endforelse
        </tbody>
      </table>

      {{ $records->links() }}
    </div>
  </div>
</div>
@endsection
