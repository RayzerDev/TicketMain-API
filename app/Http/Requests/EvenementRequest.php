<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class EvenementRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        if ($this->routeIs('evenements.store')) {
            $role = Auth::user()->role;
            if ($role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN) {
                return [
                    'titre' => 'required',
                    'type' => 'required',
                    'description' => 'required',
                    'date_event' => 'required',
                    'lieu_id' => 'required'
                ];
            }
        }

        if ($this->routeIs('evenements.update')) {
            $role = Auth::user()->role;
            if ($role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN) {
                return [
                    'evenement_id' => 'required',
                    'artiste_id' => 'required',
                    'ordre' => 'required'
                ];
            }
        }
        if ($this->routeIs('evenements.indexPrix')) {
            $role = Auth::user()->role;
            if ($role === User::ROLE_GESTIONNAIRE || $role === User::ROLE_ADMIN || $role === User::ROLE_ACTIF) {
                return [
                    'categorie' => 'required',
                    'nombre' => 'required'
                ];
            }
        }
        return [];
    }

    public function messages(): array {
        return [
            'required' => 'Le champ :attribute est obligatoire'
        ];
    }

}
