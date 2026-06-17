@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Minhas Inscrições</h1>

    <div class="overflow-x-auto">
        <table class="table bg-base-100 shadow">
            <thead>
                <tr>
                    <th>Evento</th>
                    <th>Data</th>
                    <th>Ingresso</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->date_time->format('d/m/Y H:i') }}</td>
                        <td>{{ $event->pivot->ticket_code }}</td>
                        <td>
                            <form action="{{ route('subscriptions.destroy', $event) }}" method="POST" onsubmit="return confirm('Deseja cancelar esta inscrição?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-error text-white">Cancelar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Você ainda não possui inscrições.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
@endsection
