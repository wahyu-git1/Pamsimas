<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>



<!-- Login Card -->

        <div class="login-card">
            <div class="login-header">
                <h3>Selamat Datang</h3>
                <p>Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="email">Username atau Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input 
                            type="text" 
                            id="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Masukkan username atau email"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Masukkan password"
                            required
                        >
                        <span class="password-toggle" onclick="togglePassword()">👁️</span>
                    </div>
                </div>

                <button type="submit" class="btn-login">Masuk</button>

                <div class="divider">
                    <span>atau</span>
                </div>

                <div class="help-text">
                    Butuh bantuan? <a href="#">Hubungi Admin</a>
                </div>
            </form>
        </div>
</div>
