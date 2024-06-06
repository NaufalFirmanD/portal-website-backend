<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PertanyaanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_dari'             => $this->dari,
            'id_kepada'             => $this->kepada,
            'dari'                => PenulisResource::make($this->userdari), 
            'kepada'              => PenulisResource::make($this->userkepada), 
            'pertanyaan'          => $this->pertanyaan,
            'jawaban'             => $this->jawaban,
            'tanggal_pertanyaan'  => $this->tanggal_pertanyaan,
            'tanggal_jawaban'     => $this->tanggal_jawaban,
        ];
    }
}
