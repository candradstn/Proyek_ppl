<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function create(array $data)
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $roleTamu = Role::where('nama_role', 'tamu')->first();

        if ($roleTamu) {
            UserRole::create([
                'user_id' => $user->id,
                'role_id' => $roleTamu->id_role ?? $roleTamu->id,
            ]);
        }

        return $user;
    }

    protected function registered(Request $request,$user)
    {
        $userRole = UserRole::with('role')->where('user_id',$user->id)->first();

        session([
            'user_role_id' => $userRole?->role_id,
            'user_role'    => $userRole?->role?->nama_role,
        ]);

        return redirect()->intended(route('katalog'))
            ->with('success', 'Pendaftaran berhasil! Selamat datang.');
    }
}
