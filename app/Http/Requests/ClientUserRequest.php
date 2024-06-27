<?php

namespace App\Http\Requests;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class ClientUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->routeIs('register')) {
            return [
                'nom' => 'required|string|between:2,50',
                'prenom' => 'required|string|between:2,50',
                'adresse' => 'required|string|max:255',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string|max:50',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'string|min:6',
            ];
        }else {
            $clientId = $this->route('id');
            $client = Client::findOrFail($clientId);
            $userId = $client->user->id;

            return [
                'nom' => 'required|string|between:2,50',
                'prenom' => 'required|string|between:2,50',
                'adresse' => 'required|string|max:255',
                'code_postal' => 'required|string|max:10',
                'ville' => 'required|string|max:50',
                'email' => 'required|string|email|max:255|unique:users,email,' . $userId,
                'role' => 'required|in:' . User::ROLE_ACTIF . ',' . User::ROLE_NON_ACTIF,
                'password' => 'string|min:6',
                'name' => 'required|string|between:2,50',
            ];
        }
    }

    public function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire',
            'between' => 'Le champ :attribute doit contenir entre :min et :max caractères.',
            'max' => 'Le champ :attribute doit contenir au maximum :max caractères.',
            'min' => 'Le champ :attribute doit contenir au minimum :min caractères.',
            'email.unique' => 'L\'adresse mail est déjà utilisée'
        ];
    }

}
