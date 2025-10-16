<?php

namespace App\Http\Resources\Dashboard;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): ?array
    {
        return $this->resource ? [
            'id'          =>  $this->id ?? '',
            'employee_id' =>  $this->employee_id ?? '',
            'clock_in'    =>  isset($this->clock_in) ? Carbon::parse($this->clock_in)->format('d-m-Y h:i A'): '',
            'clock_out'   =>  isset($this->clock_out) ? Carbon::parse($this->clock_out)->format('d-m-Y h:i A') : '',
            'break'       =>  '',
            'overtime'    =>  ''
        ] : null;
    }
}
