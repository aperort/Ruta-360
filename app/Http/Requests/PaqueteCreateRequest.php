<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaqueteCreateRequest extends FormRequest
{

    function attributes(): array {
        return [
            'pais'              => 'país de destino',
            'titulo'            => 'título del viaje',
            'idtipo'            => 'tipo de viaje',
            'descripcion'       => 'descripción del viaje',
            'precio'            => 'precio del viaje',
            'imagen_principal'  => 'imagen de portada',
        ];
    }

    function authorize(): bool {
        return true;
    }

    function messages(): array {
        $required = 'Es obligatorio introducir :attribute.';
        $min = 'La longitud minima del campo :attribute es :min.';
        $max = 'La longitud máximo del campo :attribute es :max.';
        $minNumber = 'La valor minima del campo :attribute es :min.';
        $maxNumber = 'La valor máximo del campo :attribute es :max.';
        $unique = 'El título del viaje es único. Ese título ya existe.';
        return [
            'pais.required'             => $required,
            'pais.string'               => 'El país tiene que ser una cadena de texto.',
            'pais.min'                  => $min,
            'pais.max'                  => $max,
            'titulo.unique'             => $unique,
            'titulo.required'           => $required,
            'titulo.min'                => $min,
            'titulo.max'                => $max,
            'idtipo.required'           => $required,
            'idtipo.exists'             => 'El tipo de viaje seleccionado no es válido.',
            'precio.required'           => $required,
            'precio.numeric'            => 'El precio tiene que ser un número.',
            'precio.min'                => $minNumber,
            'precio.max'                => $maxNumber,
            'precio.decimal'            => 'El precio ha de tener como mucho 2 decimales.',
            'imagen_principal.image'    => 'El archivo tiene que ser una imagen.',
            'imagen_principal.size'     => 'La imagen no puede pesar más de 2048 KB.', // Increased to 2MB slightly more realistic
        ];
    }

    function rules(): array {
        return [
            'pais'              => 'required|string|min:2|max:60',
            'titulo'            => 'required|string|min:3|max:100|unique:paquete,titulo',
            'idtipo'            => 'required|exists:tipo,id',
            'precio'            => 'required|numeric|min:0|max:999999.99|decimal:0,2',
            'imagen_principal'  => 'nullable|image|max:2048', // 2MB max
            'descripcion'       => 'required|string|min:20',
        ];
    }
}