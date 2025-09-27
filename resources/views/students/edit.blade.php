@extends('layout')
@section('title','Editar Estudiante')
@section('h1','Editar Estudiante')
@section('content')
<form method="post" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label>Carnet: <input name="carnet" value="{{ $student->carnet }}"></label><br>
    <label>Nombre: <input name="first_name" value="{{ $student->first_name }}"></label><br>
    <label>Apellido: <input name="last_name" value="{{ $student->last_name }}"></label><br>
    <label>DPI: <input name="dpi" value="{{ $student->dpi }}"></label><br>
    <label>Tipo:
        <select name="type">
            <option value="estudiante" @selected($student->type=='estudiante')>Estudiante</option>
            <option value="docente" @selected($student->type=='docente')>Docente</option>
        </select>
    </label><br>
    <label>Facultad:
        <select name="faculty_id">
            @foreach($faculties as $f)
                <option value="{{ $f->id }}" @selected($student->faculty_id==$f->id)>{{ $f->name }}</option>
            @endforeach
        </select>
    </label><br>
    <label>DPI archivo: <input type="file" name="dpi_file"></label><br>
    <button>Guardar</button>
</form>
<a href="{{ route('students.index') }}">Volver</a>
@endsection
