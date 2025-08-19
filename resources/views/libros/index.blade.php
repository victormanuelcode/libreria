@extends('layouts.app')

@section('content')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 20px 0;
    }

    .header-section {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
    }

    .header-title {
        color: white;
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gradientShift 3s ease infinite;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .nav-link {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        color: white;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.3);
        margin-bottom: 20px;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        color: white;
        text-decoration: none;
    }

    .books-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .book-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        position: relative;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .book-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 30px 60px rgba(0,0,0,0.2);
    }

    .book-image-container {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(45deg, #f093fb 0%, #f5576c 100%);
    }

    .book-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .book-card:hover .book-image {
        transform: scale(1.1);
    }

    .book-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.3) 100%);
    }

    .book-content {
        padding: 25px;
    }

    .book-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .book-author {
        color: #666;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    .book-description {
        color: #555;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .like-section {
        margin-bottom: 20px;
    }

    .like-btn {
        background: linear-gradient(45deg, #1dd1a1, #55efc4);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(29, 209, 161, 0.3);
        font-size: 0.9rem;
    }

    .like-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(29, 209, 161, 0.4);
    }

    .dislike-btn {
        background: linear-gradient(45deg, #ff6b6b, #ee5a52);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        font-size: 0.9rem;
    }

    .dislike-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
    }

    .comments-section {
        background: rgba(248, 249, 250, 0.8);
        border-radius: 15px;
        padding: 20px;
        margin-top: 20px;
    }

    .comments-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .comment-item {
        background: white;
        padding: 12px 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-left: 4px solid #667eea;
    }

    .comment-author {
        font-weight: 600;
        color: #667eea;
        margin-bottom: 5px;
    }

    .comment-content {
        color: #555;
        line-height: 1.4;
        font-size: 0.9rem;
    }

    .comment-form {
        margin-top: 15px;
    }

    .comment-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e1e8ed;
        border-radius: 10px;
        font-family: inherit;
        font-size: 0.9rem;
        resize: vertical;
        min-height: 60px;
        transition: all 0.3s ease;
        background: white;
    }

    .comment-textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .comment-btn {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        margin-top: 10px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .comment-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .floating-particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: -1;
    }

    .particle {
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 1; }
        50% { transform: translateY(-20px) rotate(180deg); opacity: 0.8; }
    }

    .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { left: 20%; animation-delay: 1s; }
    .particle:nth-child(3) { left: 30%; animation-delay: 2s; }
    .particle:nth-child(4) { left: 40%; animation-delay: 3s; }
    .particle:nth-child(5) { left: 50%; animation-delay: 4s; }
    .particle:nth-child(6) { left: 60%; animation-delay: 5s; }
    .particle:nth-child(7) { left: 70%; animation-delay: 6s; }
    .particle:nth-child(8) { left: 80%; animation-delay: 7s; }
    .particle:nth-child(9) { left: 90%; animation-delay: 8s; }

    @media (max-width: 768px) {
        .header-title {
            font-size: 2rem;
        }
        
        .books-container {
            grid-template-columns: 1fr;
            gap: 20px;
            padding: 0 15px;
        }
        
        .book-card {
            margin-bottom: 10px;
        }
        
        .book-content {
            padding: 20px;
        }
    }
</style>

<!-- Partículas flotantes -->
<div class="floating-particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="header-section">
    <h1 class="header-title">📚 BookSocial</h1>
    <a href="{{route('libros.megusta')}}" class="nav-link">
        ❤️ Mis Libros Favoritos
    </a>
</div>

<div class="books-container">
    @foreach($libros as $libro)
        <article class="book-card">
            <div class="book-image-container">
                <img src="{{ asset('storage/' . $libro->portada) }}" 
                     alt="Portada de {{ $libro->titulo }}" 
                     class="book-image">
                <div class="book-overlay"></div>
            </div>

            <div class="book-content">
                <h2 class="book-title">{{ $libro->titulo }}</h2>
                <p class="book-author">✍️ {{ $libro->autor }}</p>
                <p class="book-description">{{ $libro->descripcion }}</p>

                @auth
                    <div class="like-section">
                        @php
                            $yaDioLike = $libro->likes->contains('id', auth()->id());
                        @endphp

                        @if($yaDioLike)
                            <form action="{{ route('libros.dislike', $libro) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dislike-btn">
                                    💔 Quitar Like ({{ $libro->likes_count }})
                                </button>
                            </form>
                        @else
                            <form action="{{ route('libros.like', $libro) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="like-btn">
                                    💖 Me Gusta ({{ $libro->likes_count }})
                                </button>
                            </form>
                        @endif
                    </div>
                @endauth

                <div class="comments-section">
                    <h3 class="comments-title">
                        💬 Comentarios
                    </h3>
                    
                    @forelse($libro->comentarios as $comentario)
                        <div class="comment-item">
                            <div class="comment-author">{{ $comentario->user->name }}</div>
                            <div class="comment-content">{{ $comentario->contenido }}</div>
                        </div>
                    @empty
                        <p style="color: #888; font-style: italic; text-align: center;">
                            Sé el primero en comentar este libro ✨
                        </p>
                    @endforelse

                    @auth
                        <form method="POST" action="{{ route('comentarios.store', $libro) }}" class="comment-form">
                            @csrf
                            <textarea name="contenido" 
                                      placeholder="¿Qué te pareció este libro? Comparte tu opinión..." 
                                      required 
                                      class="comment-textarea"></textarea>
                            <button type="submit" class="comment-btn">
                                🚀 Publicar Comentario
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </article>
    @endforeach
</div>
@endsection