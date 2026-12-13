<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sender_name' => ['required', 'string', 'min:3', 'max:100'],
            'sender_email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sender_name.required' => 'Nama pengirim wajib diisi.',
            'sender_name.string' => 'Nama pengirim harus berupa teks.',
            'sender_name.min' => 'Nama pengirim minimal terdiri dari 3 karakter.',
            'sender_name.max' => 'Nama pengirim maksimal terdiri dari 100 karakter.',
            'sender_email.required' => 'Alamat email pengirim wajib diisi.',
            'sender_email.email' => 'Format alamat email tidak valid.',
            'sender_email.max' => 'Alamat email pengirim maksimal terdiri dari 255 karakter.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'subject.string' => 'Subjek pesan harus berupa teks.',
            'subject.min' => 'Subjek pesan minimal terdiri dari 3 karakter.',
            'subject.max' => 'Subjek pesan maksimal terdiri dari 150 karakter.',
            'body.required' => 'Isi pesan wajib diisi.',
            'body.string' => 'Isi pesan harus berupa teks.',
            'body.min' => 'Isi pesan minimal terdiri dari 10 karakter.',
            'body.max' => 'Isi pesan maksimal terdiri dari 2000 karakter.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'status' => 'error',
                'message' => 'Validasi data gagal. Silakan periksa kembali form isian Anda.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
