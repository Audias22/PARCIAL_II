<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Faculty;
use App\Models\Student;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facades\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;

class StudentController extends Controller
{
    // Exportar listado de estudiantes a PDF
    public function exportPdf(Request $request)
    {
    $students = Student::with('faculty')->orderByDesc('id')->get();
    // Usar la facade correctamente
    $pdf = app('dompdf.wrapper');
    $pdf->loadView('students.pdf', compact('students'));
    return $pdf->download('estudiantes.pdf');
    }

    // Exportar listado de estudiantes a Excel
    public function exportExcel(Request $request)
    {
        return Excel::download(new StudentsExport, 'estudiantes.xlsx');
    }
    // Listado con filtros por tipo, facultad y búsqueda (carnet/nombre/dpi)
    public function index(Request $request)
    {
        
        // =================================================================

        $type       = $request->get('type');        // estudiante | docente
        $facultyId  = $request->get('faculty_id');  // id de facultad
        $q          = $request->get('q');           // texto libre

        $students = Student::with('faculty')
            ->when($type, fn($qq) => $qq->where('type', $type))
            ->when($facultyId, fn($qq) => $qq->where('faculty_id', $facultyId))
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($sub) use ($q) {
                    $sub->where('carnet','like',"%$q%")
                        ->orWhere('first_name','like',"%$q%")
                        ->orWhere('last_name','like',"%$q%")
                        ->orWhere('dpi','like',"%$q%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $faculties = Faculty::orderBy('name')->get();

        return view('students.index', compact('students','faculties','type','facultyId','q'));
    }

    // Form de registro
    public function create()
    {
        $faculties = Faculty::orderBy('name')->get();
        return view('students.create', compact('faculties'));
    }

    // Guardar registro con upload de DPI
    public function store(StudentRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('dpi_file')) {
            $data['dpi_file_path'] = $request->file('dpi_file')->store('dpi', 'public');
        }

        Student::create($data);

        return redirect()->route('students.index')->with('ok', 'Estudiante registrado');
    }

    // Mostrar detalle
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Editar
    public function edit(Student $student)
    {
        $faculties = Faculty::orderBy('name')->get();
        return view('students.edit', compact('student','faculties'));
    }

    // Actualizar
    public function update(StudentRequest $request, Student $student)
    {
        $data = $request->validated();

        if ($request->hasFile('dpi_file')) {
            $data['dpi_file_path'] = $request->file('dpi_file')->store('dpi', 'public');
        }

        $student->update($data);

        return redirect()->route('students.index')->with('ok', 'Estudiante actualizado');
    }

    // Eliminar
    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('ok', 'Estudiante eliminado');
    }
}
