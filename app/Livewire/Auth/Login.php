<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $email    = '';
    public string $password = '';
    public bool   $remember = false;

    protected array $rules = [
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ];

    protected array $messages = [
        'email.required'    => 'El correo es obligatorio.',
        'email.email'       => 'Ingresa un correo válido.',
        'password.required' => 'La contraseña es obligatoria.',
        'password.min'      => 'Mínimo 6 caracteres.',
    ];

    public function login()
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Credenciales incorrectas.');
            return;
        }

        session()->regenerate();

        $destino = auth()->user()->isAdmin()
            ? route('admin.dashboard')
            : route('jugador.dashboard');

        return redirect($destino);
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('layouts.auth', ['equipo' => \App\Models\Equipo::actual()]);
    }
}
