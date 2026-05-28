<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<div class="d-flex justify-content-center align-items-center min-vh-100 style-bg py-5">
    <div class="card hp-form-card shadow-sm p-4 p-md-5">
        
        <div class="d-flex justify-content-between align-items-baseline mb-4">
            <h2 class="fw-normal text-dark hp-title m-0">Editar orden</h2>
            <a href="/mantenimientos" class="text-decoration-none hp-link small">Cancelar y volver</a>
        </div>

        <form action="{{ route('mantenimientos.update', $mantenimiento->id_mantenimiento) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-floating hp-floating mb-3">
                <select name="id_equipo" class="form-select" id="id_equipo" required>
                    @foreach($equipos as $equipo)
                        <option value="{{ $equipo->id_equipo }}"
                            {{ $mantenimiento->id_equipo == $equipo->id_equipo ? 'selected' : '' }}>
                            {{ $equipo->marca }} — {{ $equipo->modelo }} (S/N: {{ $equipo->num_serie }})
                        </option>
                    @endforeach
                </select>
                <label for="id_equipo">Equipo en mantenimiento *</label>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="text" name="tipo_mantenimiento" class="form-control" id="tipo_mantenimiento" placeholder="Ej: Correctivo" value="{{ $mantenimiento->tipo_mantenimiento }}" required>
                        <label for="tipo_mantenimiento">Tipo de mantenimiento *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating hp-floating">
                        <input type="date" name="fecha_mantenimiento" class="form-control" id="fecha_mantenimiento" value="{{ $mantenimiento->fecha_mantenimiento }}" required>
                        <label for="fecha_mantenimiento">Fecha programada *</label>
                    </div>
                </div>
            </div>

            <div class="form-floating hp-floating mb-3">
                <textarea name="descripcion_falla" class="form-control" id="descripcion_falla" placeholder="Describa el problema inicial" style="height: 100px;" required>{{ $mantenimiento->descripcion_falla }}</textarea>
                <label for="descripcion_falla">Descripción de la falla reportada *</label>
            </div>

            <div class="form-floating hp-floating mb-4">
                <textarea name="acciones_realizadas" class="form-control" id="acciones_realizadas" placeholder="¿Qué solución se aplicó?" style="height: 110px;">{{ $mantenimiento->acciones_realizadas }}</textarea>
                <label for="acciones_realizadas">Acciones realizadas (Ej: Se analizó todo) *</label>
            </div>

            <p class="text-muted mb-4" style="font-size: 0.78rem; line-height: 1.4;">
                Asegúrese de detallar exhaustivamente las acciones implementadas en el hardware. Esta bitácora formará parte del ciclo de vida útil del equipo en el sistema global de TI.
            </p>

            <button type="submit" class="btn btn-primary hp-btn-submit w-100 fw-medium">
                Actualizar Orden de Mantenimiento
            </button>
        </form>
    </div>
</div>

<style>
    /* Fondo exterior gris neutro */
    .style-bg {
        background-color: #e9ecef;
    }

    /* Caja del formulario centralizado */
    .hp-form-card {
        max-width: 620px;
        width: 100%;
        border: none;
        border-radius: 24px;
        background-color: #ffffff;
    }

    /* Tipografía de títulos HP */
    .hp-title {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
        font-size: 2.1rem;
        letter-spacing: -0.5px;
    }

    .hp-link {
        color: #004fe6;
        font-weight: 500;
    }
    .hp-link:hover {
        color: #003399;
    }

    /* Estilización exacta de inputs redondeados */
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

    .hp-floating .form-control:focus,
    .hp-floating .form-select:focus {
        border-color: #004fe6 !important;
        box-shadow: none;
    }

    /* Manejo de transiciones para las etiquetas animadas */
    .hp-floating > label {
        padding: 1rem 0.75rem;
        color: #555555;
        transition: transform .1s ease-in-out, opacity .1s ease-in-out;
    }

    /* Mantiene fijos los textos arriba al heredar valores cargados de la base de datos */
    .hp-floating > .form-control:focus ~ label,
    .hp-floating > .form-control:not(:placeholder-shown) ~ label,
    .hp-floating > .form-select:focus ~ label,
    .hp-floating > .form-select:not([value=""]) ~ label {
        transform: scale(.8) translateY(-0.6rem) translateX(0.15rem);
        opacity: 0.8;
        color: #555555;
    }

    /* Botón de acción azul HP corporativo */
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