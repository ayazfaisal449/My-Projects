<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'type'       => $this->type,
            'extension'  => $this->extension,
            'url'        => url($this->path),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
