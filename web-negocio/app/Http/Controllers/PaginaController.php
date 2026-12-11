<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PaginaController extends Controller
{
    /**
     * Página de inicio: presentación del negocio y destacados.
     */
    public function inicio(): View
    {
        $destacados = [
            ['imagen' => 'latte.jpg', 'titulo' => 'Café de especialidad', 'texto' => 'Tostamos cada semana granos de Etiopía, Colombia y Brasil para que el café llegue a tu taza en su mejor momento.'],
            ['imagen' => 'bolleria.jpg', 'titulo' => 'Obrador propio', 'texto' => 'Croissants de mantequilla, molletes y tortas de aceite horneados cada mañana a partir de las seis.'],
            ['imagen' => 'local.jpg', 'titulo' => 'Un sitio para quedarse', 'texto' => 'Wifi gratuito, enchufes en todas las mesas y una terraza con vistas al puerto para trabajar o charlar sin prisas.'],
        ];

        return view('paginas.inicio', compact('destacados'));
    }

    /**
     * Carta: productos agrupados por categoría.
     */
    public function carta(): View
    {
        $carta = [
            'Cafés' => [
                ['nombre' => 'Espresso', 'descripcion' => 'Corto e intenso, de nuestro blend de la casa.', 'precio' => 1.30],
                ['nombre' => 'Café con leche', 'descripcion' => 'El clásico de siempre, con leche entera o vegetal.', 'precio' => 1.60],
                ['nombre' => 'Flat white', 'descripcion' => 'Doble espresso con leche texturizada fina.', 'precio' => 2.40],
                ['nombre' => 'Café de filtro V60', 'descripcion' => 'Origen único del mes, preparado al momento.', 'precio' => 2.80],
                ['nombre' => 'Cold brew', 'descripcion' => 'Infusión en frío durante 18 horas. Ideal en verano.', 'precio' => 3.00],
            ],
            'Desayunos' => [
                ['nombre' => 'Mollete con aceite y tomate', 'descripcion' => 'Pan de Antequera, AOVE de Jaén y tomate rallado.', 'precio' => 2.50],
                ['nombre' => 'Tostada de aguacate', 'descripcion' => 'Pan de masa madre, aguacate, huevo poché y semillas.', 'precio' => 5.20],
                ['nombre' => 'Desayuno Estrecho', 'descripcion' => 'Café, zumo de naranja natural y media tostada a elegir.', 'precio' => 4.50],
            ],
            'Bollería y dulces' => [
                ['nombre' => 'Croissant de mantequilla', 'descripcion' => 'Hojaldrado a mano en nuestro obrador.', 'precio' => 1.80],
                ['nombre' => 'Tarta de queso', 'descripcion' => 'Cremosa, al estilo vasco. Porción.', 'precio' => 3.90],
                ['nombre' => 'Torta de aceite', 'descripcion' => 'Receta tradicional andaluza con anís y ajonjolí.', 'precio' => 1.50],
            ],
        ];

        $alergenos = ['Gluten', 'Lácteos', 'Huevo', 'Frutos secos', 'Sésamo'];

        return view('paginas.carta', compact('carta', 'alergenos'));
    }

    /**
     * Nosotros: historia y valores del negocio.
     */
    public function nosotros(): View
    {
        $valores = [
            'Café de comercio directo con pequeños productores.',
            'Producto local: pan, aceite y fruta de la comarca del Campo de Gibraltar.',
            'Envases compostables y descuento si traes tu propia taza.',
            'Formación continua del equipo de baristas.',
        ];

        return view('paginas.nosotros', compact('valores'));
    }

    /**
     * Contacto: horario, dirección y enlaces.
     */
    public function contacto(): View
    {
        $horario = [
            'Lunes a viernes' => '7:00 – 20:00',
            'Sábados' => '8:00 – 21:00',
            'Domingos y festivos' => '9:00 – 14:00',
        ];

        return view('paginas.contacto', compact('horario'));
    }
}
