@extends('layouts.app')

@section('title', 'Página de Inicio')

@section('content')
    <h1>Acerca de</h1>

    {{-- Mostrar variable --}}
    <p>Hola, {{ $data['name'] }}</p>

    {{-- Estructura de control --}}
    @if ($data['age'] >= 18)
        <p>Tiene {{ $data['age'] }} años y es mayor de edad.</p>
    @else
        <p>Tiene {{ $data['age'] }} años y es menor de edad.</p>
    @endif

    {{-- Bucle foreach para recorrer un array --}}
    <p>Hobbies:</p>
    <ul>
        @foreach ($data['hobbies'] as $hobbie)
            <li> {{ $hobbie }} </li>
        @endforeach
    </ul>
@endsection

@push('scripts')
    <script src="{{ asset('js/custom.js') }}"></script>
@endpush
