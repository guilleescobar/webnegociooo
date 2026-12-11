@extends('layouts.app')

@section('titulo', 'Contacto')

@section('contenido')
    <section class="cabecera-pagina">
        <div class="contenedor">
            <h1>Contacto y horario</h1>
            <p>Ven a vernos o escríbenos para encargos de tartas y eventos.</p>
        </div>
    </section>

    <section class="seccion contenedor dos-columnas">
        <div>
            <h2>Horario</h2>
            <table class="horario">
                @foreach ($horario as $dias => $horas)
                    <tr>
                        <th>{{ $dias }}</th>
                        <td>{{ $horas }}</td>
                    </tr>
                @endforeach
            </table>

            <h2>Dónde estamos</h2>
            <p>Calle Regino Martínez, 11201 Algeciras (Cádiz), a cinco minutos andando de la estación marítima.</p>
            <ul class="lista-check">
                <li>Teléfono: <a href="tel:+34956000000">956 000 000</a></li>
                <li>Correo: <a href="mailto:hola@cafedelestrecho.es">hola@cafedelestrecho.es</a></li>
                <li>Cómo llegar: <a href="https://www.google.com/maps/search/Calle+Regino+Mart%C3%ADnez+Algeciras" target="_blank" rel="noopener">abrir en Google Maps</a></li>
                <li>Autobús urbano: <a href="https://www.algesa.es/" target="_blank" rel="noopener">líneas de ALGESA</a></li>
            </ul>
        </div>
        <figure>
            <img src="{{ asset('img/local.jpg') }}" alt="Mesas de la cafetería" class="imagen-redonda" loading="lazy">
            <figcaption>Encargos con 48 horas de antelación.</figcaption>
        </figure>
    </section>
@endsection
