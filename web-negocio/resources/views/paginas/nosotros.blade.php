@extends('layouts.app')

@section('titulo', 'Nosotros')

@section('contenido')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <h1>Quiénes somos</h1>
            <p>Una cafetería de barrio con alma de tostador.</p>
        </div>
    </section>

    <section class="seccion contenedor dos-columnas">
        <div>
            <h2>Nuestra historia</h2>
            <p>Café del Estrecho nació en 2019, cuando dos amigos algecireños volvieron de trabajar como baristas en Londres con una idea clara: traer a su ciudad el café que tanto les había enamorado fuera.</p>
            <p>Empezamos con una barra y cuatro mesas en el centro. Hoy tenemos obrador propio, una tostadora de 5 kg y un equipo de ocho personas que cada mañana prepara más de trescientas tazas.</p>
            <p>Nos encanta ser parte del día a día del barrio: estudiantes, trabajadores del puerto y viajeros que cruzan a Tánger pasan por nuestra barra antes de seguir su camino.</p>
        </div>
        <img src="{{ asset('img/barista.jpg') }}" alt="Barista preparando café de filtro" class="imagen-redonda" loading="lazy">
    </section>

    <section class="seccion seccion--clara">
        <div class="contenedor dos-columnas dos-columnas--invertida">
            <img src="{{ asset('img/interior.jpg') }}" alt="Interior de la cafetería" class="imagen-redonda" loading="lazy">
            <div>
                <h2>Nuestros valores</h2>
                <ol class="lista-numerada">
                    @foreach ($valores as $valor)
                        <li>{{ $valor }}</li>
                    @endforeach
                </ol>
                <p>Somos miembros de la red de comercio local promovida por el <a href="https://www.algeciras.es/" target="_blank" rel="noopener">Ayuntamiento de Algeciras</a>.</p>
            </div>
        </div>
    </section>
@endsection
