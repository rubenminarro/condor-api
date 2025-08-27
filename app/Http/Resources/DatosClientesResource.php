<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DatosClientesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'nro_cliente' => $this->cliente,
            'nombre' => $this->nombre,
            'chasis'     => $this->chasis,
            'telefono'     => $this->telpri,
        ];
    }
}
