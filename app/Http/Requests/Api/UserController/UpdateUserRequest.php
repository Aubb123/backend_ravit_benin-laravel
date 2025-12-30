<?php

namespace App\Http\Requests\Api\UserController;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateUserRequest extends FormRequest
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
        $userId = $this->route('user') ?? Auth::user()->id;
        
        return [
            'fullname' => 'nullable|string|min:3|max:255',
            'email' => ['required','string','email','max:255',Rule::unique('users', 'email')->ignore($userId)],
            'phone' => 'nullable|string|max:20',
            'sexe' => 'required|in:homme,femme',
            'path_img' => ['nullable', 'image', 'mimes:png,jpg', 'max:5000'],
        ];
    }
    
    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Messages pour fullname
            'fullname.string' => 'Le nom complet doit être une chaîne de caractères',
            'fullname.min' => 'Le nom complet doit contenir au moins 3 caractères',
            'fullname.max' => 'Le nom complet ne peut pas dépasser 255 caractères',
            
            // Messages pour email
            'email.required' => 'L\'email est requis',
            'email.string' => 'L\'email doit être une chaîne de caractères',
            'email.email' => 'L\'email doit être une adresse email valide',
            'email.max' => 'L\'email ne peut pas dépasser 255 caractères',
            'email.unique' => 'Cet email est déjà utilisé',
            
            // Messages pour phone
            'phone.string' => 'Le téléphone doit être une chaîne de caractères',
            'phone.max' => 'Le téléphone ne peut pas dépasser 20 caractères',
            
            // Messages pour sexe
            'sexe.required' => 'Le sexe est requis',
            'sexe.in' => 'Le sexe doit être : homme ou femme',
            
            // Messages pour path_img
            'path_img.image' => 'Le fichier doit être une image',
            'path_img.mimes' => 'L\'image doit être au format PNG ou JPG',
            'path_img.max' => 'L\'image ne peut pas dépasser 5 Mo',
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Erreurs de validation',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}