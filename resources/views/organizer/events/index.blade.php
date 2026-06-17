@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Meus Eventos</h1>
        <a href="{{ route('organizer.events.create') }}" class="btn btn-primary">Novo Evento</a>
    </div>

    <div class="overflow-x-auto">
        <table class="table bg-base-100 shadow">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Data</th>
                    <th>Capacidade</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->category->name }}</td>
                        <td>{{ $event->date_time->format('d/m/Y H:i') }}</td>
                        <td>{{ $event->capacity }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('organizer.events.edit', $event) }}" class="btn btn-sm btn-warning">Editar</a>

                            <form action="{{ route('organizer.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este evento?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-error text-white">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Nenhum evento cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
