<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResultAPIResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'number'=>$this->number,
            'exam'=>$this->exam->name,
            'user'=>$this->user->name,
            'status'=>$this->get_status(),
        ];
    }
}
