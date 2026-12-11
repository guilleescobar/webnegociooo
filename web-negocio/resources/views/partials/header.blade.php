<header class="cabecera">
    <div class="contenedor cabecera__interior">
        <a href="{{ route('inicio') }}" class="logo">
            <span class="logo__icono">☕</span> Café del Estrecho
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-boton" aria-label="Abrir menú">☰</label>

        <nav class="menu">
            <a href="{{ route('inicio') }}" @class(['activo' => request()->routeIs('inicio')])>Inicio</a>
            <a href="{{ route('carta') }}" @class(['activo' => request()->routeIs('carta')])>Carta</a>
            <a href="{{ route('nosotros') }}" @class(['activo' => request()->routeIs('nosotros')])>Nosotros</a>
            <a href="{{ route('contacto') }}" @class(['activo' => request()->routeIs('contacto')])>Contacto</a>
        </nav>
    </div>
</header>
