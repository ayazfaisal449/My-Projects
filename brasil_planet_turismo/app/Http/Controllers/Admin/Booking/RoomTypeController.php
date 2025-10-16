<?php

namespace App\Http\Controllers\Admin\Booking;

use App\Helpers\ResponseMessage;
use App\Helpers\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\RoomCategory;
use App\Models\RoomType;
use App\Models\Language;
use App\Models\RoomTypeTranslation;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RoomTypeController extends Controller
{
    private function ensureUploadDirectoryExists($type = 'room-types')
    {
        $uploadPath = public_path('portal/assets/images/' . $type);
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
    }

    public function index()
    {
        $room_categories = RoomCategory::where('added_by', auth()->user()->id)->get();
        $room_types = RoomType::with('translations.language')
            ->where('added_by', auth()->user()->id)
            ->orderBy('name', 'asc')
            ->get();
        $languages = Language::active()->orderBy('sort_order')->get();
        // dd($languages);
        return view('admin.hotels.room_type', compact('room_categories', 'room_types', 'languages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'max_guests' => 'nullable|integer|min:1',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'translations' => 'required|array',
            'translations.*.name' => 'required|string|max:250',
            'translations.*.description' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // Handle icon upload
            $iconName = null;
            if ($request->hasFile('icon')) {
                $this->ensureUploadDirectoryExists('room-types');
                $iconName = FileUpload::FileUpload($request->file('icon'), 'room-types');
            }

            // Create room type with default name from first translation
            $firstTranslation = collect($request->translations)->first();
            $defaultName = $firstTranslation['name'] ?? 'Room Type';
            
            $roomType = RoomType::create([
                'name' => $defaultName,
                'icon' => $iconName,
                'max_guests' => $request->max_guests,
                'added_by' => auth()->user()->id,
            ]);

            // Create translations
            $languages = Language::active()->get();
            foreach ($languages as $language) {
                $translationData = $request->translations[$language->code] ?? null;
                if ($translationData && !empty($translationData['name'])) {
                    RoomTypeTranslation::create([
                        'room_type_id' => $roomType->id,
                        'language_id' => $language->id,
                        'name' => $translationData['name'],
                        'description' => $translationData['description'] ?? null,
                    ]);
                }
            }

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Room type added successfully.');
            $response['redirect_url'] = route('admin.room.type.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the room type information. Please try again later.');
            Log::info('The system is unable to add the room type information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function update(Request $request, $id)
    {
        
        $request->validate([
            'max_guests' => 'nullable|integer|min:1',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'translations' => 'required|array',
            'translations.*.name' => 'required|string|max:250',
            'translations.*.description' => 'nullable|string|max:1000',
        ]);
        
        try {
            $roomType_id = Crypt::decrypt($id);
            $roomType = RoomType::findOrFail($roomType_id);

            DB::beginTransaction();

            // Handle icon upload
            if ($request->hasFile('icon')) {
                $this->ensureUploadDirectoryExists('room-types');
                $iconName = FileUpload::FileUpload($request->file('icon'), 'room-types', $roomType->icon);
                $roomType->icon = $iconName;
            }

            // Update room type with default name from first translation
            $firstTranslation = collect($request->translations)->first();
            $defaultName = $firstTranslation['name'] ?? $roomType->name;
            
            $roomType->name = $defaultName;
            $roomType->max_guests = $request->max_guests;
            $roomType->save();

            // Update translations
            $languages = Language::active()->get();
            foreach ($languages as $language) {
                $translationData = $request->translations[$language->code] ?? null;
                if ($translationData && !empty($translationData['name'])) {
                    RoomTypeTranslation::updateOrCreate(
                        [
                            'room_type_id' => $roomType->id,
                            'language_id' => $language->id,
                        ],
                        [
                            'name' => $translationData['name'],
                            'description' => $translationData['description'] ?? null,
                        ]
                    );
                }
            }

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Room type updated successfully.');
            $response['redirect_url'] = route('admin.room.type.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the room type information. Please try again later.');
            Log::info('The system is unable to update the room type information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $roomType_id = Crypt::decrypt($id);
            $roomType = RoomType::findOrFail($roomType_id);

            // Delete translations first
            $roomType->translations()->delete();
            
            $roomType->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Room type removed successfully.');

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the room type. Please try again later.');
            Log::info('The system is unable to remove the room type. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function translations($id)
    {
        try {
            $roomType_id = Crypt::decrypt($id);
            $roomType = RoomType::with('translations.language')->findOrFail($roomType_id);
            
            $translations = [];
            foreach ($roomType->translations as $translation) {
                $translations[$translation->language->code] = [
                    'name' => $translation->name,
                    'description' => $translation->description,
                ];
            }
            
            return response()->json([
                'success' => true,
                'translations' => $translations
            ]);
        } catch (Exception $e) {
            Log::error('Translation loading error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load translations: ' . $e->getMessage()
            ], 500);
        }
    }
}
