<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed', // password + password_confirmation
            'telefono' => 'nullable|string|max:20',
            'perfil' => 'required|in:admin,editor,user',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'El correo ya está registrado.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'perfil.in' => 'El perfil debe ser admin, editor o user.',
        ];
    }
}
