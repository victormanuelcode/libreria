@extends('layouts.app')

@section('content')
<div class="admin-container">
    <!-- Header del panel -->
    <div class="admin-header">
        <div class="header-content">
            <h1 class="admin-title">📚 Gestión de Libros</h1>
            <a href="{{ route('admin.libros.create') }}" class="btn-add">
                <span class="btn-icon">➕</span>
                Agregar Libro
            </a>
        </div>
        <div class="stats-summary">
            <div class="stat-card">
                <span class="stat-number">{{ $libros->count() }}</span>
                <span class="stat-label">Total Libros</span>
            </div>
            <div class="stat-card">
                <span class="stat-number">{{ $libros->sum(function($libro) { return is_numeric($libro->likes) ? (int)$libro->likes : 0; }) }}</span>
                <span class="stat-label">Total Likes</span>
            </div>
        </div>
    </div>

    <!-- Lista de libros -->
    <div class="books-list">
        @foreach($libros as $libro)
            <div class="book-item">
                <div class="book-info">
                    <div class="book-main">
                        <h3 class="book-title">{{ $libro->titulo }}</h3>
                        <p class="book-author">✍️ {{ $libro->autor }}</p>
                        <p class="book-description">{{ Str::limit($libro->descripcion, 120) }}</p>
                    </div>
                    <div class="book-meta">
                        <span class="likes-count">❤️ {{ is_numeric($libro->likes) ? $libro->likes : 0 }} likes</span>
                        <span class="book-id">#{{ $libro->id }}</span>
                    </div>
                </div>
                
                <div class="book-actions">
                    <a href="{{ route('admin.libros.edit', $libro) }}" class="btn-edit">
                        <span class="btn-icon">✏️</span>
                        Editar
                    </a>
                    
                    <form method="POST" action="{{ route('admin.libros.destroy', $libro) }}" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Estás seguro de eliminar este libro?')">
                            <span class="btn-icon">🗑️</span>
                            Eliminar
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
        
        @if($libros->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📖</div>
                <h3>No hay libros registrados</h3>
                <p>Comienza agregando tu primer libro</p>
                <a href="{{ route('admin.libros.create') }}" class="btn-primary">Agregar Primer Libro</a>
            </div>
        @endif
    </div>
</div>

<style>
    .admin-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* HEADER DEL ADMIN */
    .admin-header {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .admin-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #28a745;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-add:hover {
        background: #218838;
        transform: translateY(-1px);
        color: white;
        text-decoration: none;
    }

    .stats-summary {
        display: flex;
        gap: 16px;
    }

    .stat-card {
        background: #f8f9fa;
        padding: 12px 16px;
        border-radius: 8px;
        text-align: center;
        border: 1px solid #e9ecef;
    }

    .stat-number {
        display: block;
        font-size: 1.5rem;
        font-weight: 700;
        color: #007bff;
    }

    .stat-label {
        font-size: 0.8rem;
        color: #666;
        font-weight: 500;
    }

    /* LISTA DE LIBROS */
    .books-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .book-item {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        border: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        transition: all 0.2s ease;
    }

    .book-item:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-color: #007bff;
    }

    .book-info {
        flex: 1;
    }

    .book-main {
        margin-bottom: 12px;
    }

    .book-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 6px 0;
        line-height: 1.3;
    }

    .book-author {
        color: #666;
        font-size: 0.9rem;
        margin: 0 0 8px 0;
        font-weight: 500;
    }

    .book-description {
        color: #555;
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }

    .book-meta {
        display: flex;
        gap: 16px;
        align-items: center;
    }

    .likes-count {
        background: #fff2f2;
        color: #dc3545;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .book-id {
        color: #6c757d;
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* ACCIONES */
    .book-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 100px;
    }

    .btn-edit, .btn-delete {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        text-decoration: none;
    }

    .btn-edit {
        background: #007bff;
        color: white;
    }

    .btn-edit:hover {
        background: #0056b3;
        color: white;
        text-decoration: none;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    .delete-form {
        margin: 0;
    }

    .btn-icon {
        font-size: 0.8rem;
    }

    /* ESTADO VACÍO */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        border: 2px dashed #dee2e6;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 16px;
        opacity: 0.7;
    }

    .empty-state h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 8px 0;
    }

    .empty-state p {
        color: #666;
        margin: 0 0 24px 0;
    }

    .btn-primary {
        display: inline-block;
        background: #007bff;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: background 0.2s ease;
    }

    .btn-primary:hover {
        background: #0056b3;
        color: white;
        text-decoration: none;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .admin-container {
            padding: 15px;
        }

        .header-content {
            flex-direction: column;
            gap: 16px;
            text-align: center;
        }

        .stats-summary {
            justify-content: center;
        }

        .book-item {
            flex-direction: column;
            gap: 16px;
        }

        .book-actions {
            flex-direction: row;
            width: 100%;
        }

        .btn-edit, .btn-delete {
            flex: 1;
        }

        .admin-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .stats-summary {
            flex-direction: column;
            width: 100%;
        }

        .stat-card {
            width: 100%;
        }

        .book-actions {
            gap: 12px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación de entrada para los libros
    const bookItems = document.querySelectorAll('.book-item');
    bookItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(10px)';
        
        setTimeout(() => {
            item.style.transition = 'all 0.4s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, index * 50);
    });

    // Confirmación mejorada para eliminar
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const bookTitle = this.closest('.book-item').querySelector('.book-title').textContent;
            
            if (!confirm(`¿Estás seguro de eliminar "${bookTitle}"?\n\nEsta acción no se puede deshacer.`)) {
                e.preventDefault();
                return false;
            }

            // Cambiar texto del botón mientras se procesa
            this.innerHTML = '<span class="btn-icon">⏳</span> Eliminando...';
            this.disabled = true;
        });
    });
});
</script>
@endsection