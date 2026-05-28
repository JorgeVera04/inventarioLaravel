<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="d-flex justify-content-center align-items-center min-vh-100 style-bg py-5">
    <div class="card hp-form-card shadow-sm p-4 p-md-5">
        
        <div class="d-flex justify-content-between align-items-baseline mb-4">
            <h2 class="fw-normal text-dark hp-title m-0">Editar equipo</h2>
            <a href="{{ route('equipos.index') }}" class="text-decoration-none hp-link small">Cancelar y volver</a>
        </div>

        <form action="{{ route('equipos.update', $equipo->id_equipo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="text" name="tipo_equipo" class="form-control" id="tipo_equipo" placeholder="Ej: Laptop" value="{{ $equipo->tipo_equipo }}" required>
                        <label for="tipo_equipo">Tipo de equipo *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="text" name="num_serie" class="form-control" id="num_serie" placeholder="Ej: ABC123" value="{{ $equipo->num_serie }}" required>
                        <label for="num_serie">Número de serie *</label>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="text" name="marca" class="form-control" id="marca" placeholder="Ej: HP" value="{{ $equipo->marca }}" required>
                        <label for="marca">Marca *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="text" name="modelo" class="form-control" id="modelo" placeholder="Ej: Pavilion" value="{{ $equipo->modelo }}" required>
                        <label for="modelo">Modelo *</label>
                    </div>
                </div>
            </div>

            <div class="form-floating hp-floating mb-3">
                <textarea name="caracteristicas" class="form-control" id="caracteristicas" placeholder="RAM, CPU, Disco duro" style="height: 100px;">{{ $equipo->caracteristicas }}</textarea>
                <label for="caracteristicas">Características técnicas (RAM, CPU, Disco) *</label>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="text" name="estado" class="form-control" id="estado" placeholder="Disponible" value="{{ $equipo->estado }}" required>
                        <label for="estado">Estado *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <select name="ubicacion_id" class="form-select" id="ubicacion_id" required>
                            <option value="" disabled></option>
                            @foreach($ubicaciones as $ubicacion)
                                <option value="{{ $ubicacion->id_ubicacion }}"
                                    {{ $equipo->ubicacion_id == $ubicacion->id_ubicacion ? 'selected' : '' }}>
                                    {{ $ubicacion->nombre_area }}
                                </option>
                            @endforeach
                        </select>
                        <label for="ubicacion_id">Seleccione ubicación *</label>
                    </div>
                </div>
            </div>

            <p class="text-muted mb-4" style="font-size: 0.78rem; line-height: 1.4;">
                Al actualizar este registro, los cambios se verán reflejados de inmediato en la lista general de inventario y en los módulos de mantenimientos asociados.
            </p>

            <button type="submit" class="btn btn-primary hp-btn-submit w-100 fw-medium">
                Actualizar Equipo
            </button>
        </form>
    </div>
</div>

<style>
    /* Fondo gris claro exterior de la página */
    .style-bg {
        background-color: #e9ecef;
    }

    /* Tarjeta principal del formulario */
    .hp-form-card {
        max-width: 620px;
        width: 100%;
        border: none;
        border-radius: 24px;
        background-color: #ffffff;
    }

    /* Título estilo tipográfico HP */
    .hp-title {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        font-size: 2.1rem;
        letter-spacing: -0.5px;
    }

    /* Links azules */
    .hp-link {
        color: #004fe6;
        font-weight: 500;
    }
    .hp-link:hover {
        color: #003399;
    }

    /* Personalización completa de inputs flotantes (Inputs de HP) */
    .hp-floating .form-control,
    .hp-floating .form-select {
        border: 1.5px solid #70767a;
        border-radius: 12px;
        font-size: 0.95rem;
        color: #212529;
        padding-top: 1.625rem;
        padding-bottom: 0.625rem;
    }

    .hp-floating .form-select {
        height: calc(3.5rem + 2px);
    }

    /* Focus/Selección activa */
    .hp-floating .form-control:focus,
    .hp-floating .form-select:focus {
        border-color: #004fe6 !important;
        box-shadow: none;
    }

    /* Comportamiento del texto de label al flotar */
    .hp-floating > label {
        padding: 1rem 0.75rem;
        color: #555555;
        transition: transform .1s ease-in-out, opacity .1s ease-in-out;
    }

    /* Mantiene la etiqueta arriba correctamente cuando el input tiene valor heredado de la BD */
    .hp-floating > .form-control:focus ~ label,
    .hp-floating > .form-control:not(:placeholder-shown) ~ label,
    .hp-floating > .form-select:focus ~ label,
    .hp-floating > .form-select:not([value=""]) ~ label {
        transform: scale(.8) translateY(-0.6rem) translateX(0.15rem);
        opacity: 0.8;
        color: #555555;
    }

    /* BOTÓN AZUL REDONDEADO HP */
    .hp-btn-submit {
        background-color: #004fe6 !important;
        border: none;
        border-radius: 14px;
        padding: 12px;
        font-size: 1rem;
        transition: background-color 0.2s ease;
    }
    .hp-btn-submit:hover {
        background-color: #0037a3 !important;
    }
</style>