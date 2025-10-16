<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MessageAttachmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'file_name' => $this->file_name,
            'file_path' => $this->file_path,
            'file_type' => $this->file_type,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'created_at' => $this->created_at->toISOString(),
            
            // Computed attributes
            'file_size_formatted' => $this->getFormattedFileSize(),
            'is_image' => $this->file_type === 'image',
            'is_file' => $this->file_type === 'file',
            'download_url' => $this->getDownloadUrl(),
            'preview_url' => $this->file_type === 'image' ? $this->getPreviewUrl() : null,
        ];
    }

    /**
     * Get formatted file size
     */
    private function getFormattedFileSize()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get download URL
     */
    private function getDownloadUrl()
    {
        return url('storage/' . $this->file_path);
    }

    /**
     * Get preview URL for images
     */
    private function getPreviewUrl()
    {
        if ($this->file_type === 'image') {
            return url('storage/' . $this->file_path);
        }
        
        return null;
    }
}
