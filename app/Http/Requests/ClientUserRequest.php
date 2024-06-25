<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize() {
        return true;
    }
    public function rules() {
        if ($this->routeIs('register')) {
            return [
                'nom' => 'required|string|between:5,50',
                'prenom' => 'required|string|between:5,50',
                'adresse' => 'required|string|max:255',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string|max:20',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:6',
                'name' => 'string|between:5,50',
            ];
        }else {
            return [
                'name' => 'required|string|between:5,50',
                'nom' => 'required|string|between:5,50',
                'prenom' => 'required|string|between:5,50',
                'adresse' => 'required|string|max:255',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string|max:20',
            ];
        }
    }

    public function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire',
            'between' => 'Le champ :attribute doit contenir entre :min et :max caractères.',
            'max' => 'Le champ :attribute doit contenir au maximum :max caractères.',
            'min' => 'Le champ :attribute doit contenir au minimum :min caractères.',
            'email.unique' => 'L\'adresse mail est déjà utilisée'
        ];
    }

}
