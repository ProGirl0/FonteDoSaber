<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Login') }}</title>
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideIn {
            0% { transform: translateX(100px); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }
        
        .animate-slide-in {
            animation: slideIn 0.8s ease-out;
        }
        
        /* Estilo para inputs com valor */
        .float-label-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .float-label-group input {
            padding-top: 1rem;
        }
        
        .float-label-group label {
            position: absolute;
            left: 2.5rem;
            top: 0.75rem;
            color: rgb(45 212 191);
            font-size: 0.875rem;
            opacity: 1;
            transform: none;
            transition: all 0.15s ease-out;
            pointer-events: none;
        }
        
        .float-label-group input:focus + label,
        .float-label-group input:not(:placeholder-shown) + label {
            top: 0;
            left: 2.5rem;
            font-size: 0.75rem;
            opacity: 1;
            color: rgb(20 184 166);
        }
    </style>
</head>
<body class="font-sans bg-teal-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-2xl overflow-hidden animate-slide-in">
        <!-- Header -->
        <div class="text-center py-6">
            <div class="flex justify-center mb-2">
                <img src="/img/logo.png" alt="Logo" class="h-16">
            </div>
            <h1 class="text-2xl text-teal-600 font-bold">Bem-vindo de volta</h1>
            <p class="text-teal-400">Faça login para continuar</p>
        </div>
        
        <!-- Session Status -->
        @if(session('status'))
        <div class="bg-green-100 border-l-4 border-teal-500 text-teal-700 p-4 mx-6 rounded">
            {{ session('status') }}
        </div>
        @endif
        
        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="px-6 pb-6 space-y-4">
            @csrf
            
            <!-- Email -->
            <div class="float-label-group">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 text-teal-400 mt-3">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <input 
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="w-full pl-10 pr-3 py-3 border-b-2 border-gray-200 focus:border-teal-500 outline-none bg-transparent"
                    placeholder=" ">
                <label for="email">Email</label>
                @error('email')
                    <div class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="bi bi-exclamation-circle-fill mr-1"></i> {{ $message }}
                    </div>
                @enderror
            </div>
            
            <!-- Password -->
            <div class="float-label-group">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 text-teal-400 mt-3">
                    <i class="bi bi-lock-fill"></i>
                </div>
                <input 
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full pl-10 pr-10 py-3 border-b-2 border-gray-200 focus:border-teal-500 outline-none bg-transparent"
                    placeholder=" ">
                <label for="password">Senha</label>
                <button type="button" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-teal-500 mt-3" onclick="togglePassword()">
                    <i class="bi bi-eye-fill" id="toggleEye"></i>
                </button>
                @error('password')
                    <div class="text-red-500 text-sm mt-1 flex items-center">
                        <i class="bi bi-exclamation-circle-fill mr-1"></i> {{ $message }}
                    </div>
                @enderror
            </div>
            
            <!-- Forgot Password -->
            <div class="flex justify-end pt-2">
                <a href="{{ route('password.request') }}" class="text-sm text-teal-400 hover:text-teal-500 hover:underline">
                    Esqueceu sua senha?
                </a>
            </div>
            
            <!-- Submit -->
            <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-teal-400 to-teal-500 hover:from-teal-600 hover:to-teal-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-300 mt-6">
                <i class="bi bi-box-arrow-in-right mr-2"></i>
                Entrar
            </button>
        </form>
        
        <!-- Footer -->
        <div class="bg-teal-50 px-6 py-4 text-center text-sm text-gray-500">
            Não tem uma conta? <a href="{{ route('register') }}" class="text-teal-400 hover:text-teal-500 hover:underline">Cadastre-se</a>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const eye = document.getElementById('toggleEye');
            
            if (password.type === 'password') {
                password.type = 'text';
                eye.classList.remove('bi-eye-fill');
                eye.classList.add('bi-eye-slash-fill');
            } else {
                password.type = 'password';
                eye.classList.remove('bi-eye-slash-fill');
                eye.classList.add('bi-eye-fill');
            }
        }

        // Inicializar labels para campos preenchidos
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('input').forEach(input => {
                if (input.value) {
                    input.nextElementSibling.style.top = '0';
                    input.nextElementSibling.style.fontSize = '0.75rem';
                }
            });
        });
    </script>
</body>
</html>