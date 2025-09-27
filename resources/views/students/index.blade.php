@extends('layout')
@section('title','Estudiantes')
@section('h1','Estudiantes')
@section('content')

<a href="{{ route('students.create') }}">+ Nuevo Estudiante</a>

<div style="margin-bottom: 1em;">
  <a href="{{ route('students.exportPdf') }}" target="_blank">Exportar PDF</a>
  |
  <a href="{{ route('students.exportExcel') }}">Exportar Excel</a>
</div>
<form method="get">
  <select name="type">
    <option value="">-- Tipo --</option>
    <option value="estudiante" @selected($type==='estudiante')>Estudiante</option>
    <option value="docente" @selected($type==='docente')>Docente</option>
  </select>

  <select name="faculty_id">
    <option value="">-- Facultad --</option>
    @foreach($faculties as $f)
      <option value="{{ $f->id }}" @selected($facultyId==$f->id)>{{ $f->name }}</option>
    @endforeach
  </select>

  <input type="text" name="q" placeholder="Buscar..." value="{{ $q }}">
  <button>Filtrar</button>
</form>

<table>
  <thead>
    <tr>
      <th>ID</th><th>Carnet</th><th>Nombre</th><th>DPI</th><th>Tipo</th><th>Facultad</th><th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    @forelse($students as $s)
    <tr>
      <td>{{ $s->id }}</td>
      <td>{{ $s->carnet }}</td>
      <td>{{ $s->first_name }} {{ $s->last_name }}</td>
      <td>{{ $s->dpi }}</td>
      <td>{{ $s->type }}</td>
      <td>{{ $s->faculty->name }}</td>
      <td>
        <a href="{{ route('students.show',$s) }}">Ver</a> |
        <a href="{{ route('students.edit',$s) }}">Editar</a> |
        <form action="{{ route('students.destroy',$s) }}" method="post" style="display:inline" onsubmit="return confirm('¿Eliminar?')">
          @csrf @method('DELETE')
          <button>Eliminar</button>
        </form>
      </td>
    </tr>
    @empty
    <tr><td colspan="7">Sin resultados</td></tr>
    @endforelse
  </tbody>
</table>

{{ $students->links() }}

@endsection
