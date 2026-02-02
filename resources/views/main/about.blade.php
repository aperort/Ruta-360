@extends('app.bootstrap.template')

@section('styles')
<style>
    /* Modern & Minimalist About Page Styles */
    :root {
        --primary-color: #0d6efd; /* Bootstrap default, can be customized */
        --text-dark: #1a1a1a;
        --text-muted: #6c757d;
        --bg-light: #f8f9fa;
        --card-radius: 16px;
    }

    .about-section {
        margin-bottom: 8rem;
        position: relative;
    }
    
    /* Typography */
    .about-header h1 {
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
    }
    
    .about-header p {
        font-size: 1.25rem;
        font-weight: 300;
        line-height: 1.8;
        color: var(--text-muted);
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .section-title {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
    }

    .section-subtitle {
        font-size: 1.1rem;
        color: var(--text-muted);
        font-weight: 300;
        margin-bottom: 4rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Cards & Images */
    .image-card {
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: 0 10px 40px -10px rgba(0,0,0,0.1);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        height: 100%;
        position: relative;
    }

    .image-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px -10px rgba(0,0,0,0.15);
    }

    .image-card img {
        transition: transform 0.8s cubic-bezier(0.2, 1, 0.2, 1);
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-card:hover img {
        transform: scale(1.05);
    }

    /* Mission Section */
    .mission-content {
        padding-left: 3rem;
        border-left: 3px solid var(--primary-color);
    }

    /* Features / Why Choose Us */
    .feature-box {
        padding: 3rem 2rem;
        background: #fff;
        border-radius: var(--card-radius);
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
    }

    .feature-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
        border-color: transparent;
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        background: var(--bg-light);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 2rem;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .feature-box:hover .feature-icon {
        background: var(--primary-color);
        color: #fff;
    }

    .feature-title {
        font-weight: 700;
        margin-bottom: 1rem;
        font-size: 1.25rem;
    }

    /* Stats Section */
    .stats-section-wrapper {
        background-color: var(--text-dark);
        color: #fff;
        padding: 6rem 0;
        border-radius: var(--card-radius);
        margin-bottom: 8rem;
        background-image: linear-gradient(rgba(26, 26, 26, 0.9), rgba(26, 26, 26, 0.9)), url('{{ url("assets/img/newyork.jpg") }}');
        background-size: cover;
        background-attachment: fixed;
        background-position: center;
    }

    .stat-number {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(45deg, #fff, #aab7c4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .stat-label {
        font-size: 1.1rem;
        opacity: 0.8;
        font-weight: 300;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* CTA Section */
    .cta-card {
        background: var(--bg-light);
        border-radius: var(--card-radius);
        padding: 5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .cta-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-color), #00d2ff);
    }
</style>
@endsection

@section('content')

<div class="container py-5">
    
    <!-- 1. Header Section -->
    <div class="row text-center about-section about-header">
        <div class="col-lg-9 mx-auto">
            <h1 class="display-4">Descubre el Mundo con Ruta 360</h1>
            <p>Pasión por lo desconocido. Excelencia en cada detalle. Creamos experiencias que van mucho más allá de un simple viaje.</p>
        </div>
    </div>

    <!-- 2. Mission Section -->
    <div class="row g-5 align-items-center about-section">
        <div class="col-lg-6 order-lg-2">
            <div class="image-card" style="min-height: 450px;">
                <img src="{{ url('assets/img/newyork.jpg') }}" alt="Experiencia de viaje">
            </div>
        </div>
        <div class="col-lg-6 order-lg-1">
            <div class="mission-content">
                <span class="text-primary fw-bold text-uppercase mb-2 d-block small">Nuestra Filosofía</span>
                <h3 class="display-6 fw-bold mb-4 text-dark">Viajar es evolucionar</h3>
                <p class="text-muted lead fs-5 mb-4" style="line-height: 1.9;">
                    En Ruta 360, no solo vendemos billetes de avión; diseñamos capítulos de vida. Creemos que cada destino tiene una historia esperando ser contada por ti.
                </p>
                <p class="text-muted" style="line-height: 1.8;">
                    Desde nuestros inicios, nos hemos obsesionado con la calidad y la autenticidad. Evitamos las rutas turísticas masificadas siempre que es posible, buscando esa conexión real con la cultura local que transforma unas vacaciones en un recuerdo imborrable.
                </p>
                <div class="mt-4">
                    <a href="{{ route('main') }}" class="btn btn-primary px-4 py-2 rounded-pill">Ver nuestros destinos</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Why Choose Us (Values) -->
    <div class="row about-section text-center">
        <div class="col-12">
            <h3 class="h2 section-title">¿Por qué Ruta 360?</h3>
            <p class="section-subtitle">Diferencias que marcan la excelencia en tu viaje.</p>
        </div>
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="feature-box">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-medal"></i>
                </div>
                <h4 class="feature-title">Experiencia Premium</h4>
                <p class="text-muted">Seleccionamos los mejores alojamientos y guías para garantizar confort y calidad en cada paso.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="feature-box">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-route"></i>
                </div>
                <h4 class="feature-title">Itinerarios a Medida</h4>
                <p class="text-muted">No creemos en paquetes "talla única". Adaptamos la aventura a tus ritmos y preferencias.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-box">
                <div class="feature-icon mx-auto">
                    <i class="fas fa-headset"></i>
                </div>
                <h4 class="feature-title">Soporte 24/7</h4>
                <p class="text-muted">Viaja con tranquilidad sabiendo que nuestro equipo está disponible para ti en cualquier momento.</p>
            </div>
        </div>
    </div>

    <!-- 4. Stats Section -->
    <div class="stats-section-wrapper text-center">
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <span class="stat-number">+5k</span>
                <span class="stat-label">Viajeros Felices</span>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <span class="stat-number">45</span>
                <span class="stat-label">Destinos Exóticos</span>
            </div>
            <div class="col-md-4">
                <span class="stat-number">10</span>
                <span class="stat-label">Años de Aventura</span>
            </div>
        </div>
    </div>

    <!-- 5. Gallery Section -->
    <div class="row g-4 about-section">
         <div class="col-12 text-center">
             <h3 class="h2 section-title">Inspiración Visual</h3>
             <p class="section-subtitle">Un vistazo a los paisajes que te esperan.</p>
         </div>
         <div class="col-md-4">
             <div class="image-card">
                <img src="{{ url('assets/img/destino1.jpg') }}" alt="Destino 1">
             </div>
         </div>
         <div class="col-md-4">
             <div class="image-card">
                <img src="{{ url('assets/img/destino2.jpg') }}" alt="Destino 2">
             </div>
         </div>
         <div class="col-md-4">
             <div class="image-card">
                <img src="{{ url('assets/img/destino3.jpg') }}" alt="Destino 3">
             </div>
         </div>
    </div>

    <!-- 6. Call to Action -->
    <div class="row">
        <div class="col-12">
            <div class="cta-card">
                <h2 class="display-6 fw-bold mb-3">¿Listo para tu próxima aventura?</h2>
                <p class="text-muted mb-4 lead">No dejes que te lo cuenten. Vívelo tú mismo con Ruta 360.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('main') }}" class="btn btn-primary btn-lg rounded-pill px-5">Explorar Destinos</a>
                    <a href="#" class="btn btn-outline-dark btn-lg rounded-pill px-5">Contáctanos</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection