<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="container mt-4">
    <div class="d-flex justify-content-start align-items-center gap-5 border-bottom hp-tabs-container overflow-x-auto pb-0 bg-white">
        <a href="{{ route('equipos.index') }}" class="hp-tab-item text-decoration-none">
            <div class="hp-tab-icon"><i class="bi bi-laptop"></i></div>
            <span class="hp-tab-text">Equipos</span>
        </a>
        <a href="/mantenimientos" class="hp-tab-item active text-decoration-none">
            <div class="hp-tab-icon"><i class="bi bi-nut"></i></div>
            <span class="hp-tab-text">Mantenimientos</span>
        </a>
    </div>
</div>

<div class="container my-5">
    <div class="row g-4">
        
        <div class="col-lg-3 d-none d-lg-block">
            <div class="border-end pe-3">
                <h5 class="fw-bold text-uppercase mb-4" style="font-size: 1.1rem; letter-spacing: 0.5px;">Filtros de Soporte</h5>
                
                <div class="hp-filter-box py-3 border-bottom border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-uppercase small text-dark">Tipo Mantenimiento</span>
                        <i class="bi bi-plus-lg text-muted"></i>
                    </div>
                </div>

                <div class="hp-filter-box py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-uppercase small text-dark">Áreas del Sistema</span>
                        <i class="bi bi-plus-lg text-muted"></i>
                    </div>
                </div>

                <div class="hp-filter-box py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-uppercase small text-dark">Gravedad / Falla</span>
                        <i class="bi bi-plus-lg text-muted"></i>
                    </div>
                </div>

                <div class="hp-filter-box py-3 border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-uppercase small text-dark">Historial / Fechas</span>
                        <i class="bi bi-plus-lg text-muted"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 bg-light p-2 rounded flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small fw-medium">Mostrando Órdenes de Mantenimiento</span>
                    <a href="{{ route('mantenimientos.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-1 fw-medium" style="background-color: #004fe6; border: none; border-radius: 6px; font-size: 0.8rem; padding: 5px 12px;">
                        <i class="bi bi-plus-circle"></i> Nuevo Mantenimiento
                    </a>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-white btn-sm border dropdown-toggle bg-white style-sort-btn" type="button">
                        Ordenar Por | Recomendado
                    </button>
                </div>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                @foreach($mantenimientos as $m)
                    <div class="col">
                        <div class="card h-100 border-0 p-2 position-relative hp-maint-card">
                            
                            <div class="d-flex justify-content-between align-items-start px-2 pt-2 mb-1" style="font-size: 0.75rem;">
                                <div>
                                    <div class="d-flex align-items-center text-uppercase fw-bold text-dark-emphasis mb-1">
                                        <span class="badge-dot-green me-1"></span>
                                        Registrado
                                    </div>
                                    <div class="text-danger fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                        {{ $m->tipo_mantenimiento }}
                                    </div>
                                </div>
                                <div class="text-primary fw-semibold text-uppercase border border-primary-subtle px-1 rounded-sm" style="font-size: 0.7rem; background-color: #f0f5ff;">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $m->fecha_mantenimiento }}
                                </div>
                            </div>

                            <div class="position-relative text-center d-flex align-items-center justify-content-center p-3" style="height: 160px;">
                                <img src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?w=400&auto=format&fit=crop&q=80" 
                                     alt="PC Hardware" 
                                     class="img-fluid object-fit-contain h-100">

                                <div class="position-absolute end-0 top-50 translate-middle-y d-flex flex-column gap-1 pe-2 align-items-end">
                                    <span class="badge-spec-blue">Soporte TI</span>
                                    <span class="badge-spec-blue">{{ $m->equipo->marca }}</span>
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column pt-2 px-2">
                                
                                <div class="d-flex align-items-center mb-2" style="font-size: 0.85rem;">
                                    <div class="text-primary d-flex gap-1 me-2">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                    <span class="text-muted" style="font-size: 0.8rem;">4.9</span>
                                </div>

                                <h6 class="card-title text-dark fw-bold mb-1 text-truncate-2" style="font-size: 0.95rem; line-height: 1.3;">
                                    {{ $m->equipo->marca }} {{ $m->equipo->modelo }}
                                </h6>

                                <div class="text-muted small mb-2" style="font-size: 0.82rem;">
                                    <i class="bi bi-geo-alt-fill text-secondary me-1"></i><strong>Área:</strong> {{ $m->equipo->ubicacion->nombre_area }}
                                </div>

                                <div class="small mb-1 text-muted" style="font-size: 0.8rem;">
                                    <strong>Falla:</strong> {{ $m->descripcion_falla }}
                                </div>

                                <div class="bg-light p-2 rounded mb-3 text-muted" style="font-size: 0.8rem; border-left: 3px solid #0076ce; min-height: 42px;">
                                    <strong class="text-dark">Acciones:</strong> {{ $m->acciones_realizadas ?? 'Sin acciones registradas' }}
                                </div>

                                <div class="mt-auto pt-2 border-top">
                                    <div class="d-flex justify-content-between align-items-center gap-2">
                                        <a href="{{ route('mantenimientos.edit', $m->id_mantenimiento) }}" class="btn btn-outline-secondary btn-xs flex-grow-1">
                                            <i class="bi bi-pencil-square"></i> Editar Orden
                                        </a>
                                        
                                        <form action="{{ route('mantenimientos.destroy', $m->id_mantenimiento) }}" method="POST" class="flex-grow-1 m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-xs w-100" onclick="return confirm('¿Eliminar esta orden de mantenimiento?')">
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

    </div>
</div>

<style>
    /* Estilos globales y de tarjeta de mantenimiento */
    .hp-maint-card {
        background-color: #ffffff;
        transition: box-shadow 0.2s ease-in-out;
        border: 1px solid #f0f0f0 !important;
    }
    .hp-maint-card:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    /* Punto verde de disponible/activo */
    .badge-dot-green {
        width: 8px;
        height: 8px;
        background-color: #26a65b;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 2px #fff, 0 0 0 3px #26a65b;
    }

    /* Etiquetas de especificaciones del lado derecho de la imagen */
    .badge-spec-blue {
        background-color: rgba(0, 118, 206, 0.1);
        color: #0076ce;
        font-size: 0.68rem;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 2px;
        white-space: nowrap;
    }

    /* Caja de ordenamiento arriba a la derecha */
    .style-sort-btn {
        font-size: 0.85rem;
        color: #333;
    }

    /* Estilo de la Barra Lateral */
    .hp-filter-box {
        cursor: pointer;
        transition: background-color 0.1s ease;
    }
    .hp-filter-box:hover {
        background-color: #fafafa;
    }

    /* Limitador de líneas */
    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    /* Botones pequeños */
    .btn-xs {
        padding: 0.3rem 0.5rem;
        font-size: 0.78rem;
        border-radius: 3px;
    }

    /* Estilos de las pestañas de navegación superiores */
    .hp-tab-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 12px 10px 14px 10px;
        color: #70767a; 
        font-family: Arial, sans-serif;
        position: relative;
    }
    .hp-tab-icon {
        font-size: 2.2rem;
        line-height: 1;
        margin-bottom: 8px;
        -webkit-text-stroke: 0.5px #fff; 
    }
    .hp-tab-text {
        font-size: 0.9rem;
    }
    .hp-tab-item.active {
        color: #0076ce;
    }
    .hp-tab-item.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background-color: #0076ce;
    }
</style>