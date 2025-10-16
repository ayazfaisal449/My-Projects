<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Http\Resources\SportTypeResource;
use App\Models\SportType;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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

        return response()->json([
            'success' => true,
            'data' => SportTypeResource::collection($sportTypes),
            'meta' => [
                'current_page' => $sportTypes->currentPage(),
                'last_page' => $sportTypes->lastPage(),
                'per_page' => $sportTypes->perPage(),
                'total' => $sportTypes->total(),
            ]
        ]);
    }

    /**
     * Get sport type by ID
     */
    public function show($id)
    {
        $sportType = SportType::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new SportTypeResource($sportType)
        ]);
    }

    /**
     * Create new sport type (admin and user)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sport_types',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean'
        ]);

        // Handle icon upload if provided
        $iconPath = null;
        if ($request->hasFile('icon')) {
            try {
                $iconPath = FileUploadService::uploadImage($request->file('icon'), 'sport-types');
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Icon upload failed: ' . $e->getMessage()
                ], 400);
            }
        }

        // Determine source based on user role
        $source = Auth::user()->hasRole('admin') ? 'admin_created' : 'user_created';
        
        // For users, sport types are inactive by default (need admin approval)
        $isActive = Auth::user()->hasRole('admin') ? ($request->is_active ?? true) : false;

        $sportType = SportType::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $iconPath,
            'source' => $source,
            'is_active' => $isActive,
            'created_by' => Auth::id()
        ]);

        $message = Auth::user()->hasRole('admin') 
            ? 'Sport type created successfully' 
            : 'Sport type created successfully and pending admin approval';

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => new SportTypeResource($sportType)
        ], 201);
    }

    /**
     * Update sport type (admin can update all, users can only update their own)
     */
    public function update(Request $request, $id)
    {
        $sportType = SportType::findOrFail($id);
        
        // Check permissions
        if (!Auth::user()->hasRole('admin') && $sportType->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only update sport types you created.'
            ], 403);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:sport_types,name,' . $id,
            'description' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'boolean'
        ]);

        // Handle icon upload if provided
        $iconPath = $sportType->icon; // Keep existing icon by default
        if ($request->hasFile('icon')) {
            try {
                // Delete old icon if exists
                if ($sportType->icon) {
                    FileUploadService::deleteFile($sportType->icon);
                }
                
                // Upload new icon
                $iconPath = FileUploadService::uploadImage($request->file('icon'), 'sport-types');
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Icon upload failed: ' . $e->getMessage()
                ], 400);
            }
        }

        // Only admins can change is_active status
        $updateData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $iconPath,
        ];

        if (Auth::user()->hasRole('admin')) {
            $updateData['is_active'] = $request->is_active;
        }

        $sportType->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Sport type updated successfully',
            'data' => new SportTypeResource($sportType)
        ]);
    }

    /**
     * Delete sport type (admin can delete all, users can only delete their own)
     */
    public function destroy($id)
    {
        $sportType = SportType::findOrFail($id);
        
        // Check permissions
        if (!Auth::user()->hasRole('admin') && $sportType->created_by !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. You can only delete sport types you created.'
            ], 403);
        }

        // Check if sport type is being used
        if ($sportType->events()->exists() || $sportType->teams()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete sport type. It is being used by events or teams.'
            ], 400);
        }

        // Delete icon file if exists
        if ($sportType->icon) {
            FileUploadService::deleteFile($sportType->icon);
        }

        $sportType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sport type deleted successfully'
        ]);
    }

    /**
     * Get popular sport types
     */
    public function popular()
    {
        $sportTypes = SportType::popular()->take(10)->get();

        return response()->json([
            'success' => true,
            'data' => SportTypeResource::collection($sportTypes)
        ]);
    }

    /**
     * Get sport types by source (admin/user)
     */
    public function bySource(Request $request)
    {
        $source = $request->source ?? 'all';
        
        $sportTypes = SportType::when($source !== 'all', function ($query) use ($source) {
            $query->where('source', $source);
        })
        ->active()
        ->orderBy('name')
        ->get();

        return response()->json([
            'success' => true,
            'data' => SportTypeResource::collection($sportTypes)
        ]);
    }

    /**
     * Get user's own sport types
     */
    public function mySportTypes()
    {
        $sportTypes = SportType::where('created_by', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => SportTypeResource::collection($sportTypes)
        ]);
    }

    /**
     * Get pending sport types for admin approval
     */
    public function pendingApproval()
    {
        // Only admins can see pending approvals
        if (!Auth::user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $sportTypes = SportType::where('is_active', false)
            ->where('source', 'user_created')
            ->with('creator')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => SportTypeResource::collection($sportTypes)
        ]);
    }

    /**
     * Approve/reject sport type (admin only)
     */
    public function approve($id)
    {
        // Only admins can approve
        if (!Auth::user()->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $sportType = SportType::findOrFail($id);
        
        if ($sportType->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Sport type is already active.'
            ], 400);
        }

        $sportType->update(['is_active' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Sport type approved successfully',
            'data' => new SportTypeResource($sportType)
        ]);
    }
}
