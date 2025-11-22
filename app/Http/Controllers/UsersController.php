<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{

    public function index(Request $request)
    {
        $q = User::query()->with('role')->orderBy('id', 'desc');

        if ($s = $request->query('search')) {
            $q->where(function ($qq) use ($s) {
                $qq->where('name', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%");
            });
        }

        if ($roleName = $request->query('role')) {
            $q->whereHas(
                'role',
                fn($query) =>
                $query->where('name', $roleName)
            );
        }

        if (!is_null($request->query('active'))) {
            $q->where('active', (int) $request->query('active'));
        }

        return response()->json($q->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:Users,email'],
            'password' => ['required', 'string', 'min:6', 'max:72'],
            'role_id' => ['required', 'integer', 'exists:Roles,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'active' => ['nullable', 'boolean'],
        ]);

        $user = User::create($data + ['active' => $data['active'] ?? 1]);

        return response()->json($user->load('role'), 201);
    }


    public function show(User $user)
    {
        return $user->load('role');
    }


    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'email' => ['sometimes', 'required', 'email', 'max:190', Rule::unique('Users', 'email')],
            'role_id' => ['sometimes', 'required', 'integer', 'exists:Roles,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'active' => ['nullable', 'boolean'],
        ]);

        $user->update($data);
        return $user->fresh()->load('role');
    }

    public function updatePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:6', 'max:72'],
        ]);
        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json(['message' => 'Contraseña actual incorrecta'], 422);
        }

        $user->password = $data['new_password'];
        $user->save();

        return response()->json(['message' => 'Contraseña actualizada']);
    }


    public function descStatus(Request $request, User $user)
    {
        $data = $request->validate([
            'active' => ['required', 'boolean'],
        ]);

        $user->active = $data['active'];
        $user->save();

        return response()->json([
            'message' => $user->active ? 'Usuario activado' : 'Usuario desactivado',
            'user' => $user->fresh()->only(['id', 'name', 'email', 'active']),
        ]);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(['message' => 'Usuario eliminado']);
    }


    public function assignTechnicians(Request $request, User $supervisor)
    {

        if (!$supervisor->role || $supervisor->role->name !== 'Supervisor') {
            return response()->json(['message' => 'El usuario no es supervisor'], 422);
        }

        $data = $request->validate([
            'technician_ids' => ['required', 'array', 'min:1'],
            'technician_ids.*' => ['integer', 'exists:Users,id'],
        ]);


        $validTechs = User::whereIn('id', $data['technician_ids'])
            ->whereHas('role', fn($q) => $q->where('name', 'Tecnico'))
            ->pluck('id')->all();

        if (count($validTechs) !== count($data['technician_ids'])) {
            return response()->json(['message' => 'Lista incluye usuarios que no son tecnicos'], 422);
        }


        $supervisor->technicians()->sync($validTechs);

        return response()->json([
            'message' => 'Técnicos asignados',
            'technician_ids' => $validTechs
        ]);
    }

    public function listTechnicians(User $supervisor)
    {
        if (!$supervisor->role || $supervisor->role->name !== 'Supervisor') {
            return response()->json(['message' => 'El usuario no es supervisor'], 422);
        }

        return $supervisor->technicians()->with('role')->get();
    }
}
