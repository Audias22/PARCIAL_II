@extends('layout')
@section('title','Detalle Estudiante')
@section('h1','Detalle del Estudiante')
@section('content')
<table>
    <tr><th>ID</th><td>{{ $student->id }}</td></tr>
    <tr><th>Carnet</th><td>{{ $student->carnet }}</td></tr>
    <tr><th>Nombre</th><td>{{ $student->first_name }} {{ $student->last_name }}</td></tr>
    <tr><th>DPI</th><td>{{ $student->dpi }}</td></tr>
    <tr><th>Tipo</th><td>{{ $student->type }}</td></tr>
    <tr><th>Facultad</th><td>{{ $student->faculty ? $student->faculty->name : '' }}</td></tr>
</table>
<a href="{{ route('students.index') }}">Volver</a>
@endsection
