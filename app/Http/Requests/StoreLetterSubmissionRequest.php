<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\LetterTemplate;

class StoreLetterSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'letter_template_id' => 'required|exists:letter_templates,id',
            'form_data' => 'required|array',
            'attachments.*' => 'nullable|file|max:5120|mimes:pdf,jpg,jpeg,png,doc,docx',
        ];

        // ✅ DYNAMIC VALIDATION: Based on template form_fields
        $template = LetterTemplate::find($this->letter_template_id);
        
        if ($template && is_array($template->form_fields)) {
            foreach ($template->form_fields as $field) {
                $label = $field['label'] ?? null;
                $type = $field['type'] ?? 'text';
                $required = $field['required'] ?? false;
                
                if (!$label) {
                    continue;
                }
                
                // Skip students field (handled separately)
                if ($type === 'students') {
                    continue;
                }
                
                // Build validation rule
                $fieldRules = [];
                
                if ($required) {
                    $fieldRules[] = 'required';
                } else {
                    $fieldRules[] = 'nullable';
                }
                
                // Add type-specific rules
                switch ($type) {
                    case 'date':
                        $fieldRules[] = 'date';
                        break;
                    case 'number':
                        $fieldRules[] = 'numeric';
                        break;
                    case 'textarea':
                        $fieldRules[] = 'string';
                        $fieldRules[] = 'max:5000';
                        break;
                    default:
                        $fieldRules[] = 'string';
                        $fieldRules[] = 'max:500';
                }
                
                // Add rule with label as key (dengan spasi)
                $rules["form_data.{$label}"] = $fieldRules;
            }
        }
        
        // ✅ STUDENTS VALIDATION (Optional)
        $rules['students'] = 'nullable|array';
        $rules['students.*.nama'] = 'nullable|string|max:255';
        $rules['students.*.npm'] = 'nullable|string|max:50';
        $rules['students.*.semester'] = 'nullable|string|max:20';
        $rules['students.*.jurusan'] = 'nullable|string|max:100';
        $rules['students.*.jenjang'] = 'nullable|string|max:20';
        
        return $rules;
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'letter_template_id.required' => 'Template surat harus dipilih',
            'letter_template_id.exists' => 'Template surat tidak valid',
            'form_data.required' => 'Data form harus diisi',
            'form_data.*.required' => ':attribute wajib diisi',
            'form_data.*.string' => ':attribute harus berupa teks',
            'form_data.*.max' => ':attribute maksimal :max karakter',
            'form_data.*.date' => ':attribute harus berupa tanggal yang valid',
            'form_data.*.numeric' => ':attribute harus berupa angka',
            'attachments.*.file' => 'Lampiran harus berupa file',
            'attachments.*.max' => 'Ukuran file maksimal 5MB',
            'attachments.*.mimes' => 'Format file tidak didukung',
        ];
    }

    /**
     * Get custom attributes for validator errors
     */
    public function attributes(): array
    {
        $attributes = [];
        
        $template = LetterTemplate::find($this->letter_template_id);
        
        if ($template && is_array($template->form_fields)) {
            foreach ($template->form_fields as $field) {
                $label = $field['label'] ?? null;
                if ($label) {
                    $attributes["form_data.{$label}"] = $label;
                }
            }
        }
        
        return $attributes;
    }

    /**
     * Prepare data for validation
     * ✅ FIX: Pastikan form_data menggunakan label dengan spasi
     */
    protected function prepareForValidation(): void
    {
        // Data sudah dalam format yang benar dari form
        // form_data['Nama Tujuan'] = "..."
        // form_data['Alamat Tujuan'] = "..."
        
        // Tidak perlu transform, biarkan apa adanya
    }
}