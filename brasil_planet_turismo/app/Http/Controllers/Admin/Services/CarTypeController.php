<?php

namespace App\Http\Controllers\Admin\Services;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\CarType;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CarTypeController extends Controller
{
    /**
     * Ensure upload directory exists
     */
    private function ensureUploadDirectoryExists($type = 'car-type-logos')
    {
        $uploadPath = public_path('portal/assets/upload/' . $type);
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        return $uploadPath;
    }

    public function index()
    {
        $car_types =  CarType::where('added_by', auth()->user()->id)->get();
        return view('admin.services.car_types', compact('car_types'));
    }

    public function edit($id)
    {
        try {
            $carType_id = Crypt::decrypt($id);
            $carType = CarType::with('translations.language')->findOrFail($carType_id);
            
            $translations = [];
            foreach ($carType->translations as $translation) {
                $translations[$translation->language->code] = [
                    'description' => $translation->description,
                ];
            }
            
            return response()->json([
                'success' => true,
                'carType' => [
                    'id' => $carType->id,
                    'name' => $carType->name,
                    'internal_name' => $carType->internal_name,
                    'title' => $carType->title,
                    'persons_allowed' => $carType->persons_allowed,
                    'logo' => $carType->logo,
                    'photos' => $carType->photos,
                ],
                'translations' => $translations
            ]);
        } catch (Exception $e) {
            Log::error('Car type edit error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load car type data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:250',
            'internal_name' => 'nullable|max:250',
            'title' => 'nullable|max:250',
            'descriptions' => 'required|array',
            'descriptions.*.description' => 'required|string',
            'persons_allowed' => 'required|integer|min:1|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $addCarType = new CarType();
            $addCarType->name = $request->name;
            $addCarType->internal_name = $request->internal_name;
            $addCarType->title = $request->title;
            $addCarType->persons_allowed = $request->persons_allowed;
            $addCarType->added_by = auth()->user()->id;

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logo = $request->file('logo');
                $logoName = time() . '_' . $logo->getClientOriginalName();
                
                // Ensure directory exists
                $uploadPath = $this->ensureUploadDirectoryExists('car-type-logos');
                
                $logo->move($uploadPath, $logoName);
                $addCarType->logo = $logoName;
            }


            // Handle photos upload
            if ($request->hasFile('photos')) {
                $photos = [];
                $uploadPath = $this->ensureUploadDirectoryExists('vehicle-photos');
                
                foreach ($request->file('photos') as $photo) {
                    $photoName = time() . '_' . uniqid() . '_' . $photo->getClientOriginalName();
                    $photo->move($uploadPath, $photoName);
                    $photos[] = $photoName;
                }
                
                $addCarType->photos = json_encode($photos);
            }

            $addCarType->save();

            // Create translations for each language
            if (isset($request->descriptions)) {
                foreach ($request->descriptions as $langCode => $descriptionData) {
                    $language = \App\Models\Language::where('code', $langCode)->first();
                    if ($language) {
                        \App\Models\CarTypeTranslation::create([
                            'car_type_id' => $addCarType->id,
                            'language_id' => $language->id,
                            'description' => $descriptionData['description'] ?? '',
                        ]);
                    }
                }
            }

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Vehicle added successfully.');
            $response['redirect_url'] = route('admin.services.car.type.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the car type information. Please try again later.');
            Log::info('The system is unable to add the car type information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:250',
            'internal_name' => 'nullable|max:250',
            'title' => 'nullable|max:250',
            'descriptions' => 'required|array',
            'descriptions.*.description' => 'required|string',
            'persons_allowed' => 'required|integer|min:1|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        try {
            $carType_id = Crypt::decrypt($id);
            $carType = CarType::findOrFail($carType_id);

            DB::beginTransaction();

            $carType->name = $request->name;
            $carType->internal_name = $request->internal_name;
            $carType->title = $request->title;
            $carType->persons_allowed = $request->persons_allowed;

            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo if exists
                if ($carType->logo && file_exists(public_path('portal/assets/upload/car-type-logos/' . $carType->logo))) {
                    unlink(public_path('portal/assets/upload/car-type-logos/' . $carType->logo));
                }

                $logo = $request->file('logo');
                $logoName = time() . '_' . $logo->getClientOriginalName();
                
                // Ensure directory exists
                $uploadPath = $this->ensureUploadDirectoryExists('car-type-logos');
                
                $logo->move($uploadPath, $logoName);
                $carType->logo = $logoName;
            }


            // Handle photos upload
            if ($request->hasFile('photos')) {
                // Delete old photos if exist
                if ($carType->photos) {
                    $oldPhotos = json_decode($carType->photos, true);
                    if (is_array($oldPhotos)) {
                        foreach ($oldPhotos as $oldPhoto) {
                            if (file_exists(public_path('portal/assets/upload/vehicle-photos/' . $oldPhoto))) {
                                unlink(public_path('portal/assets/upload/vehicle-photos/' . $oldPhoto));
                            }
                        }
                    }
                }

                $photos = [];
                $uploadPath = $this->ensureUploadDirectoryExists('vehicle-photos');
                
                foreach ($request->file('photos') as $photo) {
                    $photoName = time() . '_' . uniqid() . '_' . $photo->getClientOriginalName();
                    $photo->move($uploadPath, $photoName);
                    $photos[] = $photoName;
                }
                
                $carType->photos = json_encode($photos);
            }

            $carType->save();

            // Update translations
            if (isset($request->descriptions)) {
                // Delete existing translations
                $carType->translations()->delete();
                
                // Create new translations
                foreach ($request->descriptions as $langCode => $descriptionData) {
                    $language = \App\Models\Language::where('code', $langCode)->first();
                    if ($language) {
                        \App\Models\CarTypeTranslation::create([
                            'car_type_id' => $carType->id,
                            'language_id' => $language->id,
                            'description' => $descriptionData['description'] ?? '',
                        ]);
                    }
                }
            }

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Vehicle updated successfully.');
            $response['redirect_url'] = route('admin.services.car.type.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the car type information. Please try again later.');
            Log::info('The system is unable to update the car type information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $carType_id = Crypt::decrypt($id);
            $carType = CarType::findOrFail($carType_id);
            $carType->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Vehicle removed successfully.');

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the car type. Please try again later.');
            Log::info('The system is unable to remove the car type. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }
}
