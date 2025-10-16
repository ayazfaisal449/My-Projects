<?php

namespace App\Http\Resources\EmployeeManagement;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaveTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): ?array
    {
        return $this->resource ? [
            'id' => $this->id ?? '',
            'title' => $this->title ?? '',
            # 'leave_type' => $this->leave_type ?? '',
            # 'status' => $this->status ?? '',
            'created_at' => $this->created_at->format('d-m-Y') ?? '',
        ] : null;
    }
}
