@extends('layouts.app')

@section('content')
<div class="users-container">
    <!-- Header -->
    <div class="users-header">
        <div class="header-content">
            <div class="header-main">
                <div class="header-left">
                    <h1 class="users-title">👥 Gestión de Usuarios</h1>
                    <p class="users-subtitle">Administra los roles y permisos de los usuarios</p>
                </div>
                <div class="header-stats">
                    <div class="stat-card">
                        <div class="stat-number">{{ count($usuarios) }}</div>
                        <div class="stat-label">Total Usuarios</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">{{ $usuarios->where('rol', 'admin')->count() }}</div>
                        <div class="stat-label">Administradores</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y búsqueda -->
    <div class="filters-container">
        <div class="search-box">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchUsers" placeholder="Buscar usuarios por nombre o email..." class="search-input">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <span class="filter-icon">👤</span>
                Todos
            </button>
            <button class="filter-btn" data-filter="admin">
                <span class="filter-icon">👑</span>
                Administradores
            </button>
            <button class="filter-btn" data-filter="usuario">
                <span class="filter-icon">👥</span>
                Usuarios
            </button>
        </div>
    </div>

    <!-- Lista de usuarios -->
    <div class="users-grid" id="usersGrid">
        @foreach($usuarios as $usuario)
            <div class="user-card" data-role="{{ $usuario->rol }}" data-search="{{ strtolower($usuario->name . ' ' . $usuario->email) }}">
                <div class="user-avatar">
                    <div class="avatar-circle {{ $usuario->rol == 'admin' ? 'admin-avatar' : 'user-avatar' }}">
                        {{ strtoupper(substr($usuario->name, 0, 2)) }}
                    </div>
                    <div class="role-badge {{ $usuario->rol == 'admin' ? 'admin-badge' : 'user-badge' }}">
                        {{ $usuario->rol == 'admin' ? '👑' : '👤' }}
                    </div>
                </div>

                <div class="user-info">
                    <h3 class="user-name">{{ $usuario->name }}</h3>
                    <p class="user-email">{{ $usuario->email }}</p>
                    <div class="user-role-display">
                        <span class="role-chip {{ $usuario->rol == 'admin' ? 'admin-chip' : 'user-chip' }}">
                            {{ $usuario->rol == 'admin' ? 'Administrador' : 'Usuario' }}
                        </span>
                    </div>
                </div>

                <div class="user-actions">
                    <form method="POST" action="{{ route('admin.usuarios.updateRol', $usuario) }}" class="role-form">
                        @csrf
                        @method('PUT')
                        <div class="select-container">
                            <select name="rol" class="role-select" data-user-id="{{ $usuario->id }}">
                                <option value="usuario" {{ $usuario->rol == 'usuario' ? 'selected' : '' }}>👤 Usuario</option>
                                <option value="admin" {{ $usuario->rol == 'admin' ? 'selected' : '' }}>👑 Administrador</option>
                            </select>
                        </div>
                        <button type="submit" class="update-btn">
                            <span class="btn-icon">💾</span>
                            <span class="btn-text">Actualizar</span>
                        </button>
                    </form>
                </div>

                <div class="user-status">
                    <div class="status-indicator online"></div>
                    <span class="status-text">Activo</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Empty state -->
    <div class="empty-state" id="emptyState" style="display: none;">
        <div class="empty-icon">🔍</div>
        <h3>No se encontraron usuarios</h3>
        <p>Intenta ajustar tus filtros de búsqueda</p>
    </div>

    <!-- Loading overlay -->
    <div class="loading-overlay" id="loadingOverlay" style="display: none;">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Actualizando rol...</p>
        </div>
    </div>
</div>

<style>
    .users-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* HEADER */
    .users-header {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #d946ef 100%);
        border-radius: 20px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: 0 10px 40px rgba(99, 102, 241, 0.2);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .users-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .header-content {
        position: relative;
        z-index: 2;
    }

    .header-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 24px;
    }

    .users-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 0 0 8px 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .users-subtitle {
        font-size: 1.1rem;
        margin: 0;
        opacity: 0.9;
    }

    .header-stats {
        display: flex;
        gap: 16px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 16px 20px;
        text-align: center;
        min-width: 100px;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-label {
        font-size: 0.85rem;
        opacity: 0.9;
    }

    /* FILTROS */
    .filters-container {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
        display: flex;
        gap: 20px;
        align-items: center;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        position: relative;
        min-width: 300px;
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.1rem;
        color: #6c757d;
    }

    .search-input {
        width: 100%;
        padding: 12px 16px 12px 50px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .search-input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .filter-buttons {
        display: flex;
        gap: 8px;
    }

    .filter-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        background: white;
        color: #6c757d;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .filter-btn:hover {
        border-color: #6366f1;
        color: #6366f1;
        transform: translateY(-1px);
    }

    .filter-btn.active {
        background: #6366f1;
        border-color: #6366f1;
        color: white;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .filter-icon {
        font-size: 1rem;
    }

    /* GRID DE USUARIOS */
    .users-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .user-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .user-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .user-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #6366f1, #8b5cf6, #d946ef);
    }

    /* AVATAR */
    .user-avatar {
        position: relative;
        display: flex;
        justify-content: center;
        margin-bottom: 16px;
    }

    .avatar-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        color: white;
        position: relative;
    }

    .admin-avatar {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }

    .user-avatar {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .role-badge {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    /* INFO USUARIO */
    .user-info {
        text-align: center;
        margin-bottom: 20px;
    }

    .user-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: #333;
        margin: 0 0 4px 0;
    }

    .user-email {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0 0 12px 0;
    }

    .user-role-display {
        margin-bottom: 8px;
    }

    .role-chip {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .admin-chip {
        background: #fef3c7;
        color: #d97706;
    }

    .user-chip {
        background: #e0e7ff;
        color: #6366f1;
    }

    /* ACCIONES */
    .user-actions {
        border-top: 1px solid #f1f3f4;
        padding-top: 20px;
    }

    .role-form {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .select-container {
        flex: 1;
    }

    .role-select {
        width: 100%;
        padding: 10px 14px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 0.9rem;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .role-select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .update-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .update-btn:hover {
        background: #218838;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    .update-btn:active {
        transform: translateY(0);
    }

    .btn-icon {
        font-size: 0.9rem;
    }

    /* STATUS */
    .user-status {
        display: flex;
        align-items: center;
        gap: 8px;
        position: absolute;
        top: 16px;
        right: 16px;
        font-size: 0.8rem;
        color: #6c757d;
    }

    .status-indicator {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .status-indicator.online {
        background: #28a745;
        box-shadow: 0 0 0 2px rgba(40, 167, 69, 0.3);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        70% { box-shadow: 0 0 0 6px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 16px;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: #333;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #6c757d;
    }

    /* LOADING */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .loading-spinner {
        background: white;
        padding: 32px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #6366f1;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 16px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .users-container {
            padding: 15px;
        }

        .users-header {
            padding: 24px;
        }

        .header-main {
            flex-direction: column;
            gap: 16px;
        }

        .header-stats {
            align-self: stretch;
            justify-content: center;
        }

        .users-title {
            font-size: 2rem;
        }

        .filters-container {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            min-width: auto;
        }

        .filter-buttons {
            justify-content: center;
        }

        .users-grid {
            grid-template-columns: 1fr;
        }

        .role-form {
            flex-direction: column;
        }

        .update-btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .users-container {
            padding: 10px;
        }

        .user-card {
            padding: 20px;
        }

        .filter-buttons {
            flex-wrap: wrap;
        }
    }

    /* ANIMACIONES */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .user-card {
        animation: fadeInUp 0.5s ease forwards;
    }

    .user-card:nth-child(1) { animation-delay: 0.1s; }
    .user-card:nth-child(2) { animation-delay: 0.2s; }
    .user-card:nth-child(3) { animation-delay: 0.3s; }
    .user-card:nth-child(4) { animation-delay: 0.4s; }
    .user-card:nth-child(5) { animation-delay: 0.5s; }
    .user-card:nth-child(6) { animation-delay: 0.6s; }

    /* BUTTON LOADING STATE */
    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-loading .btn-icon {
        animation: spin 1s linear infinite;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchUsers');
    const filterButtons = document.querySelectorAll('.filter-btn');
    const userCards = document.querySelectorAll('.user-card');
    const emptyState = document.getElementById('emptyState');
    const usersGrid = document.getElementById('usersGrid');
    const loadingOverlay = document.getElementById('loadingOverlay');

    let currentFilter = 'all';

    // Función para filtrar usuarios
    function filterUsers() {
        const searchTerm = searchInput.value.toLowerCase();
        let visibleCount = 0;

        userCards.forEach(card => {
            const searchData = card.dataset.search;
            const role = card.dataset.role;
            
            const matchesSearch = searchData.includes(searchTerm);
            const matchesFilter = currentFilter === 'all' || role === currentFilter;
            
            if (matchesSearch && matchesFilter) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Mostrar/ocultar empty state
        if (visibleCount === 0) {
            emptyState.style.display = 'block';
            usersGrid.style.display = 'none';
        } else {
            emptyState.style.display = 'none';
            usersGrid.style.display = 'grid';
        }
    }

    // Event listeners para búsqueda
    searchInput.addEventListener('input', filterUsers);

    // Event listeners para filtros
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remover clase active de todos los botones
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Agregar clase active al botón clickeado
            this.classList.add('active');
            
            // Actualizar filtro actual
            currentFilter = this.dataset.filter;
            
            // Filtrar usuarios
            filterUsers();
        });
    });

    // Manejar cambios en el select de rol
    const roleSelects = document.querySelectorAll('.role-select');
    roleSelects.forEach(select => {
        select.addEventListener('change', function() {
            const userId = this.dataset.userId;
            const newRole = this.value;
            const userCard = this.closest('.user-card');
            const form = this.closest('.role-form');
            const updateBtn = form.querySelector('.update-btn');

            // Cambiar estilo del botón para indicar que hay cambios
            updateBtn.style.background = '#ffc107';
            updateBtn.innerHTML = '<span class="btn-icon">⚠️</span><span class="btn-text">Cambios pendientes</span>';
        });
    });

    // Manejar envío de formularios
    const roleForms = document.querySelectorAll('.role-form');
    roleForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const updateBtn = this.querySelector('.update-btn');
            const select = this.querySelector('.role-select');
            
            // Mostrar loading
            updateBtn.classList.add('btn-loading');
            updateBtn.innerHTML = '<span class="btn-icon">⏳</span><span class="btn-text">Actualizando...</span>';
            updateBtn.disabled = true;
            
            // Mostrar overlay de loading
            loadingOverlay.style.display = 'flex';
            
            // El formulario se enviará normalmente
            // En una aplicación real, podrías hacer esto con AJAX para mejor UX
        });
    });

    // Función para actualizar las estadísticas del header
    function updateStats() {
        const totalUsers = userCards.length;
        const adminUsers = document.querySelectorAll('[data-role="admin"]').length;
        
        // Actualizar los números en el header si existen
        const statNumbers = document.querySelectorAll('.stat-number');
        if (statNumbers.length >= 2) {
            statNumbers[0].textContent = totalUsers;
            statNumbers[1].textContent = adminUsers;
        }
    }

    // Llamar a updateStats al cargar la página
    updateStats();

    // Efecto de hover mejorado para las tarjetas
    userCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-6px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // Animación staggered para las tarjetas al cargar
    userCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection