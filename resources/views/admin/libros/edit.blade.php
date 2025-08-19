@extends('layouts.app')

@section('content')
<div class="edit-container">
    <!-- Header -->
    <div class="edit-header">
        <div class="header-content">
            <div class="header-main">
                <a href="{{ route('admin.libros.index') }}" class="back-btn">
                    <span class="back-icon">←</span>
                    Volver a la lista
                </a>
                <h1 class="edit-title">✏️ Editar Libro</h1>
                <p class="edit-subtitle">Actualiza la información de "{{ $libro->titulo }}"</p>
            </div>
        </div>
    </div>

    <!-- Errores de validación -->
    @if ($errors->any())
        <div class="error-container">
            <div class="error-header">
                <span class="error-icon">⚠️</span>
                <h3>Hay algunos errores que corregir</h3>
            </div>
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li class="error-item">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Formulario de edición -->
    <div class="form-container">
        <form method="POST" action="{{ route('admin.libros.update', $libro) }}" enctype="multipart/form-data" class="edit-form">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label for="titulo" class="form-label">
                        <span class="label-icon">📚</span>
                        Título del libro
                    </label>
                    <input 
                        type="text" 
                        id="titulo"
                        name="titulo" 
                        value="{{ old('titulo', $libro->titulo) }}" 
                        class="form-input"
                        placeholder="Ingresa el título del libro"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="autor" class="form-label">
                        <span class="label-icon">✍️</span>
                        Autor
                    </label>
                    <input 
                        type="text" 
                        id="autor"
                        name="autor" 
                        value="{{ old('autor', $libro->autor) }}" 
                        class="form-input"
                        placeholder="Nombre del autor"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="descripcion" class="form-label">
                    <span class="label-icon">📝</span>
                    Descripción
                </label>
                <textarea 
                    id="descripcion"
                    name="descripcion" 
                    class="form-textarea"
                    placeholder="Escribe una descripción del libro..."
                    rows="5"
                >{{ old('descripcion', $libro->descripcion) }}</textarea>
            </div>

            <div class="form-group">
                <label for="portada" class="form-label">
                    <span class="label-icon">🖼️</span>
                    Portada del libro
                </label>
                <div class="file-input-container">
                    <input 
                        type="file" 
                        id="portada"
                        name="portada" 
                        class="file-input"
                        accept="image/*"
                    >
                    <label for="portada" class="file-label">
                        <span class="file-icon">📁</span>
                        <span class="file-text">Seleccionar nueva portada</span>
                    </label>
                    <small class="file-hint">Formatos: JPG, PNG, GIF (máx. 2MB)</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.libros.index') }}" class="btn-cancel">
                    <span class="btn-icon">✖️</span>
                    Cancelar
                </a>
                <button type="submit" class="btn-update">
                    <span class="btn-icon">💾</span>
                    Actualizar Libro
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .edit-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* HEADER */
    .edit-header {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 16px;
        padding: 6px 12px;
        border-radius: 6px;
        transition: all 0.2s ease;
    }

    .back-btn:hover {
        background: #f8f9fa;
        color: #0056b3;
        text-decoration: none;
    }

    .back-icon {
        font-size: 1.2rem;
    }

    .edit-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
        margin: 0 0 8px 0;
    }

    .edit-subtitle {
        color: #666;
        font-size: 1rem;
        margin: 0;
    }

    /* ERRORES */
    .error-container {
        background: #fff5f5;
        border: 1px solid #fed7d7;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .error-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .error-icon {
        font-size: 1.2rem;
    }

    .error-header h3 {
        color: #c53030;
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
    }

    .error-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .error-item {
        color: #c53030;
        font-size: 0.9rem;
        padding: 4px 0;
        border-bottom: 1px solid #fed7d7;
    }

    .error-item:last-child {
        border-bottom: none;
    }

    /* FORMULARIO */
    .form-container {
        background: white;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        border: 1px solid #e9ecef;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .label-icon {
        font-size: 1rem;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s ease;
        background: #fff;
    }

    .form-input:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    }

    .form-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 1rem;
        font-family: inherit;
        resize: vertical;
        min-height: 120px;
        transition: all 0.2s ease;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    }

    /* FILE INPUT */
    .file-input-container {
        position: relative;
    }

    .file-input {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .file-label {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        background: #f8f9fa;
    }

    .file-label:hover {
        border-color: #007bff;
        background: #f0f8ff;
    }

    .file-icon {
        font-size: 1.2rem;
        color: #007bff;
    }

    .file-text {
        color: #333;
        font-weight: 500;
    }

    .file-hint {
        display: block;
        color: #666;
        font-size: 0.8rem;
        margin-top: 6px;
    }

    /* ACCIONES */
    .form-actions {
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #e9ecef;
    }

    .btn-cancel, .btn-update {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
        border: none;
    }

    .btn-cancel {
        background: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background: #545b62;
        color: white;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .btn-update {
        background: #28a745;
        color: white;
    }

    .btn-update:hover {
        background: #218838;
        transform: translateY(-1px);
    }

    .btn-icon {
        font-size: 0.9rem;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .edit-container {
            padding: 15px;
        }

        .form-container {
            padding: 24px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel, .btn-update {
            width: 100%;
            justify-content: center;
        }

        .edit-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .edit-container {
            padding: 10px;
        }

        .form-container {
            padding: 20px;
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

    .form-container {
        animation: fadeInUp 0.5s ease;
    }

    .edit-header {
        animation: fadeInUp 0.3s ease;
    }

    .error-container {
        animation: fadeInUp 0.4s ease;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mejorar la experiencia del input de archivo
    const fileInput = document.getElementById('portada');
    const fileLabel = document.querySelector('.file-label');
    const fileText = document.querySelector('.file-text');
    const originalText = fileText.textContent;

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            const fileName = e.target.files[0].name;
            fileText.textContent = `Archivo seleccionado: ${fileName}`;
            fileLabel.style.borderColor = '#28a745';
            fileLabel.style.background = '#f0fff4';
        } else {
            fileText.textContent = originalText;
            fileLabel.style.borderColor = '#dee2e6';
            fileLabel.style.background = '#f8f9fa';
        }
    });

    // Validación en tiempo real
    const inputs = document.querySelectorAll('.form-input, .form-textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.style.borderColor = '#dc3545';
            } else {
                this.style.borderColor = '#e9ecef';
            }
        });
    });

    // Animación para el botón de actualizar
    const updateBtn = document.querySelector('.btn-update');
    updateBtn.addEventListener('click', function() {
        this.innerHTML = '<span class="btn-icon">⏳</span> Actualizando...';
        this.disabled = true;
    });
});
</script>
@endsection