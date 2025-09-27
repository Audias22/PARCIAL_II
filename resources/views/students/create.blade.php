@extends('layout')
@section('title','Nuevo Estudiante')
@section('h1','Registrar Estudiante')
@section('content')

<form method="post" action="{{ route('students.store') }}" enctype="multipart/form-data">
  @csrf

  <label>Tipo
    <select name="type" required>
      <option value="estudiante">Estudiante</option>
      <option value="docente">Docente</option>
    </select>
  </label>

  <label>Carnet <input name="carnet" required></label>
  <label>Nombre <input name="first_name" required></label>
  <label>Apellidos <input name="last_name" required></label>
  <label>DPI <input name="dpi" required></label>
  <label>NIT <input name="nit"></label>

  <label>Adjuntar DPI (PDF/JPG/PNG máx 2MB)
    <input type="file" name="dpi_file" required>
  </label>

  <label>Email <input name="email" type="email"></label>
  <label>Email alterno <input name="email_alt" type="email"></label>
  <label>Teléfono <input name="phone"></label>
  <label>Teléfono alterno <input name="phone_alt"></label>

  <label>Facultad
    <select name="faculty_id" required>
      @foreach($faculties as $f)
        <option value="{{ $f->id }}">{{ $f->name }}</option>
      @endforeach
    </select>
  </label>

  <button>Guardar</button>
  <a href="{{ route('students.index') }}">Cancelar</a>
</form>

@if ($errors->any())
  <div style="color:red">
    <ul>
      @foreach($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
  </div>
@endif

@endsection
