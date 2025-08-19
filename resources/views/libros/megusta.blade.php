@extends('layouts.app')

@section('title', 'Mis Libros Favoritos - BookSocial')

@section('content')
<div class="favorites-container">
    <!-- Header minimalista -->
    <div class="page-header">
        <h1 class="page-title">❤️ Mis Favoritos</h1>
        <p class="page-subtitle">{{ $libros->where('likes_count', '>', 0)->count() }} libros guardados</p>
    </div>

    <!-- Grid de libros favoritos -->
    <div class="favorites-grid">
        @php
            $librosConLikes = $libros->filter(function($libro) {
                return $libro->likes_count > 0;
            });
        @endphp

        @forelse($librosConLikes as $libro)
            <article class="book-card">
                <!-- Imagen del libro -->
                <div class="book-image">
                    <img src="{{ asset('storage/' . $libro->portada) }}" 
                         alt="{{ $libro->titulo }}" 
                         loading="lazy">
                    <div class="book-overlay">
                        <div class="book-stats">
                            <span class="stat">❤️ {{ $libro->likes_count }}</span>
                            @if($libro->comentarios_count > 0)
                                <span class="stat">💬 {{ $libro->comentarios_count }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Info del libro -->
                <div class="book-content">
                    <h3 class="book-title">{{ $libro->titulo }}</h3>
                    <p class="book-author">{{ $libro->autor }}</p>
                    <p class="book-description">{{ Str::limit($libro->descripcion, 80) }}</p>
                </div>

                <!-- Acciones -->
                <div class="book-actions">
                    <a href="{{ route('libros.show', $libro) }}" class="btn-view">Ver</a>
                    <form action="{{ route('libros.dislike', $libro) }}" method="POST" class="inline-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-remove" onclick="return confirm('¿Quitar de favoritos?')">
                            Quitar
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <!-- Estado vacío simple -->
            <div class="empty-state">
                <div class="empty-icon">📚</div>
                <h3>No tienes favoritos aún</h3>
                <p>Explora libros y marca los que te gusten</p>
                <a href="{{ route('libros.index') }}" class="btn-explore">Explorar Libros</a>
            </div>
        @endforelse
    </div>
</div>

<style>
    .favorites-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    /* HEADER SIMPLE */
    .page-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 8px 0;
    }

    .page-subtitle {
        color: #666;
        font-size: 1rem;
        margin: 0;
    }

    /* GRID LIMPIO */
    .favorites-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .book-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.2s ease;
        border: 1px solid #f5f5f5;
    }

    .book-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
    }

    /* IMAGEN SIMPLE */
    .book-image {
        position: relative;
        height: 160px;
        overflow: hidden;
        background: #f8f9fa;
    }

    .book-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-overlay {
        position: absolute;
        top: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.7);
        padding: 8px 12px;
        border-radius: 0 0 0 12px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .book-card:hover .book-overlay {
        opacity: 1;
    }

    .book-stats {
        display: flex;
        gap: 12px;
    }

    .stat {
        color: white;
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* CONTENIDO LIMPIO */
    .book-content {
        padding: 16px;
    }

    .book-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin: 0 0 6px 0;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        color: #666;
        font-size: 0.9rem;
        margin: 0 0 8px 0;
        font-weight: 500;
    }

    .book-description {
        color: #777;
        font-size: 0.85rem;
        line-height: 1.4;
        margin: 0 0 16px 0;
    }

    /* ACCIONES SIMPLES */
    .book-actions {
        padding: 0 16px 16px;
        display: flex;
        gap: 8px;
    }

    .btn-view, .btn-remove {
        flex: 1;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 500;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
        text-decoration: none;
    }

    .btn-view {
        background: #007bff;
        color: white;
    }

    .btn-view:hover {
        background: #0056b3;
        color: white;
        text-decoration: none;
    }

    .btn-remove {
        background: #f8f9fa;
        color: #666;
        border: 1px solid #e9ecef;
    }

    .btn-remove:hover {
        background: #fff2f2;
        color: #dc3545;
        border-color: #dc3545;
    }

    .inline-form {
        flex: 1;
        margin: 0;
    }

    /* ESTADO VACÍO SIMPLE */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 16px;
        opacity: 0.7;
    }

    .empty-state h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin: 0 0 8px 0;
        color: #333;
    }

    .empty-state p {
        margin: 0 0 24px 0;
        color: #666;
    }

    .btn-explore {
        display: inline-block;
        background: #007bff;
        color: white;
        padding: 10px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.2s ease;
    }

    .btn-explore:hover {
        background: #0056b3;
        color: white;
        text-decoration: none;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .favorites-container {
            padding: 15px;
        }

        .favorites-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 16px;
        }

        .page-title {
            font-size: 1.6rem;
        }

        .book-content {
            padding: 14px;
        }

        .book-actions {
            padding: 0 14px 14px;
        }
    }

    @media (max-width: 480px) {
        .favorites-grid {
            grid-template-columns: 1fr;
        }
        
        .book-image {
            height: 140px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animación suave de entrada
    const cards = document.querySelectorAll('.book-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(10px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.4s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 50);
    });
});
</script>
@endsection