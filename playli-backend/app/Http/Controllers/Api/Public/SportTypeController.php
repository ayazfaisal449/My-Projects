<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\SportTypeResource;
use App\Models\SportType;
use Illuminate\Http\Request;

class SportTypeController extends BaseController
{
    /**
     * Get all active sport types (public)
     */
    public function index(Request $request)
    {
        $sportTypes = SportType::active()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->source, function ($query, $source) {
                $query->where('source', $source);
            })
            ->orderBy('name')
            ->paginate(20);

        return $this->paginated($sportTypes, 'Sport types retrieved successfully');
    }

    /**
     * Get sport type by ID
     */
    public function show($id)
    {
        $sportType = SportType::findOrFail($id);

        return $this->success(new SportTypeResource($sportType), 'Sport type retrieved successfully');
    }

    /**
     * Get popular sport types
     */
    public function popular()
    {
        $sportTypes = SportType::popular()->take(10)->get();

        return $this->success(SportTypeResource::collection($sportTypes), 'Popular sport types retrieved successfully');
    }
}
