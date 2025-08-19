{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <h2>Crear Cuenta</h2>
            <p>Únete a nosotros y comienza tu aventura</p>
        </div>

        {{-- Mostrar errores de validación --}}
        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="register-form">
            @csrf
            
            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input 
                    type="text" 
                    id="name"
                    name="name" 
                    value="{{ old('name') }}" 
                    class="form-input @error('name') error @enderror"
                    required 
                    autocomplete="name"
                    placeholder="Tu nombre completo"
                >
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    value="{{ old('email') }}" 
                    class="form-input @error('email') error @enderror"
                    required 
                    autocomplete="email"
                    placeholder="tu@ejemplo.com"
                >
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        class="form-input @error('password') error @enderror"
                        required 
                        autocomplete="new-password"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar Contraseña</label>
                    <input 
                        type="password" 
                        id="password_confirmation"
                        name="password_confirmation" 
                        class="form-input"
                        required 
                        autocomplete="new-password"
                        placeholder="••••••••"
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="terms" required>
                    <span class="checkmark"></span>
                    Acepto los <a href="#" class="terms-link">términos y condiciones</a>
                </label>
            </div>

            <button type="submit" class="btn-register">
                Crear Cuenta →
            </button>

            <div class="form-links">
                <p class="login-link">
                    ¿Ya tienes una cuenta? 
                    <a href="{{ route('login') }}">Inicia sesión aquí</a>
                </p>
            </div>
        </form>
    </div>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 25%, #ff8e53 50%, #ff6b9d 75%, #c44569 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.register-container {
    width: 100%;
    max-width: 500px;
}

.register-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
    padding: 45px;
    transform: translateY(0);
    transition: all 0.4s ease;
}

.register-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 35px 70px rgba(0, 0, 0, 0.2);
}

.register-header {
    text-align: center;
    margin-bottom: 35px;
}

.register-header h2 {
    color: #333;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #ff6b6b, #c44569);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.register-header p {
    color: #666;
    font-size: 15px;
    font-weight: 400;
}

.alert {
    margin-bottom: 25px;
    padding: 18px;
    border-radius: 12px;
    border-left: 5px solid;
}

.alert-error {
    background: linear-gradient(135deg, #fef2f2 0%, #fdf2f2 100%);
    border-left-color: #ef4444;
    color: #dc2626;
}

.alert ul {
    list-style: none;
    margin: 0;
}

.alert li {
    font-size: 14px;
    margin-bottom: 6px;
    position: relative;
    padding-left: 20px;
}

.alert li:before {
    content: "⚠";
    position: absolute;
    left: 0;
    color: #ef4444;
}

.alert li:last-child {
    margin-bottom: 0;
}

.form-group {
    margin-bottom: 22px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 10px;
    color: #333;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-input {
    width: 100%;
    padding: 15px 18px;
    border: 2px solid #e5e7eb;
    border-radius: 14px;
    font-size: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
}

.form-input:focus {
    outline: none;
    border-color: #ff6b6b;
    box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.15);
    background: white;
    transform: translateY(-2px);
}

.form-input.error {
    border-color: #ef4444;
    background: rgba(254, 242, 242, 0.8);
}

.form-input::placeholder {
    color: #9ca3af;
    font-weight: 400;
}

.error-message {
    display: block;
    color: #ef4444;
    font-size: 12px;
    margin-top: 6px;
    font-weight: 500;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    cursor: pointer;
    font-size: 14px;
    color: #666;
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"] {
    margin-right: 10px;
    margin-top: 2px;
    width: 18px;
    height: 18px;
    accent-color: #ff6b6b;
}

.terms-link {
    color: #ff6b6b;
    text-decoration: none;
    font-weight: 600;
}

.terms-link:hover {
    color: #c44569;
    text-decoration: underline;
}

.btn-register {
    width: 100%;
    padding: 16px 24px;
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 25%, #ff8e53 75%, #c44569 100%);
    color: white;
    border: none;
    border-radius: 14px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    margin-top: 15px;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(255, 107, 107, 0.4);
    background: linear-gradient(135deg, #ee5a52 0%, #ff6b6b 25%, #c44569 75%, #ff8e53 100%);
}

.form-links {
    text-align: center;
    margin-top: 30px;
}

.login-link {
    color: #666;
    font-size: 14px;
    font-weight: 500;
}

.login-link a {
    color: #ff6b6b;
    text-decoration: none;
    font-weight: 700;
    transition: color 0.3s ease;
}

.login-link a:hover {
    color: #c44569;
}

/* Responsive Design */
@media (max-width: 600px) {
    .register-card {
        padding: 35px 25px;
        margin: 15px;
    }
    
    .register-header h2 {
        font-size: 28px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }
    
    .form-input {
        padding: 12px 16px;
        font-size: 15px;
    }
    
    .btn-register {
        padding: 14px 20px;
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .register-card {
        padding: 30px 20px;
        border-radius: 20px;
    }
    
    .form-input {
        padding: 10px 14px;
        font-size: 14px;
    }
}

/* Animaciones */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.register-card {
    animation: slideInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-group {
    animation: slideInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    animation-fill-mode: both;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
.form-group:nth-child(5) { animation-delay: 0.5s; }

/* Efectos de partículas en el fondo */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        radial-gradient(circle at 20% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 40%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
    pointer-events: none;
    z-index: -1;
}
</style>
@endsection