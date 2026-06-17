@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Criar Evento</h1>

    <form action="{{ route('organizer.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="label">Título</label>
            <input type="text" name="title" value="{{ old('title') }}" class="input input-bordered w-full">
            @error('title')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label">Descrição</label>
            <textarea name="description" class="textarea textarea-bordered w-full">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label">Data e Hora</label>
            <input type="datetime-local" name="date_time" value="{{ old('date_time') }}" class="input input-bordered w-full">
            @error('date_time')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label">Local</label>
            <input type="text" name="location" value="{{ old('location') }}" class="input input-bordered w-full">
            @error('location')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label">Capacidade</label>
            <input type="number" name="capacity" value="{{ old('capacity') }}" class="input input-bordered w-full">
            @error('capacity')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label">Categoria</label>
            <select name="category_id" class="select select-bordered w-full">
                <option value="">Selecione</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="label">Banner</label>
            <input type="file" name="banner" class="file-input file-input-bordered w-full">
            @error('banner')
                <p class="text-error text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button class="btn btn-primary">Salvar Evento</button>
    </form>
@endsection
