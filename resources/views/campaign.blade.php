@extends('layout')

@section('body-class', 'campaign')

@section('header')
    <a href="{{ route('junta.index') }}">{{ $copy['board'] }}</a>
@endsection

@section('content')
    <main>
        <nav class="wrap languages" aria-label="{{ $copy['languages'] }}">
            @foreach ($languages as $code => $name)
                <a href="{{ route('campaign.show', ['lang' => $code]) }}" lang="{{ $code }}"
                   @if ($language === $code) aria-current="page" @endif>{{ $name }}</a>
            @endforeach
        </nav>
        <div class="wrap campaign-grid">
            <section aria-labelledby="campaign-title">
                <div class="appeal">
                    <div class="emblem"><img src="{{ asset('campaign/afiche-junta.webp') }}" width="739" height="1600"
                                             alt="Junta de Vecinos · Licán Ray Comuna"></div>
                    <p>{{ $copy['appeal'] }}</p>
                </div>
                <h1 id="campaign-title">{{ $copy['title'] }} <strong>{{ $copy['ending'] }}</strong></h1>
                <p class="description">{{ $copy['description'] }}</p>
                @if ($supported)
                    <div class="confirmation" role="status">
                        <h2>{{ $copy['thanks'] }}</h2>
                        <p>{{ $copy['saved'] }}</p>
                    </div>
                @else
                    <form class="opinion" action="{{ route('campaign.store', ['lang' => $language]) }}" method="post">
                        @csrf
                        <label for="opinion">{{ $copy['question'] }}</label>
                        <textarea id="opinion" name="opinion" maxlength="800" rows="3" required
                                  aria-describedby="opinion-hint @error('opinion') opinion-error @enderror"
                                  @error('opinion') aria-invalid="true" @enderror>{{ is_string(old('opinion')) ? old('opinion') : '' }}</textarea>
                        @error('opinion')
                            <p class="error" id="opinion-error" role="alert">{{ $message }}</p>
                        @enderror
                        @if (session('reload_form'))
                            <p class="error" role="alert">{{ $copy['reload'] }}</p>
                        @endif
                        <p id="opinion-hint">{{ $copy['hint'] }}</p>
                        <button class="primary" type="submit">Aguas naturales</button>
                    </form>
                @endif
            </section>
            <aside class="globe" aria-label="{{ $copy['count'] }}">
                <img src="{{ asset('campaign/planeta.webp') }}" width="720" height="720" alt="">
                <div class="counter"><strong>{{ $total }}</strong><span>{{ $copy['count'] }}</span></div>
            </aside>
        </div>
        <picture class="lake">
            <source media="(max-width: 680px)" srcset="{{ asset('campaign/lago-movil.webp') }}">
            <img src="{{ asset('campaign/lago-calafquen.webp') }}" width="1800" height="433" alt="">
        </picture>
    </main>
@endsection
