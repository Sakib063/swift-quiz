<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OptionAPIResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'title'=>$this->title,
            'is_correct'=>$this->is_correct,
            'question_id'=>$this->question_id,
            'status'=>$this->get_status(),
        ];
    }
}
