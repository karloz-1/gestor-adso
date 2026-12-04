@extends('layouts.app')

@section('title', 'Aprendices')

@section('content')
<h1>Listado de Aprendices</h1>

<form method="GET" action="{{ route('aprendices.index') }}">
    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Nombre o documento">
    <button type="submit">Buscar</button>
    @if(!empty($q))
    <a href="{{ route('aprendices.index') }}">Limpiar</a>
    @endif
</form>

@can('create', App\Models\Aprendiz::class)
<p><a href="{{ route('aprendices.create') }}">+ Nuevo aprendiz</a></p>
@endcan

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Documento</th>
            <th>Correo</th>
            <th>Ficha</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($aprendices as $aprendiz)
        <tr>
            <td>{{ $aprendiz->id }}</td>
            <td>{{ $aprendiz->nombre }}</td>
            <td>{{ $aprendiz->documento }}</td>
            <td>{{ $aprendiz->correo }}</td>
            <td>{{ $aprendiz->ficha_id ?? 'Sin ficha' }}</td>
            <td>
                @can('update', $aprendiz)
                <a href="{{ route('aprendices.edit', $aprendiz) }}">Editar</a>
                @endcan

                @can('delete', $aprendiz)
                <form action="{{ route('aprendices.destroy', $aprendiz) }}"
                    method="POST" style="display:inline"
                    onsubmit="return confirm('¿Eliminar este aprendiz?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
                @endcan
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">No hay aprendices registrados.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $aprendices->links() }}
@endsection