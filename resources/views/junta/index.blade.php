@extends('layout')

@section('title', 'Panel de la junta · Aguas naturales')

@section('header')
    <form action="{{ route('junta.logout') }}" method="post">
        @csrf
        <button class="secondary" type="submit">Cerrar sesión</button>
    </form>
@endsection

@section('content')
    <main class="wrap board">
        <h1>Resumen de la campaña</h1>
        <div class="card metric"><strong>{{ $total }}</strong><span>Apoyos registrados</span></div>
        <section class="card" aria-labelledby="opinions-title">
            <h2 id="opinions-title">Últimas opiniones</h2>
            @forelse ($opinions as $opinion)
                <article class="entry">
                    <p>{{ $opinion->body }}</p>
                    <small>{{ $opinion->created_at->timezone('America/Santiago')->format('d/m/Y H:i') }} · {{ config('campaign.languages.' . $opinion->language, $opinion->language) }}</small>
                </article>
            @empty
                <p>Todavía no hay opiniones.</p>
            @endforelse
            @if ($opinions->previousPageUrl() || $opinions->nextPageUrl())
                <nav class="pages" aria-label="Páginas de opiniones">
                    @if ($opinions->previousPageUrl())
                        <a href="{{ $opinions->previousPageUrl() }}">Anterior</a>
                    @endif
                    @if ($opinions->nextPageUrl())
                        <a href="{{ $opinions->nextPageUrl() }}">Siguiente</a>
                    @endif
                </nav>
            @endif
        </section>
    </main>
@endsection
