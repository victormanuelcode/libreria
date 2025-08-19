@extends('layouts.app')

@section('content')
<div class="create-container">
    <!-- Header -->
    <div class="create-header">
        <div class="header-content">
            <div class="header-main">
                <a href="{{ route('admin.libros.index') }}" class="back-btn">
                    <span class="back-icon">←</span>
                    Volver a la lista
                </a>
                <h1 class="create-title">📚 Crear Nuevo Libro</h1>
                <p class="create-subtitle">Agrega un nuevo libro a tu biblioteca</p>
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

    <!-- Formulario de creación -->
    <div class="form-container">
        <div class="form-intro">
            <div class="intro-icon">✨</div>
            <h3>Información del libro</h3>
            <p>Completa todos los campos para agregar el libro a tu colección</p>
        </div>

        <form method="POST" action="{{ route('admin.libros.store') }}" enctype="multipart/form-data" class="create-form">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="titulo" class="form-label">
                        <span class="label-icon">📖</span>
                        Título del libro
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="titulo"
                        name="titulo" 
                        value="{{ old('titulo') }}" 
                        class="form-input"
                        placeholder="Ingresa el título del libro"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="autor" class="form-label">
                        <span class="label-icon">✍️</span>
                        Autor
                        <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="autor"
                        name="autor" 
                        value="{{ old('autor') }}" 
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
                    placeholder="Escribe una descripción del libro... (opcional)"
                    rows="5"
                >{{ old('descripcion') }}</textarea>
                <small class="field-hint">Una breve descripción ayudará a los lectores a conocer más sobre el libro</small>
            </div>

            <div class="form-group">
                <label for="portada" class="form-label">
                    <span class="label-icon">🖼️</span>
                    Portada del libro
                    <span class="required">*</span>
                </label>
                <div class="file-input-container">
                    <input 
                        type="file" 
                        id="portada"
                        name="portada" 
                        class="file-input"
                        accept="image/*"
                        required
                    >
                    <label for="portada" class="file-label">
                        <div class="file-upload-area">
                            <span class="file-icon">📁</span>
                            <span class="file-text">Seleccionar portada</span>
                            <span class="file-subtext">Arrastra y suelta o haz clic para seleccionar</span>
                        </div>
                    </label>
                    <small class="file-hint">Formatos: JPG, PNG, GIF (máx. 2MB)</small>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.libros.index') }}" class="btn-cancel">
                    <span class="btn-icon">✖️</span>
                    Cancelar
                </a>
                <button type="submit" class="btn-create">
                    <span class="btn-icon">💾</span>
                    Crear Libro
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .create-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #f8f9fa;
        min-height: 100vh;
    }

    /* HEADER */
    .create-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .create-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(5deg); }
    }

    .header-content {
        position: relative;
        z-index: 2;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 16px;
        padding: 8px 16px;
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .back-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        text-decoration: none;
        transform: translateX(-2px);
    }

    .back-icon {
        font-size: 1.2rem;
    }

    .create-title {
        font-size: 2.2rem;
        font-weight: 800;
        margin: 0 0 8px 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .create-subtitle {
        font-size: 1.1rem;
        margin: 0;
        opacity: 0.9;
    }

    /* ERRORES */
    .error-container {
        background: #fff5f5;
        border: 1px solid #fed7d7;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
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
        padding: 6px 0;
        border-bottom: 1px solid #fed7d7;
        position: relative;
        padding-left: 20px;
    }

    .error-item:before {
        content: '•';
        position: absolute;
        left: 0;
        color: #c53030;
        font-weight: bold;
    }

    .error-item:last-child {
        border-bottom: none;
    }

    /* FORMULARIO */
    .form-container {
        background: white;
        border-radius: 16px;
        padding: 0;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }

    .form-intro {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 32px;
        text-align: center;
        border-bottom: 1px solid #e9ecef;
    }

    .intro-icon {
        font-size: 3rem;
        margin-bottom: 16px;
        animation: bounce 2s infinite;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }

    .form-intro h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin: 0 0 8px 0;
    }

    .form-intro p {
        color: #666;
        font-size: 1rem;
        margin: 0;
    }

    .create-form {
        padding: 32px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .form-group {
        margin-bottom: 28px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
        font-size: 0.95rem;
    }

    .label-icon {
        font-size: 1.1rem;
    }

    .required {
        color: #dc3545;
        font-size: 0.9rem;
        margin-left: 4px;
    }

    .form-input {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #fff;
        box-sizing: border-box;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .form-textarea {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        resize: vertical;
        min-height: 120px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .field-hint {
        display: block;
        color: #6c757d;
        font-size: 0.85rem;
        margin-top: 6px;
        font-style: italic;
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
        z-index: 2;
    }

    .file-label {
        display: block;
        cursor: pointer;
    }

    .file-upload-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px;
        border: 3px dashed #dee2e6;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        min-height: 120px;
    }

    .file-upload-area:hover {
        border-color: #667eea;
        background: #f0f4ff;
        transform: translateY(-2px);
    }

    .file-icon {
        font-size: 2.5rem;
        color: #667eea;
        margin-bottom: 12px;
    }

    .file-text {
        color: #333;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 4px;
    }

    .file-subtext {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .file-hint {
        display: block;
        color: #6c757d;
        font-size: 0.8rem;
        margin-top: 8px;
        text-align: center;
    }

    /* FILE SELECTED STATE */
    .file-selected .file-upload-area {
        border-color: #28a745;
        background: #f0fff4;
    }

    .file-selected .file-icon {
        color: #28a745;
    }

    /* ACCIONES */
    .form-actions {
        display: flex;
        gap: 16px;
        justify-content: flex-end;
        margin-top: 40px;
        padding-top: 32px;
        border-top: 2px solid #f8f9fa;
    }

    .btn-cancel, .btn-create {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .btn-cancel {
        background: #6c757d;
        color: white;
    }

    .btn-cancel:hover {
        background: #545b62;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
    }

    .btn-create {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        position: relative;
    }

    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
    }

    .btn-create:active {
        transform: translateY(0);
    }

    .btn-icon {
        font-size: 1rem;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .create-container {
            padding: 15px;
        }

        .create-header {
            padding: 24px;
        }

        .form-container {
            border-radius: 12px;
        }

        .create-form, .form-intro {
            padding: 24px;
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel, .btn-create {
            width: 100%;
            justify-content: center;
        }

        .create-title {
            font-size: 1.8rem;
        }

        .file-upload-area {
            padding: 30px;
        }
    }

    @media (max-width: 480px) {
        .create-container {
            padding: 10px;
        }

        .create-header {
            padding: 20px;
        }

        .form-intro, .create-form {
            padding: 20px;
        }

        .create-title {
            font-size: 1.6rem;
        }
    }

    /* ANIMACIONES */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-container {
        animation: fadeInUp 0.6s ease;
    }

    .create-header {
        animation: fadeInUp 0.4s ease;
    }

    .error-container {
        animation: fadeInUp 0.5s ease;
    }

    /* LOADING STATE */
    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .btn-loading .btn-icon {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mejorar la experiencia del input de archivo
    const fileInput = document.getElementById('portada');
    const fileLabel = document.querySelector('.file-label');
    const fileText = document.querySelector('.file-text');
    const fileSubtext = document.querySelector('.file-subtext');
    const fileContainer = document.querySelector('.file-input-container');
    const originalText = fileText.textContent;
    const originalSubtext = fileSubtext.textContent;

    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            const file = e.target.files[0];
            const fileName = file.name;
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            
            fileText.textContent = `📄 ${fileName}`;
            fileSubtext.textContent = `Tamaño: ${fileSize} MB`;
            fileContainer.classList.add('file-selected');
        } else {
            fileText.textContent = originalText;
            fileSubtext.textContent = originalSubtext;
            fileContainer.classList.remove('file-selected');
        }
    });

    // Drag and drop functionality
    const fileUploadArea = document.querySelector('.file-upload-area');
    
    ['dragenter', 'dragover'].forEach(eventName => {
        fileUploadArea.addEventListener(eventName, function(e) {
            e.preventDefault();
            this.style.borderColor = '#667eea';
            this.style.background = '#f0f4ff';
            this.style.transform = 'scale(1.02)';
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        fileUploadArea.addEventListener(eventName, function(e) {
            e.preventDefault();
            this.style.borderColor = '#dee2e6';
            this.style.background = '#f8f9fa';
            this.style.transform = 'scale(1)';
        });
    });

    fileUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });

    // Validación en tiempo real
    const inputs = document.querySelectorAll('.form-input, .form-textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.hasAttribute('required') && !this.value.trim()) {
                this.style.borderColor = '#dc3545';
                this.style.boxShadow = '0 0 0 4px rgba(220, 53, 69, 0.1)';
            } else {
                this.style.borderColor = '#e9ecef';
                this.style.boxShadow = 'none';
            }
        });

        input.addEventListener('input', function() {
            if (this.style.borderColor === 'rgb(220, 53, 69)') {
                this.style.borderColor = '#e9ecef';
                this.style.boxShadow = 'none';
            }
        });
    });

    // Animación para el botón de crear
    const createBtn = document.querySelector('.btn-create');
    createBtn.addEventListener('click', function(e) {
        // Validar que todos los campos requeridos estén llenos
        const requiredFields = document.querySelectorAll('[required]');
        let allValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                allValid = false;
                field.style.borderColor = '#dc3545';
                field.style.boxShadow = '0 0 0 4px rgba(220, 53, 69, 0.1)';
            }
        });

        if (allValid) {
            this.classList.add('btn-loading');
            this.innerHTML = '<span class="btn-icon">⏳</span> Creando libro...';
            this.disabled = true;
        }
    });

    // Smooth scroll para errores
    if (document.querySelector('.error-container')) {
        setTimeout(() => {
            document.querySelector('.error-container').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }, 100);
    }
});
</script>
@endsection