@extends('layouts.app')

@section('content')
    <div class="card bg-base-100 shadow">
        <figure>
            <img src="{{ asset('storage/' . $event->banner_path) }}" alt="{{ $event->title }}" class="w-full max-h-[400px] object-cover">
        </figure>

        <div class="card-body">
            <h1 class="card-title text-3xl">{{ $event->title }}</h1>
            <p>{{ $event->description }}</p>
            <p><strong>Categoria:</strong> {{ $event->category->name }}</p>
            <p><strong>Organizador:</strong> {{ $event->organizer->name }}</p>
            <p><strong>Data:</strong> {{ $event->date_time->format('d/m/Y H:i') }}</p>
            <p><strong>Local:</strong> {{ $event->location }}</p>
            <p><strong>Capacidade:</strong> {{ $event->capacity }}</p>
            <p><strong>Vagas restantes:</strong> {{ max(0, $event->capacity - $event->participants()->count()) }}</p>

            @auth
                @if(auth()->user()->isParticipant())
                    @if($alreadySubscribed)
                        <div class="alert alert-info">
                            <span>Você já está inscrito neste evento.</span>
                        </div>
                    @elseif($isFull)
                        <button class="btn btn-disabled">Vagas esgotadas</button>
                    @else
                        <form action="{{ route('subscriptions.store', $event) }}" method="POST">
                            @csrf
                            <button class="btn btn-primary">Inscrever-se</button>
                        </form>
                    @endif
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Faça login para se inscrever</a>
            @endauth
        </div>
    </div>
@endsection
