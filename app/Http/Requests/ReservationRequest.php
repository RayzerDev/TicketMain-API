<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ReservationRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        if ($this->routeIs('/reservations/stat/{id_event}')) {
            return [
                "statut" => 'required|string|in:paye,billet_edite'
            ];
        }
        else if (Auth::user()->role == User::ROLE_ACTIF) {
            $id = Auth::user()->client->id;
            return [
                'billets' => 'required',
                'evenement_id' => 'required',
                'client_id' => 'required|integer|size:'.$id,
            ];
        } else {
            return [
                'billets' => 'required',
                'evenement_id' => 'required',
                'client_id' => 'required',
            ];
        }
    }
}
