@extends('layouts.admin')

@section('title', 'Editar empleado')

@section('content')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card card-primary">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Editar empleado</h3>
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-secondary">
                        Volver al listado
                    </a>
                </div>

                <form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        {{-- DATOS LABORALES --}}
                        <h5>Datos laborales</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Número de Empleado *</label>
                                    <input type="text" name="employee_number" class="form-control"
                                           value="{{ old('employee_number', $employee->employee_number) }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Departamento *</label>
                                    <select name="departament_id" class="form-control" required>
                                        <option value="">-- Selecciona --</option>
                                        @foreach ($departaments as $departament)
                                            <option value="{{ $departament->id }}"
                                                {{ old('departament_id', $employee->departament_id) == $departament->id ? 'selected' : '' }}>
                                                {{ $departament->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Puesto *</label>
                                    <select name="position_id" class="form-control" required>
                                        <option value="">-- Selecciona --</option>
                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}"
                                                {{ old('position_id', $employee->position_id) == $position->id ? 'selected' : '' }}>
                                                {{ $position->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Nivel</label>
                                    <input type="text" name="level" class="form-control"
                                           value="{{ old('level', $employee->level) }}">
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Sede</label>
                                    <input type="text" name="site" class="form-control"
                                           value="{{ old('site', $employee->site) }}">
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Ingreso</label>
                                        <input type="date" name="hire_date" class="form-control"
                                               value="{{ old('hire_date', $employee->hire_date) }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Alta al IMSS</label>
                                        <input type="date" name="imss_date" class="form-control"
                                               value="{{ old('imss_date', $employee->imss_date) }}">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Salario neto</label>
                                    <input type="number" step="0.01" name="net_salary" class="form-control"
                                           value="{{ old('net_salary', $employee->net_salary) }}">
                                </div>

                                <div class="form-group form-check">
                                    <input type="checkbox" name="active" value="1"
                                           class="form-check-input" id="activeCheck"
                                        {{ old('active', $employee->active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activeCheck">Activo</label>
                                </div>
                            </div>
                        </div>

                        {{-- DATOS PERSONALES --}}
                        <h5 class="mt-4">Datos personales</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Primer Apellido *</label>
                                    <input type="text" name="last_name_1" class="form-control"
                                           value="{{ old('last_name_1', $employee->last_name_1) }}" required>
                                </div>

                                <div class="form-group">
                                    <label>Segundo Apellido</label>
                                    <input type="text" name="last_name_2" class="form-control"
                                           value="{{ old('last_name_2', $employee->last_name_2) }}">
                                </div>

                                <div class="form-group">
                                    <label>Nombre(s) *</label>
                                    <input type="text" name="first_names" class="form-control"
                                           value="{{ old('first_names', $employee->first_names) }}" required>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Fotografía</label><br>

                                    @if ($employee->photo)
                                        <img src="{{ asset('storage/' . $employee->photo) }}"
                                             class="img-circle elevation-2 mb-2"
                                             style="width: 120px; height: 120px; object-fit: cover;">
                                    @endif

                                    <input type="file" name="photo" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="form-group col-md-6">
                                    <label>Sexo</label>
                                    <select name="gender" class="form-control">
                                        <option value="">-- Selecciona --</option>
                                        <option value="Masculino" {{ old('gender', $employee->gender) == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                        <option value="Femenino" {{ old('gender', $employee->gender) == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                        <option value="Otro" {{ old('gender', $employee->gender) == 'Otro' ? 'selected' : '' }}>Otro</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Discapacidad</label>
                                    <input type="text" name="disability" class="form-control"
                                           value="{{ old('disability', $employee->disability) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Fecha de Nacimiento</label>
                                    <input type="date" name="birth_date" class="form-control"
                                           value="{{ old('birth_date', $employee->birth_date) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Edad</label>
                                    <input type="number" name="age" class="form-control"
                                           value="{{ old('age', $employee->age) }}">
                                </div>

                                <div class="form-row">
                                    <div class="col-md-6">

                                        <div class="form-group col-md-6">
                                            <label>Estado Civil</label>
                                            <input type="text" name="marital_status" class="form-control"
                                                   value="{{ old('marital_status', $employee->marital_status) }}">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Tipo de Sangre</label>
                                            <select name="blood_type" class="form-control">
                                                <option value="">-- Selecciona --</option>
                                                @php
                                                    $bloodOptions = ['O+','O-','A+','A-','B+','B-','AB+','AB-'];
                                                @endphp
                                                @foreach ($bloodOptions as $type)
                                                    <option value="{{ $type }}"
                                                        {{ old('blood_type', $employee->blood_type) == $type ? 'selected' : '' }}>
                                                        {{ $type }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- CONTACTO --}}
                        <h5 class="mt-4">Contacto</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group col-md-6">
                                    <label>No. Telefónico</label>
                                    <input type="text" name="phone" class="form-control"
                                           value="{{ old('phone', $employee->phone) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Correo Electrónico</label>
                                    <input type="email" name="email" class="form-control"
                                           value="{{ old('email', $employee->email) }}">
                                </div>

                                {{-- IDENTIFICACIÓN --}}
                                <h5 class="mt-4">Identificación</h5>
                                <hr>

                                <div class="form-group col-md-6">
                                    <label>CURP</label>
                                    <input type="text" name="curp" class="form-control"
                                           value="{{ old('curp', $employee->curp) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group col-md-6">
                                    <label>RFC</label>
                                    <input type="text" name="rfc" class="form-control"
                                           value="{{ old('rfc', $employee->rfc) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>NSS</label>
                                    <input type="text" name="nss" class="form-control"
                                           value="{{ old('nss', $employee->nss) }}">
                                </div>
                            </div>
                        </div>

                        {{-- DIRECCIÓN --}}
                        <h5 class="mt-4">Dirección</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Calle (Dirección)</label>
                                    <input type="text" name="street" class="form-control"
                                           value="{{ old('street', $employee->street) }}">
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label>Número Exterior</label>
                                        <input type="text" name="ext_number" class="form-control"
                                               value="{{ old('ext_number', $employee->ext_number) }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Número Interior</label>
                                        <input type="text" name="int_number" class="form-control"
                                               value="{{ old('int_number', $employee->int_number) }}">
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label>Código Postal</label>
                                        <input type="text" name="postal_code" class="form-control"
                                               value="{{ old('postal_code', $employee->postal_code) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Colonia</label>
                                    <input type="text" name="neighborhood" class="form-control"
                                           value="{{ old('neighborhood', $employee->neighborhood) }}">
                                </div>

                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Municipio/Localidad</label>
                                        <input type="text" name="city" class="form-control"
                                               value="{{ old('city', $employee->city) }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Estado</label>
                                        <input type="text" name="state" class="form-control"
                                               value="{{ old('state', $employee->state) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- CONTACTOS DE EMERGENCIA --}}
                        <h5 class="mt-4">Contactos de emergencia</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Nombre contacto de emergencia 1</label>
                                    <input type="text" name="emergency_contact_name_1" class="form-control"
                                           value="{{ old('emergency_contact_name_1', $employee->emergency_contact_name_1) }}">
                                </div>

                                <div class="form-group">
                                    <label>Teléfono de contacto de emergencia 1</label>
                                    <input type="text" name="emergency_contact_phone_1" class="form-control"
                                           value="{{ old('emergency_contact_phone_1', $employee->emergency_contact_phone_1) }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nombre contacto de emergencia 2</label>
                                    <input type="text" name="emergency_contact_name_2" class="form-control"
                                           value="{{ old('emergency_contact_name_2', $employee->emergency_contact_name_2) }}">
                                </div>

                                <div class="form-group">
                                    <label>Teléfono de contacto de emergencia 2</label>
                                    <input type="text" name="emergency_contact_phone_2" class="form-control"
                                           value="{{ old('emergency_contact_phone_2', $employee->emergency_contact_phone_2) }}">
                                </div>
                            </div>
                        </div>

                        {{-- =======================
                           ACCESO AL PORTAL (AJUSTADO)
                        ======================== --}}
                        <h5 class="mt-4">Acceso al portal</h5>
                        <hr>

                        @php
                            // Requiere: $employee->load('user') en el Controller edit()
                            $user = $employee->user ?? null;
                        @endphp

                        <div class="row">
                            <div class="col-md-12">
                                @if($user)
                                    <div class="alert alert-info">
                                        Este empleado ya tiene acceso como:
                                        <strong>{{ $user->email }}</strong>
                                        (rol: <strong>{{ $user->role ?? 'sin rol' }}</strong>)
                                    </div>

                                    <div class="mb-3">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm"
                                                id="btnResendInvite">
                                            <i class="fas fa-paper-plane"></i>
                                            Reenviar invitación de acceso
                                        </button>
                                        <small class="text-muted d-block mt-1">
                                            Enviará nuevamente el correo para restablecer contraseña.
                                        </small>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        Este empleado aún no tiene usuario de acceso.
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox"
                                               class="custom-control-input"
                                               id="createUserSwitch"
                                               name="update_user"
                                               value="1"
                                               {{ old('update_user') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="createUserSwitch">
                                            {{ $user ? 'Actualizar acceso de este empleado' : 'Crear acceso para este empleado' }}
                                        </label>
                                    </div>
                                    <small class="text-muted">
                                        {{ $user
                                            ? 'Actualiza email/rol y opcionalmente envía link para restablecer contraseña.'
                                            : 'Se creará un usuario y se enviará correo para establecer contraseña.' }}
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6"></div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email de acceso *</label>
                                    <input type="email"
                                           class="form-control"
                                           name="user_email"
                                           value="{{ old('user_email', $user?->email ?? $employee->email) }}"
                                           placeholder="usuario@tuempresa.com">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Rol</label>
                                    @php $roleValue = old('user_role', $user?->role ?? 'employee'); @endphp
                                    <select name="user_role" class="form-control">
                                        <option value="employee" {{ $roleValue === 'employee' ? 'selected' : '' }}>Empleado</option>
                                        <option value="hr"       {{ $roleValue === 'hr' ? 'selected' : '' }}>RH</option>
                                        <option value="admin"    {{ $roleValue === 'admin' ? 'selected' : '' }}>Administrador</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox"
                                               class="custom-control-input"
                                               id="sendResetLink"
                                               name="send_reset_link"
                                               value="1"
                                               {{ old('send_reset_link') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="sendResetLink">
                                            Enviar link para establecer/restablecer contraseña
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @push('scripts')
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const sw = document.getElementById('createUserSwitch');
                            const email = document.querySelector('input[name="user_email"]');
                            const role = document.querySelector('select[name="user_role"]');
                            const reset = document.getElementById('sendResetLink');

                            function toggleAccessFields() {
                                const enabled = sw && sw.checked;
                                if (email) email.disabled = !enabled;
                                if (role) role.disabled = !enabled;
                                if (reset) reset.disabled = !enabled;
                            }

                            if (sw) {
                                sw.addEventListener('change', toggleAccessFields);
                                toggleAccessFields();
                            }

                            // Botón: Reenviar invitación (solo existe si hay usuario)
                            const resendBtn = document.getElementById('btnResendInvite');
                            if (resendBtn) {
                                resendBtn.addEventListener('click', function () {
                                    if (sw) sw.checked = true;
                                    if (reset) reset.checked = true;
                                    toggleAccessFields();
                                    resendBtn.closest('form').submit();
                                });
                            }
                        });
                        </script>
                        @endpush

                    </div>{{-- card-body --}}

                    <div class="card-footer d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">Actualizar empleado</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
