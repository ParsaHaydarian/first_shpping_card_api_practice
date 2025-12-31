<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimeResourse extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = parent::toArray($request);

        $result['created_at_milady'] = $result['created_at']->format('Y-m-d H:i:s');
        $result['created_at_Shamsy'] = $result['created_at']->format('Y-m-d H:i:s');

        return $result;
    }
}

