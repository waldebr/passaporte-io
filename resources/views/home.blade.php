@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Eventos</h1>

    <form method="GET" action="{{ route('home') }}" class="mb-6">
        <select name="category" class="select select-bordered" onchange="this.form.submit()">
            <option value="">Todas as categorias</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (string)$categoryId === (string)$category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($events as $event)
            <div class="card bg-base-100 shadow">
                <figure>
                    <img src="{{ asset('storage/' . $event->banner_path) }}" alt="{{ $event->title }}" class="w-full h-48 object-cover">
                </figure>
                <div class="card-body">
                    <h2 class="card-title">{{ $event->title }}</h2>
                    <p>{{ $event->category->name }}</p>
                    <p>Organizador: {{ $event->organizer->name }}</p>
                    <p>{{ $event->date_time->format('d/m/Y H:i') }}</p>
                    <div class="card-actions justify-end">
                        <a href="{{ route('events.show', $event) }}" class="btn btn-primary">Ver detalhes</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Nenhum evento encontrado.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
