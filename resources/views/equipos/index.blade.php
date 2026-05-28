<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container mt-4">
    <div class="d-flex justify-content-start align-items-center gap-5 border-bottom hp-tabs-container overflow-x-auto pb-0 bg-white">
        
        <a href="{{ route('equipos.index') }}" class="hp-tab-item active text-decoration-none">
            <div class="hp-tab-icon">
                <i class="bi bi-laptop"></i>
            </div>
            <span class="hp-tab-text">Equipos</span>
        </a>

        <a href="/mantenimientos" class="hp-tab-item text-decoration-none">
            <div class="hp-tab-icon">
                <i class="bi bi-nut"></i>
            </div>
            <span class="hp-tab-text">Mantenimientos</span>
        </a>

    </div>
</div>


<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="fw-bold text-dark m-0">Lista de Equipos</h2>
        <a href="{{ route('equipos.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i> Nuevo Equipo
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 bg-white p-3">
        @foreach($equipos as $equipo)
            <div class="col">
                <div class="card h-100 border-0 p-2 position-relative laptop-card">
                    
                    <div class="d-flex justify-content-between align-items-start px-2 pt-2 mb-1" style="font-size: 0.75rem;">
                        <div>
                            <div class="d-flex align-items-center text-uppercase fw-bold text-dark-emphasis mb-1">
                                <span class="badge-dot me-1 {{ strtolower($equipo->estado) == 'disponible' ? 'bg-status-success' : 'bg-status-warning' }}"></span>
                                {{ $equipo->estado }}
                            </div>
                            <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                {{ $equipo->tipo_equipo }}
                            </div>
                        </div>
                        
                        <div class="text-muted fw-semibold text-uppercase border px-1 rounded-sm bg-light" style="font-size: 0.7rem;">
                            S/N: {{ $equipo->num_serie }}
                        </div>
                    </div>

                    <div class="position-relative text-center d-flex align-items-center justify-content-center p-3" style="height: 220px;">
                        @if(strtolower($equipo->tipo_equipo) == 'desktop')
                            <img src="https://images.unsplash.com/photo-1587831990711-23ca6441447b?w=400&auto=format&fit=crop&q=80" alt="Desktop" class="img-fluid object-fit-contain h-100">
                        @else
                            <img src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=400&auto=format&fit=crop&q=80" alt="Laptop" class="img-fluid object-fit-contain h-100">
                        @endif

                        <div class="position-absolute end-0 top-50 translate-middle-y d-flex flex-column gap-1 pe-2 align-items-end">
                            @if(isset($equipo->ram))
                                <span class="badge-spec">{{ $equipo->ram }}</span>
                            @endif
                            @if(isset($equipo->procesador))
                                <span class="badge-spec">{{ $equipo->procesador }}</span>
                            @endif
                            @if(isset($equipo->disco))
                                <span class="badge-spec">{{ $equipo->disco }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column pt-2 px-2">
                        
                        <div class="d-flex align-items-center mb-2" style="font-size: 0.85rem;">
                            <div class="text-primary d-flex gap-1 me-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                            <span class="text-muted" style="font-size: 0.8rem;">Control OK</span>
                        </div>

                        <h5 class="card-title text-dark fw-bold mb-1" style="font-size: 1.1rem;">
                            {{ $equipo->marca }}
                        </h5>

                        <div class="text-primary fw-semibold mb-2" style="font-size: 0.95rem;">
                            Mod. {{ $equipo->modelo }}
                        </div>
                        
                        <p class="card-text text-muted small mb-3" style="font-size: 0.8rem;">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i><strong>Área:</strong> {{ $equipo->ubicacion->nombre_area ?? 'Sin área asignada' }}
                        </p>

                        <div class="mt-auto pt-2 border-top">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <a href="{{ route('equipos.edit', $equipo->id_equipo) }}" class="btn btn-outline-secondary btn-xs flex-grow-1">
                                    <i class="bi bi-pencil-square"></i> Editar
                                </a>
                                
                                <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" class="flex-grow-1 m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-xs w-100" onclick="return confirm('¿Seguro de eliminar este equipo?')">
                                        <i class="bi bi-trash"></i> Borrar
                                    </button>
                                </form>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .laptop-card {
        background-color: #ffffff;
        transition: box-shadow 0.2s ease-in-out;
    }
    .laptop-card:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }
    
    /* Base del indicador de estado */
    .badge-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    /* Verde si está disponible */
    .bg-status-success {
        background-color: #5cb85c;
        box-shadow: 0 0 0 2px #fff, 0 0 0 3px #5cb85c;
    }
    /* Naranja/Gris si está ocupado/mantenimiento */
    .bg-status-warning {
        background-color: #f0ad4e;
        box-shadow: 0 0 0 2px #fff, 0 0 0 3px #f0ad4e;
    }

    /* Specs flotantes */
    .badge-spec {
        background-color: rgba(162, 187, 255, 0.75);
        color: #002266;
        font-size: 0.68rem;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 2px;
        white-space: nowrap;
    }

    .btn-xs {
        padding: 0.25rem 0.4rem;
        font-size: 0.78rem;
        border-radius: 3px;
    }

        /* Contenedor principal de pestañas */
    .hp-tabs-container {
        padding-left: 10px;
        scrollbar-width: none;
    }
    .hp-tabs-container::-webkit-scrollbar {
        display: none;
    }

    /* Estilo base de los enlaces/pestañas */
    .hp-tab-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 12px 10px 14px 10px;
        /* El color gris exacto de los iconos apagados de la imagen */
        color: #70767a; 
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        position: relative;
        transition: color 0.15s ease-in-out;
    }

    /* Contenedor del Icono: crucial para lograr la finura de la imagen */
    .hp-tab-icon {
        font-size: 2.2rem; /* Tamaño grande idéntico a la foto */
        line-height: 1;
        margin-bottom: 8px;
        font-weight: 100 !important;
        /* Truco de CSS para hacer los iconos de Bootstrap más finos y lineales */
        -webkit-text-stroke: 0.5px #fff; 
    }

    /* Texto inferior de la pestaña */
    .hp-tab-text {
        font-size: 0.9rem;
        font-weight: 400;
        letter-spacing: 0.2px;
        white-space: nowrap;
    }

    /* Hover: se vuelve azul sutilmente */
    .hp-tab-item:hover {
        color: #0076ce;
    }

    /* PESTAÑA ACTIVA: Color azul HP e indicador inferior rígido */
    .hp-tab-item.active {
        color: #0076ce;
    }

    /* La línea azul exacta de la imagen */
    .hp-tab-item.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px; /* Grosor exacto de la barra azul */
        background-color: #0076ce;
    }
</style>