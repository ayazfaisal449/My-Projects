<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'              => $this->id,
            'conversation_id' => $this->conversation_id,
            'sender_id'       => $this->sender_id,
            'receiver_id'     => $this->receiver_id,
            'message'         => $this->message,
            'is_read'         => $this->is_read,
            'created_at'      => $this->created_at->toDateTimeString(),
            'documents'       => $this->documents->map(function ($doc) {
                return [
                    'id'           => $doc->id,
                    'name'         => $doc->name,
                    'type'         => $doc->type,
                    'download_url' => route('api.client.messages.documents.download', [
                        'document_id' => $doc->id,
                    ]),
                ];
            }),
        ];
    }
}
