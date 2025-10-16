<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ErrorResource extends JsonResource
{
    public static $wrap = null;

    public function __construct($resource = [])
    {
        if (! is_array($resource)) {
            $resource = ['message' => $resource];
        }
        parent::__construct($resource);
    }

    public function toArray($request)
    {
        return [
            'success' => false,
            'message' => $this['message'] ?? 'An error occurred',
            'errors'  => $this['errors'] ?? [],
            'code'    => $this['code'] ?? null,
        ];
    }

    public function withResponse($request, $response)
    {
        $response->setStatusCode($this['statusCode'] ?? 400);
    }
}
