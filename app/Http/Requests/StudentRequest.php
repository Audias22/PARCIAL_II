<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('student')?->id; // para ignorar el propio id en update

        return [
            'type'        => ['required', Rule::in(['estudiante','docente'])],
            'carnet'      => ['required','string','max:50', Rule::unique('students','carnet')->ignore($id)],
            'first_name'  => ['required','string','max:120'],
            'last_name'   => ['required','string','max:120'],
            'dpi'         => ['required','string','max:25', Rule::unique('students','dpi')->ignore($id)],
            'nit'         => ['nullable','string','max:25'],

            'email'       => ['nullable','email','max:150'],
            'email_alt'   => ['nullable','email','max:150'],
            'phone'       => ['nullable','string','max:25'],
            'phone_alt'   => ['nullable','string','max:25'],

            'faculty_id'  => ['required','exists:faculties,id'],

            // Adjuntar DPI (máx 2MB, pdf/jpg/png)
            'dpi_file'    => [$this->isMethod('post') ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }
}
