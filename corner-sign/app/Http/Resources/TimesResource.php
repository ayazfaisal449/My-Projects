<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $value = $this['value'] ?? 0;
        $time = $this['time'] ?? 0;

        return [
            'value' => $value,
            'time' => $time,
        ];
    }
}
