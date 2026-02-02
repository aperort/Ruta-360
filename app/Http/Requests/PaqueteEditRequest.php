<?php

namespace App\Http\Requests;

class PaqueteEditRequest extends PaqueteCreateRequest {

    function rules(): array {
        $array = parent::rules();
        $array['titulo'] = 'unique:paquete,titulo,' . $this->paquete->id;
        return $array;
    }
}