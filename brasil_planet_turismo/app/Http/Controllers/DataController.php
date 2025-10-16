<?php
namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Hotel;
use App\Models\RoomCategory;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

// Add this

class DataController extends Controller
{
    public function index(Request $request)
    {
        // Handle location-based requests
        if ($request->has('country_id') && $request->has('state_id')) {
            // Both country and state provided - get cities by state
            return $this->getCitiesByState($request);
        } elseif ($request->has('country_id')) {
            // Only country provided - get states or cities based on country
            if ($request->has('get_states')) {
                return $this->getStatesByCountry($request);
            } else {
                return $this->getCitiesByCountry($request);
            }
        } elseif ($request->has('state_id')) {
            // Only state provided - get cities by state
            return $this->getCitiesByState($request);
        }

        // Handle other request types
        $type = $request->input('type');

        if (method_exists($this, $type)) {
            return $this->$type($request);
        }

        return response()->json(
            [
                'success' => false,
                'message' => 'Invalid request type.',
            ],
            400,
        );
    }

    public function getCities(Request $request)
    {
        try {
            $state_id = $request->state_id ? Crypt::decrypt($request->state_id) : null;
            $city_id  = $request->input('city_id', null);
            if (! $state_id) {
                return response()->json(
                    [
                        'success' => false,
                        'message' => 'Select State first.',
                    ],
                    422,
                );
            }

            $cities = City::where('state_id', $state_id)->select('id', 'name')->get();

            if ($cities->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No cities found for the selected state.',
                ]);
            }

            $SelectedCityId = $city_id ? Crypt::decrypt($city_id) : null;

            $allCities = $cities->map(function ($city) use ($SelectedCityId) {
                return [
                    'id'          => Crypt::encrypt($city->id),
                    'name'        => $city->name,
                    'is_selected' => $city->id == $SelectedCityId,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $allCities,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'An error occurred while fetching cities.',
                    'error'   => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function getRoomTypes(Request $request)
    {
        try {
            $categoryIdsInput     = $request->input('category_ids');
            $hotel_id             = $request->input('hotelId') ? Crypt::decrypt($request->input('hotelId')) : null;
            $hotelInfo            = Hotel::find($hotel_id);
            $decryptedCategoryIds = [];

            if (is_array($categoryIdsInput)) {
                $decryptedCategoryIds = collect($categoryIdsInput)->map(fn($id) => Crypt::decrypt($id))->all();
            } elseif (! empty($categoryIdsInput)) {
                $decryptedCategoryIds = [Crypt::decrypt($categoryIdsInput)];
            }

            $selectedTypeIds = $request->selected_type_ids ? collect($request->selected_type_ids)->map(fn($id) => Crypt::decrypt($id)) : collect();

            // Get all room types (not filtered by category)
            $allRoomTypes = RoomType::orderBy('name', 'asc')->get();
            
            if ($request->input('hotelId')) {
                // For existing hotels, show all room types but mark the saved ones as selected
                $categories   = RoomCategory::whereIn('id', $decryptedCategoryIds)->get();
                $groupedTypes = $categories->map(function ($category) use ($selectedTypeIds, $hotelInfo) {
                    // Get all room types for this category (not filtered by hotel)
                    $allRoomTypes = RoomType::orderBy('name', 'asc')->get();
                    
                    // Get the room types that are specifically saved for this category in this hotel
                    $savedTypeIds = $hotelInfo->roomCategoryTypes()
                        ->where('room_category_id', $category->id)
                        ->pluck('room_type_id')
                        ->toArray();
                    
                    return [
                        'category_uid'  => $category->id,
                        'category_id'   => Crypt::encrypt($category->id),
                        'category_name' => $category->name,
                        'types'         => $allRoomTypes->map(function ($type) use ($savedTypeIds) {
                            return [
                                'uid'          => $type->id,
                                'id'           => Crypt::encrypt($type->id),
                                'name'         => $type->name,
                                'encrypted_id' => Crypt::encrypt($type->id),
                                'is_selected'  => in_array($type->id, $savedTypeIds), // Only mark saved ones as selected
                            ];
                        }),
                    ];
                });
            } else {
                // For new hotels, show all room types
                $categories   = RoomCategory::whereIn('id', $decryptedCategoryIds)->get();
                $groupedTypes = $categories->map(function ($category) use ($selectedTypeIds, $allRoomTypes) {
                    return [
                        'category_uid'  => $category->id,
                        'category_id'   => Crypt::encrypt($category->id),
                        'category_name' => $category->name,
                        'types'         => $allRoomTypes->map(function ($type) use ($selectedTypeIds) {
                            return [
                                'uid'          => $type->id,
                                'id'           => Crypt::encrypt($type->id),
                                'name'         => $type->name,
                                'encrypted_id' => Crypt::encrypt($type->id),
                                'is_selected'  => $selectedTypeIds->contains($type->id),
                            ];
                        }),
                    ];
                });
            }

            return response()->json([
                'success'       => true,
                'grouped_types' => $groupedTypes,
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'An error occurred while fetching room types.',
                    'error'   => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function getAllRoomTypes(Request $request)
    {
        try {
            $allRoomTypes = RoomType::orderBy('name', 'asc')->get();
            
            $roomTypes = $allRoomTypes->map(function ($type) {
                return [
                    'uid'          => $type->id,
                    'id'           => Crypt::encrypt($type->id),
                    'name'         => $type->name,
                    'encrypted_id' => Crypt::encrypt($type->id),
                ];
            });

            return response()->json([
                'success'    => true,
                'room_types' => $roomTypes,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching all room types.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getHotelDetails(Request $request)
    {
        // dd($request->all());
        try {
            $hotelId = Crypt::decrypt($request->hotelId);
            $hotel   = Hotel::with(['roomCategories', 'roomTypes'])->find($hotelId);

            if (! $hotel) {
                return response()->json(['error' => 'Hotel not found'], 404);
            }

            $categories = $hotel->roomCategories->map(function ($category) {
                return ['id' => Crypt::encrypt($category->id), 'name' => $category->name];
            });

            $types = $hotel->roomTypes->sortBy('name')->map(function ($type) {
                return ['id' => Crypt::encrypt($type->id), 'name' => $type->name];
            });

            return response()->json([
                'success'         => true,
                'hotel_name'      => $hotel->name,
                'room_categories' => $categories,
                'room_types'      => $types,
            ]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['error' => 'Invalid hotel ID format.'], 400);
        } catch (\Exception $e) {
            \Log::error('Error fetching hotel details: ' . $e->getMessage());
            return response()->json(['error' => 'An internal error occurred while fetching hotel details.'], 500);
        }
    }

    public function getSuppliersForService(Request $request)
    {
        try {
            $encryptedServiceId = $request->input('service_id');
            if (! $encryptedServiceId) {
                return response()->json(['error' => 'Service ID is required.'], 400);
            }

            $serviceId = Crypt::decrypt($encryptedServiceId);
            $service   = Service::with('suppliers.user')->find($serviceId);

            if (! $service) {
                return response()->json(['error' => 'Service not found.'], 404);
            }

            $suppliers = $service->suppliers->map(function ($supplier) {
                return [
                    'id'   => Crypt::encrypt($supplier->id),
                    'name' => optional($supplier->user)->name ?? 'N/A',
                ];
            });

            return response()->json([
                'success'   => true,
                'suppliers' => $suppliers,
            ]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['error' => 'Invalid Service ID format.'], 400);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching suppliers for service: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['error' => 'An internal error occurred while fetching suppliers for the service.'], 500);
        }
    }

    public function getStatesByCountry(Request $request)
    {
        try {
            $countryId = $request->country_id;
            
            if (! $countryId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Country ID is required.',
                ]);
            }

            // Decrypt the country ID
            $decryptedCountryId = Crypt::decrypt($countryId);
            
            $states = State::where('country_id', $decryptedCountryId)
                          ->select('id', 'name')
                          ->orderBy('name')
                          ->get();

            if ($states->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'states'  => [],
                    'message' => 'No states found for this country.',
                ]);
            }

            $allStates = $states->map(function ($state) {
                return [
                    'id'     => Crypt::encrypt($state->id),
                    'raw_id' => $state->id,
                    'name'   => $state->name,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $allStates,
                'states'  => $allStates,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching states: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching states.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getCitiesByCountry(Request $request)
    {
        try {
            $countryId = $request->country_id;

            if (! $countryId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Country ID is required.',
                ]);
            }

            // Decrypt the country ID
            $decryptedCountryId = Crypt::decrypt($countryId);

            // Get cities directly by country (for non-Brazil countries)
            $cities = City::whereHas('state', function ($query) use ($decryptedCountryId) {
                $query->where('country_id', $decryptedCountryId);
            })->select('id', 'name')
                ->orderBy('name')
                ->get();

            if ($cities->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data'    => [],
                    'cities'  => [],
                    'message' => 'No cities found for this country.',
                ]);
            }

            $allCities = $cities->map(function ($city) {
                return [
                    'id'     => Crypt::encrypt($city->id),
                    'raw_id' => $city->id,
                    'name'   => $city->name,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $allCities,
                'cities'  => $allCities,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching cities by country: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching cities.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getCitiesByState(Request $request)
    {
        try {
            $stateId = $request->state_id;

            if (! $stateId) {
                return response()->json([
                    'success' => false,
                    'message' => 'State ID is required.',
                ]);
            }

            // Decrypt the state ID
            $decryptedStateId = Crypt::decrypt($stateId);

            $cities = City::where('state_id', $decryptedStateId)
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            if ($cities->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data'    => [],
                    'cities'  => [],
                    'message' => 'No cities found for this state.',
                ]);
            }

            $allCities = $cities->map(function ($city) {
                return [
                    'id'     => Crypt::encrypt($city->id),
                    'raw_id' => $city->id,
                    'name'   => $city->name,
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $allCities,
                'cities'  => $allCities,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching cities by state: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching cities.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
