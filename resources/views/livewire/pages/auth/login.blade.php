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
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl p-12 shadow-2xl animate-slide-right">
            <!-- Header -->
            <div class="text-center mb-8">
                <h3 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang</h3>
                <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form wire:submit="login" class="space-y-6">
                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        Username atau Email
                    </label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-indigo-600 text-xl z-10">
                            👤
                        </span>
                        <input 
                            wire:model="form.email" 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="w-full pl-14 pr-4 py-4 border-2 border-gray-200 rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none"
                            placeholder="Masukkan username atau email"
                            required 
                            autofocus 
                            autocomplete="username"
                        >
                    </div>
                    @error('form.email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-5 top-1/2 -translate-y-1/2 text-indigo-600 text-xl z-10">
                            🔒
                        </span>
                        <input 
                            wire:model="form.password"
                            type="password" 
                            id="password" 
                            name="password" 
                            class="w-full pl-14 pr-14 py-4 border-2 border-gray-200 rounded-2xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none"
                            placeholder="Masukkan password"
                            required 
                            autocomplete="current-password"
                        >
                        <span 
                            class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 cursor-pointer hover:text-indigo-600 transition-colors text-lg z-10"
                            onclick="togglePassword()"
                        >
                            👁️
                        </span>
                    </div>
                    @error('form.password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="w-full py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all disabled:opacity-60 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>Masuk</span>
                    <span wire:loading class="flex items-center justify-center gap-2">
                        Memproses...
                        <span class="inline-block w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin-custom"></span>
                    </span>
                </button>

                <!-- Divider -->
                <div class="relative text-center my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <span class="relative bg-white px-3 text-sm text-gray-500">atau</span>
                </div>

                <!-- Help Text -->
                <div class="text-center text-sm text-gray-600">
                    Butuh bantuan? 
                    <a href="#" class="font-semibold text-indigo-600 hover:text-purple-600 transition-colors">
                        Hubungi Admin
                    </a>
                </div>
            </form>
        </div>
    <script>
        // Create animated water drops
        function createWaterDrops() {
            const container = document.getElementById('waterDrops');
            for (let i = 0; i < 20; i++) {
                const drop = document.createElement('div');
                drop.className = 'drop absolute bg-white/10 rounded-full';
                const size = Math.random() * 50 + 20;
                drop.style.width = size + 'px';
                drop.style.height = size + 'px';
                drop.style.left = Math.random() * 100 + '%';
                drop.style.animationDuration = (Math.random() * 3 + 2) + 's';
                drop.style.animationDelay = Math.random() * 2 + 's';
                container.appendChild(drop);
            }
        }

        createWaterDrops();

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = event.target;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
    </script>

</div>
