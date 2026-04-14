<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // LISTA
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::query()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $roles = [
            'admin'   => 'Administrador',
            'hr'      => 'Recursos humanos',
            'manager' => 'Jefe / Manager',
            'employee'=> 'Empleado',
        ];

        return view('users.index', compact('users', 'roles', 'search'));
    }

    // FORM NUEVO
    public function create()
    {
        $roles = [
            'admin'   => 'Administrador',
            'hr'      => 'Recursos humanos',
            'manager' => 'Jefe / Manager',
            'employee'=> 'Empleado',
        ];

        return view('users.create', compact('roles'));
    }

    // GUARDAR NUEVO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', Rule::in(['admin','hr','manager','employee'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    // FORM EDITAR
    public function edit(User $user)
    {
        $roles = [
            'admin'   => 'Administrador',
            'hr'      => 'Recursos humanos',
            'manager' => 'Jefe / Manager',
            'employee'=> 'Empleado',
        ];

        return view('users.edit', compact('user', 'roles'));
    }

    // ACTUALIZAR
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin','hr','manager','employee'])],

            // password opcional
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->role  = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    // ELIMINAR (opcional, puedes no usarlo)
    public function destroy(User $user)
    {
        // si no quieres permitir borrarse a sí mismo:
        if (auth()->id() === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
