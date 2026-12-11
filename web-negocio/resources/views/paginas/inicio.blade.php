@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero" style="background-image: url('{{ asset('img/hero.jpg') }}')">
        <div class="hero__capa">
            <div class="contenedor">
                <h1>Café de especialidad frente al Estrecho</h1>
                <p>Tostado artesanal, bollería recién hecha y el mejor rincón de Algeciras para empezar el día.</p>
                <a href="{{ route('carta') }}" class="boton">Ver la carta</a>
            </div>
        </div>
    </section>

    <section class="seccion contenedor">
        <h2>¿Por qué venir?</h2>
        <div class="tarjetas">
            @foreach ($destacados as $item)
                <article class="tarjeta">
                    <img src="{{ asset('img/' . $item['imagen']) }}" alt="{{ $item['titulo'] }}" loading="lazy">
                    <div class="tarjeta__texto">
                        <h3>{{ $item['titulo'] }}</h3>
                        <p>{{ $item['texto'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="seccion seccion--clara">
        <div class="contenedor dos-columnas">
            <img src="{{ asset('img/granos.jpg') }}" alt="Granos de café tostado" class="imagen-redonda" loading="lazy">
            <div>
                <h2>Del grano a la taza</h2>
                <p>Trabajamos con cafés de comercio directo y los tostamos en pequeños lotes. Así controlamos el punto de tueste y garantizamos un sabor equilibrado, sin amargor.</p>
                <ul class="lista-check">
                    <li>Tueste semanal en lotes de 5 kg.</li>
                    <li>Molienda al momento para cada taza.</li>
                    <li>Leche de granja de la Sierra de Cádiz y opciones vegetales.</li>
                </ul>
                <p>¿Quieres saber más sobre el café de especialidad? Consulta la web de la <a href="https://sca.coffee/" target="_blank" rel="noopener">Specialty Coffee Association</a>.</p>
            </div>
        </div>
    </section>
@endsection
