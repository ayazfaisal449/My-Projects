<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SignsValuesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $uid = $this->id ?? null;
        $no_of_signs_start = $this->no_of_signs_start ?? 0;
        $no_of_signs_end = $this->no_of_signs_end ?? 0;
        $signs = $no_of_signs_start.'-'.$no_of_signs_end;
        $total_cost = $this->total_cost ?? 0;
        $drivers_pay = $this->drivers_pay ?? 0;

        return [
            'uid' => $uid,
            'signs' => $signs,
            'total_cost' => $total_cost,
            'drivers_pay' => $drivers_pay,
        ];
    }
}
