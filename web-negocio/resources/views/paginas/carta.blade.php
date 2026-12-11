@extends('layouts.app')

@section('titulo', 'Carta')

@section('contenido')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <h1>Nuestra carta</h1>
            <p>Precios con IVA incluido. Consulta en barra la variedad de café de filtro de esta semana.</p>
        </div>
    </section>

    <section class="seccion contenedor">
        <div class="carta">
            @foreach ($carta as $categoria => $productos)
                <div class="carta__bloque">
                    <h2>{{ $categoria }}</h2>
                    <ul class="carta__lista">
                        @foreach ($productos as $producto)
                            <li>
                                <div>
                                    <strong>{{ $producto['nombre'] }}</strong>
                                    <span>{{ $producto['descripcion'] }}</span>
                                </div>
                                <span class="precio">{{ number_format($producto['precio'], 2, ',', '.') }} €</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <figure class="carta__imagen">
                <img src="{{ asset('img/bolleria.jpg') }}" alt="Croissants recién horneados" loading="lazy">
                <figcaption>Croissants de mantequilla de nuestro obrador.</figcaption>
            </figure>
        </div>

        <div class="aviso">
            <h3>Información sobre alérgenos</h3>
            <p>Algunos de nuestros productos pueden contener:</p>
            <ul class="etiquetas">
                @foreach ($alergenos as $alergeno)
                    <li>{{ $alergeno }}</li>
                @endforeach
            </ul>
            <p>Más información en la web de la <a href="https://www.aesan.gob.es/AECOSAN/web/seguridad_alimentaria/subdetalle/alergias_intolerancias.htm" target="_blank" rel="noopener">AESAN (Agencia Española de Seguridad Alimentaria)</a>.</p>
        </div>
    </section>
@endsection
