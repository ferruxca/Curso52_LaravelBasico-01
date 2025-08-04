@extends('layouts.app')

@section('title', 'Página de Inicio')

@section('content')
    <h1>Bienvenido a mi aplicación</h1>
    <div class="p-4 bg-green-200">
        Esto es un ejemplo de layout en Laravel.
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/custom.js') }}"></script>
@endpush