<?php
namespace App\Http\Controllers\Admin\Booking;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingHotel;
use App\Models\BookingHotelNote;
use App\Models\BookingHotelRoom;
use App\Models\BookingHotelRoomPerson;
use App\Models\BookingPayment;
use App\Models\BookingPerson;
use App\Models\BookingService;
use App\Models\BookingServiceNote;
use App\Models\BookingServiceProviderNote;
use App\Models\Country;
use App\Models\Hotel;
use App\Models\HotelRoom;
use App\Models\HowKnowAboutUs;
use App\Models\Itinerary;
use App\Models\RoomCategory;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\StaffDetail;
use App\Models\State;
use App\Models\Supplier;
use App\Models\SupplierService;
use App\Models\Trip;
use App\Models\TripBookingNote;
use App\Models\TripBookingPersonRoom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function bookingDetailInfo()
    {
        return view('admin.bookings.booking_detail_info');
    }

    public function index()
    {
        $data = [
            // 'trips' => Trip::completed()->with(['booking.persons', 'booking.payments', 'booking.personRooms.person', 'booking.personRooms.roomCategory'])->get(),
            'trips' => Trip::with(['booking.payments'])->get(),
        ];
        return view('admin.bookings.index', $data);
    }

    public function getPersons($id)
    {
        try {
            $bookingId = Crypt::decrypt($id);
            $booking   = Booking::with('persons')->find($bookingId);

            if (! $booking) {
                return response()->json(['error' => 'Booking not found'], 404);
            }

            return response()->json([
                'persons' => $booking->persons->map(function ($person) {
                    return [
                        'person_name'        => $person->person_name,
                        'person_dob'         => $person->person_dob,
                        'person_passport_no' => $person->person_passport_no,
                        'person_phone'       => $person->person_phone,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid booking ID'], 400);
        }
    }

    public function create(Request $request)
    {
        // Check if there's a current trip in the request (for step navigation)
        $trip = null;
        if ($request->has('trip_id') && $request->trip_id) {
            try {
                $tripId = Crypt::decrypt($request->trip_id);
                $trip   = Trip::with('booking.persons')->find($tripId);
            } catch (\Exception $e) {
                // Invalid trip ID, continue with null trip
            }
        }

        return view('admin.bookings.create', $this->_formData($trip));
    }

    // Step 5 API methods will be implemented from scratch

    private function _formData($trip)
    {
        try {

            $step2Data   = $this->_step2Data($trip);
            $personsData = $step2Data['persons'];
            $bookingData = $step2Data['booking'];

            $step4 = $this->_step4Data($trip);

        } catch (\Exception $e) {
            Log::error('_formData error: ' . $e->getMessage());
            throw $e;
        }
        $all_room_types_for_view = RoomType::orderBy('name')
            ->get()
            ->map(function ($type) {
                return [
                    'id'           => $type->id,
                    'encrypted_id' => Crypt::encrypt($type->id),
                    'name'         => $type->name,
                    'max_guests'   => $type->max_guests,
                ];
            });
        // dd(Supplier::with('user')->get());
        return [
            'countries'                    => Country::all(),
            'states'                       => State::all(),
            'suppliers'                    => Supplier::with('user')->get(),
            'staff'                        => StaffDetail::all(),
            'itineraries'                  => Itinerary::all(),
            'know_about_us'                => HowKnowAboutUs::all(),
            'trip'                         => $trip,
            'booking_persons'              => $personsData,
            'booking_data'                 => $bookingData,
            'initialRoomAssignments'       => $this->_step3Data($trip, $personsData),
            'all_room_categories_for_view' => $step4['allRoomCategoriesForView'],
            'all_hotels_for_dropdown'      => $step4['hotels'],
            'booking_hotels_data'          => $this->_step5Data($trip),
            'booking_trip_services_data'   => $this->_step6Data($trip),
            'all_room_types_for_view'      => $all_room_types_for_view,
            'services'                     => Service::all(),
            'isDraft'                      => $trip ? $trip->status === 'Draft' : true,
        ];
    }

    private function _step2Data($trip)
    {
        $personsData = collect();
        if ($trip && $trip->booking && $trip->booking->persons) {
            $personsData = $trip->booking->persons->map(function ($person) {
                return [
                    'id'                 => $person->id,
                    'encrypted_id'       => Crypt::encrypt($person->id),
                    'person_name'        => $person->person_name,
                    'person_dob'         => $person->person_dob,
                    'person_passport_no' => $person->person_passport_no,
                ];
            });
        }

        // Add booking-level data for nationality, state, and city
        $bookingData = [];
        if ($trip && $trip->booking) {
            $bookingData = [
                'nationality' => $trip->booking->nationality,
                'state_id'    => $trip->booking->state_id,
                'city_id'     => $trip->booking->city_id,
            ];
        }

        return [
            'persons' => $personsData,
            'booking' => $bookingData,
        ];
    }

    private function _step5Data($trip)
    {
        $bookingHotelsData = [];

        if ($trip && $trip->booking) {
            // Get current valid person IDs from the booking
            $currentPersonIds = $trip->booking->persons->pluck('id')->toArray();

            \Log::info('Step 5 - Current valid person IDs:', $currentPersonIds);

            $bookingHotels = BookingHotel::where('booking_id', $trip->booking->id)
                ->with(['hotel', 'rooms.persons.person', 'bookingHotelNotes'])
                ->get();

            $bookingHotelsData = $bookingHotels->map(function ($bookingHotel) use ($currentPersonIds) {
                $rooms = $bookingHotel->rooms->map(function ($room) use ($currentPersonIds) {
                    // Filter persons to only include those that still exist in the booking
                    $allPersonIds = $room->persons->pluck('person_id')->toArray();
                    $validPersons = $room->persons->filter(function ($person) use ($currentPersonIds) {
                        return in_array($person->person_id, $currentPersonIds);
                    });

                    // Log if any persons were filtered out
                    if (count($allPersonIds) > count($validPersons)) {
                        $filteredOutIds = array_diff($allPersonIds, $validPersons->pluck('person_id')->toArray());
                        \Log::info("Step 5 - Filtered out missing persons from room {$room->id}:", $filteredOutIds);
                    }

                    return [
                        'id'               => $room->id,
                        'hotel_name'       => $room->hotel_name,
                        'room_category_id' => $room->room_category_id,
                        'room_type_id'     => $room->room_type_id,
                        'persons'          => $validPersons->pluck('person_id')->toArray(),
                    ];
                })->toArray();

                // Separate regular rooms from custom rooms
                $regularRooms = $bookingHotel->rooms->where('is_custom', false);
                $customRooms  = $bookingHotel->rooms->where('is_custom', true);

                // Transform regular rooms to room_configurations format for Step 7 compatibility
                $roomConfigurations = $regularRooms->map(function ($room) use ($currentPersonIds) {
                    // Filter persons to only include those that still exist in the booking
                    $validPersons = $room->persons->filter(function ($person) use ($currentPersonIds) {
                        return in_array($person->person_id, $currentPersonIds);
                    });

                    return [
                        'persons_encrypted_ids' => $validPersons->map(function ($person) {
                            return Crypt::encrypt($person->person_id);
                        })->toArray(),
                        'persons_ids'           => $validPersons->map(function ($person) {
                            return $person->person_id;
                        })->toArray(),
                        'persons_summary_info'  => $validPersons->map(function ($person) {
                            return [
                                'name' => $person->person->person_name ?? 'Unknown',
                            ];
                        })->toArray(),

                        'category_id'           => $room->room_category_id ? Crypt::encrypt($room->room_category_id) : null,
                        'type_id'               => $room->room_type_id ? Crypt::encrypt($room->room_type_id) : null,
                        'base_price'            => $room->base_price,
                        'extra_charges'         => $room->extra_charges,
                        'special_discount'      => $room->special_discount,
                        'total_price'           => $room->total_price,
                    ];
                })->toArray();

                // Transform custom rooms to custom_room_configurations format
                $customRoomConfigurations = $customRooms->map(function ($room) use ($currentPersonIds) {
                    // Filter persons to only include those that still exist in the booking
                    $validPersons = $room->persons->filter(function ($person) use ($currentPersonIds) {
                        return in_array($person->person_id, $currentPersonIds);
                    });

                    return [
                        'persons_encrypted_ids' => $validPersons->map(function ($person) {
                            return Crypt::encrypt($person->person_id);
                        })->toArray(),
                        'persons_ids'           => $validPersons->map(function ($person) {
                            return $person->person_id;
                        })->toArray(),

                        'category_id'           => $room->room_category_id ? Crypt::encrypt($room->room_category_id) : null,
                        'type_id'               => $room->room_type_id ? Crypt::encrypt($room->room_type_id) : null,
                        'base_price'            => $room->base_price,
                        'extra_charges'         => $room->extra_charges,
                        'special_discount'      => $room->special_discount,
                        'total_price'           => $room->total_price,
                    ];
                })->toArray();
                $hotelCategories = RoomCategory::whereHas('hotels', function ($query) use ($bookingHotel) {
                    $query->where('hotels.id', $bookingHotel->hotel_id);
                })->get()->toArray();

                $hotelCategories = array_map(function ($category) {
                    return [
                        'id'           => $category['id'],
                        'encrypted_id' => Crypt::encrypt($category['id']),
                        'name'         => $category['name'],
                    ];
                }, $hotelCategories);

                // Add hotelCategories to the room configurations
                foreach ($roomConfigurations as &$config) {
                    $config['hotel_categories'] = $hotelCategories;
                }

                // Add hotelCategories to the custom room configurations
                foreach ($customRoomConfigurations as &$config) {
                    $config['hotel_categories'] = $hotelCategories;
                }

                return [
                    'id'                         => $bookingHotel->id,
                    'hotel_id'                   => $bookingHotel->hotel_id,
                    'hotel_name'                 => $bookingHotel->hotel->name ?? 'Unknown Hotel',
                    'hotel_name_for_display'     => $bookingHotel->hotel->name ?? 'Unknown Hotel',
                    'check_in_date'              => $bookingHotel->check_in_date,
                    'check_out_date'             => $bookingHotel->check_out_date,
                    'extra_charges'              => $bookingHotel->extra_charges,
                    'special_discount'           => $bookingHotel->special_discount,
                    'extra_charges_comments'     => $bookingHotel->extra_charges_comments,
                    'special_discount_comments'  => $bookingHotel->special_discount_comments,
                    'override_rooming_list'      => $bookingHotel->override_rooming_list,
                    'notes'                      => $bookingHotel->bookingHotelNotes->pluck('notes')->toArray(),
                    'rooms'                      => $rooms,
                    'room_configurations'        => $roomConfigurations,
                    'custom_room_configurations' => $customRoomConfigurations,
                ];
            })->toArray();
        }
        // dd($bookingHotelsData);
        return $bookingHotelsData;
    }

    private function _step3Data($trip, $personsData)
    {
        $initialRoomAssignments = [];

        if ($trip && $trip->booking && $trip->booking->personRooms && $trip->booking->personRooms->isNotEmpty()) {
            $groupedAssignments = $trip->booking->personRooms->groupBy(function ($item) {
                $typeIdKey = $item->booking_room_type_id ?? 'type_null';
                return $typeIdKey . '_' . $item->booking_id;
            });

            foreach ($groupedAssignments as $assignmentsInGroup) {
                if ($assignmentsInGroup->isEmpty()) {
                    continue;
                }

                $firstAssignmentInGroup = $assignmentsInGroup->first();

                $rawPersonIdsInThisSpecificRoom = $assignmentsInGroup
                    ->map(function ($assignment) {
                        if ($assignment->person) {
                            return optional($assignment->person)->id;
                        }
                        return null;
                    })
                    ->filter()
                    ->all();

                $allPersonsWithSelectionStatus = $personsData
                    ->map(function ($personFromList) use ($rawPersonIdsInThisSpecificRoom) {
                        $isSelected = in_array($personFromList['id'], $rawPersonIdsInThisSpecificRoom);
                        return array_merge($personFromList, ['is_selected' => $isSelected]);
                    })
                    ->all();

                $assignedRoomTypeDetails = null;
                if ($firstAssignmentInGroup->roomType) {
                    $assignedRoomTypeDetails = [
                        'id'     => Crypt::encrypt($firstAssignmentInGroup->roomType->id),
                        'name'   => $firstAssignmentInGroup->roomType->name,
                        'raw_id' => $firstAssignmentInGroup->roomType->id,
                    ];
                }

                if ($assignedRoomTypeDetails) {
                    $selectedPersonsSummary = collect($allPersonsWithSelectionStatus)
                        ->where('is_selected', true)
                        ->map(function ($p) {
                            return ['id' => $p['encrypted_id'], 'name' => $p['person_name']];
                        })
                        ->values()
                        ->all();

                    $assignmentData = [
                        'persons_summary_info'              => $selectedPersonsSummary,
                        'persons'                           => $selectedPersonsSummary,
                        'roomType'                          => $assignedRoomTypeDetails,
                        'all_persons_with_selection_status' => $allPersonsWithSelectionStatus,
                        'assigned_raw_room_type_id'         => $firstAssignmentInGroup->booking_room_type_id,
                    ];

                    $initialRoomAssignments[] = $assignmentData;
                }
            }
        }
        return $initialRoomAssignments;
    }

    private function _step4Data($trip)
    {
        $allRoomCategories = RoomCategory::orderBy('name')->get();

        $allRoomCategoriesForView = $allRoomCategories->map(function ($category) {
            return [
                'id'           => $category->id,
                'encrypted_id' => Crypt::encrypt($category->id),
                'name'         => $category->name,
            ];
        });

        $selectedRoomCategoryIdsForFilter = [];
        if ($trip && $trip->booking) {
            $selectedRoomCategoryIdsForFilter = TripBookingPersonRoom::where('booking_id', $trip->booking->id)->whereNotNull('booking_room_category_id')->distinct()->pluck('booking_room_category_id')->filter()->all();
        }

        $hotelQuery = Hotel::query()->where('status', 'Active');

        if (! empty($selectedRoomCategoryIdsForFilter)) {
            $hotelQuery->whereHas('hotelRooms', function ($query) use ($selectedRoomCategoryIdsForFilter) {
                $query->whereIn('room_category_id', $selectedRoomCategoryIdsForFilter);
            });
        }

        $hotels = $hotelQuery->select('id', 'name')->orderBy('name')->get();

        return $data = [
            'allRoomCategoriesForView' => $allRoomCategoriesForView,
            'hotels'                   => $hotels,
        ];
    }

    private function _handleStep5(Request $request): array
    {
        try {

            // Start database transaction
            DB::beginTransaction();

            $tripId    = is_numeric($request->trip_id) ? $request->trip_id : Crypt::decrypt($request->trip_id);
            $bookingId = is_numeric($request->booking_id) ? $request->booking_id : Crypt::decrypt($request->booking_id);

            $booking = Booking::with('persons')->findOrFail($bookingId);
            if ($booking->trip_id != $tripId) {
                throw new \Exception('Booking does not belong to the specified trip.');
            }

            // Get hotel data from individual fields
            $hotelIds                = $request->hotel_id ?? [];
            $checkInDates            = $request->hotel_check_in_date ?? [];
            $checkOutDates           = $request->hotel_check_out_date ?? [];
            $extraCharges            = $request->hotel_extra_charges ?? [];
            $specialDiscounts        = $request->hotel_special_discount ?? [];
            $extraChargesComments    = $request->hotel_extra_charges_comments ?? [];
            $specialDiscountComments = $request->hotel_special_discount_comments ?? [];
            $hotelNotes              = $request->hotel_specific_notes ?? [];
            $overrideRoomingList     = $request->override_rooming_list ?? [];

            // Debug: Log received data
            \Log::info('Step 5 Received Data:', [
                'hotel_id'              => $hotelIds,
                'hotel_check_in_date'   => $checkInDates,
                'hotel_check_out_date'  => $checkOutDates,
                'hotel_room_categories' => $request->hotel_room_categories ?? 'not provided',
                'hotel_room_types'      => $request->hotel_room_types ?? 'not provided',
                'hotel_room_persons'    => $request->hotel_room_persons ?? 'not provided',
                'custom_room_types'     => $request->custom_room_types ?? 'not provided',
                'custom_room_persons'   => $request->custom_room_persons ?? 'not provided',
                'all_request_keys'      => $request->keys($request->all()),
                'all_request_values'    => $request->all(),
            ]);

            // if (empty($hotelIds)) {

            //     return [
            //         'success' => false,
            //         'message' => 'No hotel data provided',
            //     ];
            // }

            // Delete existing Step 5 data for this booking to avoid duplicates
            $existingBookingHotels = BookingHotel::where('booking_id', $bookingId)->get();
            foreach ($existingBookingHotels as $existingHotel) {
                // Delete related data first
                $existingHotel->rooms()->delete();
                $existingHotel->bookingHotelNotes()->delete();
                // Delete the hotel record
                $existingHotel->delete();
            }

            // Process each hotel
            foreach ($hotelIds as $index => $hotelId) {
                // Create new hotel assignment
                $bookingHotel = BookingHotel::create([
                    'booking_id'                => $bookingId,
                    'hotel_id'                  => $hotelId,
                    'check_in_date'             => $checkInDates[$index] ?? null,
                    'check_out_date'            => $checkOutDates[$index] ?? null,
                    'extra_charges'             => $extraCharges[$index] ?? 0,
                    'special_discount'          => $specialDiscounts[$index] ?? 0,
                    'extra_charges_comments'    => $extraChargesComments[$index] ?? '',
                    'special_discount_comments' => $specialDiscountComments[$index] ?? '',
                    'override_rooming_list'     => isset($overrideRoomingList[$index]) ? (bool) $overrideRoomingList[$index] : false,
                ]);

                // Process regular room configurations (from Step 4) - now hotel-specific
                $hotelRoomCategories = $request->hotel_room_categories[$index] ?? [];
                $hotelRoomTypes      = $request->hotel_room_types[$index] ?? [];
                $hotelRoomPersons    = $request->hotel_room_persons[$index] ?? [];

                \Log::info("Processing hotel-specific room configurations for hotel {$index}:", [
                    'hotelRoomCategories' => $hotelRoomCategories,
                    'hotelRoomTypes'      => $hotelRoomTypes,
                    'hotelRoomPersons'    => $hotelRoomPersons,
                ]);

                foreach ($hotelRoomCategories as $roomIndex => $roomCategoryArray) {
                    // Handle nested array structure - get the first element
                    $roomCategoryId = is_array($roomCategoryArray) ? ($roomCategoryArray[0] ?? null) : $roomCategoryArray;
                    $roomTypeId     = isset($hotelRoomTypes[$roomIndex]) ?
                    (is_array($hotelRoomTypes[$roomIndex]) ? ($hotelRoomTypes[$roomIndex][0] ?? null) : $hotelRoomTypes[$roomIndex]) : null;

                    if (! empty($roomCategoryId) && ! empty($roomTypeId)) {
                        // Get room-level pricing data
                        $roomBasePrice       = $request->hotel_room_base_price[$index][$roomIndex] ?? 0;
                        $roomExtraCharges    = $request->hotel_room_extra_charges[$index][$roomIndex] ?? 0;
                        $roomSpecialDiscount = $request->hotel_room_special_discount[$index][$roomIndex] ?? 0;
                        $roomTotalPrice      = $request->hotel_room_total_price[$index][$roomIndex] ?? 0;

                        $bookingHotelRoom = BookingHotelRoom::create([
                            'booking_hotel_id' => $bookingHotel->id,
                            'hotel_name'       => 'Hotel Room',
                            'room_category_id' => Crypt::decrypt($roomCategoryId),
                            'room_type_id'     => Crypt::decrypt($roomTypeId),
                            'is_custom'        => false, // Regular room from Step 4
                            'base_price'       => $roomBasePrice,
                            'extra_charges'    => $roomExtraCharges,
                            'special_discount' => $roomSpecialDiscount,
                            'total_price'      => $roomTotalPrice,
                        ]);

                        // Create room persons
                        \Log::info("Processing hotel-specific room persons for hotel {$index}, room {$roomIndex}:", [
                            'hotelRoomPersons'         => $hotelRoomPersons,
                            'roomIndex'                => $roomIndex,
                            'hotelRoomPersonsForIndex' => $hotelRoomPersons[$roomIndex] ?? 'not set',
                        ]);

                        if (isset($hotelRoomPersons[$roomIndex]) && is_array($hotelRoomPersons[$roomIndex])) {
                            foreach ($hotelRoomPersons[$roomIndex] as $personId) {
                                \Log::info("Creating person for room {$roomIndex}:", ['personId' => $personId]);
                                BookingHotelRoomPerson::create([
                                    'booking_hotel_room_id' => $bookingHotelRoom->id,
                                    'person_id'             => Crypt::decrypt($personId),
                                ]);
                            }
                        }
                    }
                }

                // Process custom room configurations (override mode)
                $customRoomTypes      = $request->custom_room_types["hotel-block-{$index}"] ?? [];
                $customRoomCategories = $request->custom_room_categories["hotel-block-{$index}"] ?? [];
                $customRoomPersons    = $request->custom_room_persons["hotel-block-{$index}"] ?? [];

                foreach ($customRoomTypes as $roomIndex => $roomTypeArray) {
                    // Handle nested array structure - get the first element
                    $roomTypeId     = is_array($roomTypeArray) ? ($roomTypeArray[0] ?? null) : $roomTypeArray;
                    $roomCategoryId = isset($customRoomCategories[$roomIndex]) ?
                    (is_array($customRoomCategories[$roomIndex]) ? ($customRoomCategories[$roomIndex][0] ?? null) : $customRoomCategories[$roomIndex]) : null;

                    if (! empty($roomTypeId) && ! empty($roomCategoryId)) {
                        // Get custom room-level pricing data
                        $customRoomBasePrice       = $request->custom_room_base_price["hotel-block-{$index}"][$roomIndex] ?? 0;
                        $customRoomExtraCharges    = $request->custom_room_extra_charges["hotel-block-{$index}"][$roomIndex] ?? 0;
                        $customRoomSpecialDiscount = $request->custom_room_special_discount["hotel-block-{$index}"][$roomIndex] ?? 0;
                        $customRoomTotalPrice      = $request->custom_room_total_price["hotel-block-{$index}"][$roomIndex] ?? 0;

                        $bookingHotelRoom = BookingHotelRoom::create([
                            'booking_hotel_id' => $bookingHotel->id,
                            'hotel_name'       => 'Custom Hotel Room',
                            'room_category_id' => Crypt::decrypt($roomCategoryId),
                            'room_type_id'     => Crypt::decrypt($roomTypeId),
                            'is_custom'        => true, // Custom room from override
                            'base_price'       => $customRoomBasePrice,
                            'extra_charges'    => $customRoomExtraCharges,
                            'special_discount' => $customRoomSpecialDiscount,
                            'total_price'      => $customRoomTotalPrice,
                        ]);

                        // Create room persons
                        \Log::info("Processing custom room persons for hotel {$index}, room {$roomIndex}:", [
                            'customRoomPersons'         => $customRoomPersons,
                            'roomIndex'                 => $roomIndex,
                            'customRoomPersonsForIndex' => $customRoomPersons[$roomIndex] ?? 'not set',
                        ]);

                        if (isset($customRoomPersons[$roomIndex]) && is_array($customRoomPersons[$roomIndex])) {
                            foreach ($customRoomPersons[$roomIndex] as $personId) {
                                \Log::info("Creating custom person for room {$roomIndex}:", ['personId' => $personId]);
                                BookingHotelRoomPerson::create([
                                    'booking_hotel_room_id' => $bookingHotelRoom->id,
                                    'person_id'             => Crypt::decrypt($personId),
                                ]);
                            }
                        }
                    }
                }

                // Process hotel notes
                if (isset($hotelNotes[$index]) && is_array($hotelNotes[$index])) {
                    foreach ($hotelNotes[$index] as $note) {
                        if (! empty(trim($note))) {
                            BookingHotelNote::create([
                                'booking_id'       => $bookingId,
                                'booking_hotel_id' => $bookingHotel->id,
                                'notes'            => trim($note),
                            ]);
                        }
                    }
                }
            }

            // Commit the transaction
            DB::commit();

            return [
                'success'      => true,
                'message'      => 'Step 5 data saved successfully',
                'step'         => (int) $request->step,
                'redirect_url' => route('admin.bookings.edit', [
                    'id'   => $request->trip_id,
                    'step' => 6,
                ]),
            ];

        } catch (\Exception $e) {
            // Rollback the transaction on error
            DB::rollBack();
            Log::error('Step 5 Save Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error saving Step 5: ' . $e->getMessage(),
            ];
        }
    }
    public function getServiceCapacity(Request $request, $serviceId)
    {
        try {
            $decryptedServiceId = Crypt::decrypt($serviceId);
            $service            = Service::with('details')->find($decryptedServiceId);

            if (! $service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found',
                ], 404);
            }

            $maxCapacity = 0;
            if ($service->details && $service->details->count() > 0) {
                $maxCapacity = $service->details->first()->max_capacity ?? 0;
            }

            return response()->json([
                'success'      => true,
                'max_capacity' => $maxCapacity,
                'service_name' => $service->service_name,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching service capacity: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getRoomPrice(Request $request)
    {

        $decryptedRoomTypeId     = Crypt::decrypt($request->room_type_id);
        $decryptedRoomCategoryId = Crypt::decrypt($request->room_category_id);
        try {
            $request->validate([
                'hotel_id'         => 'required|integer',
                'room_type_id'     => 'required',
                'room_category_id' => 'required',
                'check_in_date'    => 'nullable|date',
                'check_out_date'   => 'nullable|date',
            ]);

            $hotelId        = $request->hotel_id;
            $roomTypeId     = $decryptedRoomTypeId;
            $roomCategoryId = $decryptedRoomCategoryId;
            $checkInDate    = $request->check_in_date;
            $checkOutDate   = $request->check_out_date;

            // Get base price from hotel_rooms table with period consideration
            $query = HotelRoom::where('hotel_id', $hotelId)
                ->where('room_type_id', $roomTypeId)
                ->where('room_category_id', $roomCategoryId);

            // If dates are provided, try to find period-specific pricing first
            if ($checkInDate && $checkOutDate) {
                // First, try to find a room configuration for the specific period
                $hotelRoom = $query->whereHas('hotelPeriod', function ($q) use ($checkInDate, $checkOutDate) {
                    $q->where('from', '<=', $checkInDate)
                        ->where('to', '>=', $checkOutDate);
                })->first();

                // If no period-specific room found, get the general room configuration
                if (! $hotelRoom) {
                    $hotelRoom = $query->whereNull('hotel_period_id')->first();
                }
            } else {
                // If no dates provided, get the general room configuration
                $hotelRoom = $query->whereNull('hotel_period_id')->first();
            }

            if (! $hotelRoom) {
                return response()->json([
                    'success' => false,
                    'message' => 'Room configuration not found for the selected hotel, room type, and category combination',
                ], 404);
            }

            $basePrice        = (float) ($hotelRoom->price ?? 0);
            $extra            = (float) ($hotelRoom->extra ?? 0);
            $discountType     = $hotelRoom->discount_type ?? 'Percentage';
            $isPeriodSpecific = $hotelRoom->hotel_period_id ? true : false;

            // Calculate final price based on discount type
            $finalPrice = $basePrice;

            if ($discountType === 'Dollars') {
                // Extra is a fixed dollar amount
                $finalPrice = $basePrice + $extra;
            } elseif ($discountType === 'Percentage') {
                // Extra is a percentage of base price
                $finalPrice = $basePrice + ($basePrice * $extra / 100);
            }

            return response()->json([
                'success'            => true,
                'price'              => number_format($finalPrice, 2, '.', ''),
                'base_price'         => number_format($basePrice, 2, '.', ''),
                'extra'              => number_format($extra, 2, '.', ''),
                'discount_type'      => $discountType,
                'is_period_specific' => $isPeriodSpecific,
                'period_id'          => $hotelRoom->hotel_period_id,
            ]);

        } catch (\Exception $e) {
            Log::error('Get Room Price Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching room price: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getSavedRoomingList(Request $request)
    {
        try {
            $tripId    = Crypt::decrypt($request->trip_id);
            $bookingId = Crypt::decrypt($request->booking_id);
            // dd($tripId, $bookingId);

            $roomingListData = TripBookingPersonRoom::where('booking_id', $bookingId)
                ->where('trip_id', $tripId)
                ->with(['person', 'roomType', 'roomCategory'])
                ->get()
                ->map(function ($assignment) {
                    return [
                        'person_id'          => $assignment->booking_person_id,
                        'person_name'        => $assignment->person->person_name ?? 'Unknown',
                        'room_type_id'       => $assignment->booking_room_type_id,
                        'room_type_name'     => $assignment->roomType->name ?? 'Unknown',
                        'room_category_id'   => $assignment->booking_room_category_id,
                        'room_category_name' => $assignment->roomCategory->name ?? 'Unknown',
                    ];
                });

            return response()->json([
                'success' => true,
                'data'    => $roomingListData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get rooming list data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get hotel's available room categories and types
     */
    public function getHotelRoomInfo(Request $request)
    {
        try {
            $hotelId = is_numeric($request->hotel_id) ? $request->hotel_id : Crypt::decrypt($request->hotel_id);

            $hotel = Hotel::with(['roomCategoryTypes.roomCategory', 'roomCategoryTypes.roomType'])
                ->findOrFail($hotelId);

            $availableRooms = $hotel->roomCategoryTypes->map(function ($categoryType) {
                return [
                    'room_category_id'           => $categoryType->room_category_id,
                    'room_encrypted_category_id' => Crypt::encrypt($categoryType->room_category_id),
                    'room_category_name'         => $categoryType->roomCategory->name ?? 'Unknown',
                    'room_type_id'               => $categoryType->room_type_id,
                    'room_type_name'             => $categoryType->roomType->name ?? 'Unknown',
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $availableRooms,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get hotel room info: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify if room type and category belong to the hotel
     */
    public function verifyHotelRoom(Request $request)
    {
        try {
            $hotelId        = is_numeric($request->hotel_id) ? $request->hotel_id : Crypt::decrypt($request->hotel_id);
            $roomTypeId     = Crypt::decrypt($request->room_type_id);
            $roomCategoryId = Crypt::decrypt($request->room_category_id);

            // Check if the room type and category combination exists for this hotel
            $roomExists = \DB::table('hotel_room_category_types')
                ->where('hotel_id', $hotelId)
                ->where('room_type_id', $roomTypeId)
                ->where('room_category_id', $roomCategoryId)
                ->exists();

            return response()->json([
                'success'     => true,
                'room_exists' => $roomExists,
                'message'     => $roomExists ? 'Room combination is valid for this hotel' : 'Room combination does not belong to this hotel',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify room: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get auto-assignment matches for a hotel
     */
    public function getAutoAssignmentMatches(Request $request)
    {
        try {
            $tripId    = Crypt::decrypt($request->trip_id);
            $bookingId = Crypt::decrypt($request->booking_id);
            $hotelId   = $request->hotel_id; // hotel_id is not encrypted, it's a raw ID

            // Debug: Log the decrypted values
            Log::info('Auto-assignment debug:', [
                'trip_id'    => $tripId,
                'booking_id' => $bookingId,
                'hotel_id'   => $hotelId,
            ]);

            // Get saved rooming list data
            $roomingListData = TripBookingPersonRoom::where('booking_id', $bookingId)
                ->where('trip_id', $tripId)
                ->with(['person', 'roomType', 'roomCategory'])
                ->get();

            // Get hotel's available rooms
            $hotel = Hotel::with(['roomCategoryTypes.roomCategory', 'roomCategoryTypes.roomType'])
                ->findOrFail($hotelId);

            $availableRooms = $hotel->roomCategoryTypes->keyBy(function ($item) {
                return $item->room_category_id . '_' . $item->room_type_id;
            });

            $matches   = [];
            $unmatched = [];

            foreach ($roomingListData as $assignment) {
                $key = $assignment->booking_room_category_id . '_' . $assignment->booking_room_type_id;

                if ($availableRooms->has($key)) {
                    // Exact match found
                    $matches[] = [
                        'person_id'          => $assignment->booking_person_id,
                        'person_name'        => $assignment->person->person_name ?? 'Unknown',
                        'room_category_id'   => $assignment->booking_room_category_id,
                        'room_category_name' => $assignment->roomCategory->name ?? 'Unknown',
                        'room_type_id'       => $assignment->booking_room_type_id,
                        'room_type_name'     => $assignment->roomType->name ?? 'Unknown',
                        'match_type'         => 'exact',
                        'auto_assigned'      => true,
                    ];
                } else {
                    // No match found - needs manual assignment
                    $unmatched[] = [
                        'person_id'          => $assignment->booking_person_id,
                        'person_name'        => $assignment->person->person_name ?? 'Unknown',
                        'room_category_id'   => $assignment->booking_room_category_id,
                        'room_category_name' => $assignment->roomCategory->name ?? 'Unknown',
                        'room_type_id'       => $assignment->booking_room_type_id,
                        'room_type_name'     => $assignment->roomType->name ?? 'Unknown',
                        'match_type'         => 'none',
                        'auto_assigned'      => false,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data'    => [
                    'matches'         => $matches,
                    'unmatched'       => $unmatched,
                    'available_rooms' => $availableRooms->values(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get auto-assignment matches: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function edit(Request $request, $id)
    {
        $trip = Trip::findOrFail(Crypt::decrypt($id));
        // dd($trip);
        return view('admin.bookings.edit', $this->_formData($trip));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            /*switch ($request->step) {
                case 1:
                    if ($request->step == 1) {
                        $request->validate([
                            'trip_name' => 'required|string|max:255',
                            'no_of_persons' => 'required|integer|min:1',
                        ]);
                    }
                    $responseData = $this->_handleStep1($request);
                    DB::commit();
                    return response()->json($responseData);

                case 2:
                    $request->validate([
                        'tour_operator_id' => 'required_if:tour_operator,1',
                        'contact_name' => 'required',
                        'contact_email' => 'required|email',
                        'nationality_id' => 'required',
                        'state_id' => 'nullable',
                        'city_id' => 'required',
                        'person_name.*' => 'required',
                        'person_passport_no.*' => 'required',
                    ]);
                    $responseData = $this->_handleStep2($request);
                    DB::commit();
                    return response()->json($responseData);

                case 3:
                    $request->validate([
                        'trip_start_date' => 'required',
                        'trip_end_date' => 'required',
                        'first_contact_date' => 'required',
                        'trip_confirmation_date' => 'required',
                        'itinerary_id' => 'required',
                        'how_did_you_hear' => 'required',
                        'staff_member_id' => 'required',
                        'notes' => 'required',
                        'stats' => 'required',
                        'customer_notes' => 'required',
                        'payment_date.*' => 'required',
                        'payment_amount_received.*' => 'required',
                        'payment_bank_name.*' => 'required',
                        'payment_account_no.*' => 'required',
                    ]);
                    $responseData = $this->_handleStep3($request);
                    DB::commit();
                    return response()->json($responseData);
                case 4:
                    $request->validate(
                        [
                            'trip_id' => 'required|string',
                            'booking_id' => 'required|string',
                            'room_persons' => 'present|array',
                            'room_persons.*' => 'nullable|array',
                            'room_persons.*.*' => 'required_with:room_persons.*|string',
                            'room_types' => 'present|array',
                            'room_types.*' => 'required_with:room_persons.*|string',
                        ],
                        [
                            'room_types.*.required_with' => 'A room type is required if persons are assigned to it.',
                            'room_persons.*.*.required_with' => 'Person selection is invalid.',
                        ],
                    );

                    $responseData = $this->_handleStep4($request);
                    DB::commit();
                    return response()->json($responseData);
                    break;
                case 5:
                    $request->validate(
                        [
                            'trip_id' => 'required|string',
                            'booking_id' => 'required|string',
                            'hotel_id' => 'required|array',
                            'hotel_id.*' => 'required|string',
                            'hotel_manual_name' => 'nullable|array',
                            'hotel_manual_name.*' => 'nullable|array',
                            'hotel_manual_name.*.0' => 'nullable|string|max:255',
                            'hotel_check_in_date' => 'required|array',
                            'hotel_check_in_date.*' => 'required|date',
                            'hotel_check_out_date' => 'required|array',
                            'hotel_check_out_date.*' => 'required|date|after_or_equal:hotel_check_in_date.*',
                            'hotel_extra_charges' => 'nullable|array',
                            'hotel_extra_charges.*' => 'nullable|numeric|min:0',
                            'hotel_special_discount' => 'nullable|array',
                            'hotel_special_discount.*' => 'nullable|numeric|min:0',
                            'hotel_extra_charges_comments' => 'nullable|array',
                            'hotel_extra_charges_comments.*' => 'nullable|string|max:1000',
                            'hotel_special_discount_comments' => 'nullable|array',
                            'hotel_special_discount_comments.*' => 'nullable|string|max:1000',
                            'hotel_room_categories' => 'nullable|array',
                            'hotel_room_categories.*' => 'nullable|string',
                            'room_types' => 'nullable|array',
                            'room_types.*' => 'nullable|string',
                            'room_persons' => 'nullable|array',
                            'room_persons.*' => 'nullable|array',
                            'hotel_specific_notes' => 'nullable|array',
                            'hotel_specific_notes.*' => 'nullable|array',
                            'hotel_specific_notes.*.*' => 'nullable|string|max:1000',
                        ],
                        [
                            'step.required' => 'Invalid step provided.',
                            'step.in' => 'Invalid step provided.',
                            'trip_id.required' => 'Trip identifier is missing.',
                            'booking_id.required' => 'Booking identifier is missing.',
                            'hotel_id.required' => 'Hotel selection data is missing.',
                            'hotel_id.*.required' => 'A hotel selection is required for each hotel block.',
                            'hotel_manual_name.*.0.string' => 'The manual hotel name must be text.',
                            'hotel_manual_name.*.0.max' => 'The manual hotel name cannot exceed :max characters.',
                            'hotel_check_in_date.required' => 'Check-in date data is missing.',
                            'hotel_check_in_date.*.required' => 'A check-in date is required for each hotel block.',
                            'hotel_check_in_date.*.date' => 'Each check-in date must be a valid date format.',
                            'hotel_check_out_date.required' => 'Check-out date data is missing.',
                            'hotel_check_out_date.*.required' => 'A check-out date is required for each hotel block.',
                            'hotel_check_out_date.*.date' => 'Each check-out date must be a valid date format.',
                            'hotel_check_out_date.*.after_or_equal' => 'The check-out date must be on or after the check-in date for each hotel block.',
                            'hotel_extra_charges.*.numeric' => 'Extra charges must be a number.',
                            'hotel_extra_charges.*.min' => 'Extra charges cannot be negative.',
                            'hotel_special_discount.*.numeric' => 'Special discount must be a number.',
                            'hotel_special_discount.*.min' => 'Special discount cannot be negative.',
                            'hotel_extra_charges_comments.*.string' => 'Extra charges comments must be text.',
                            'hotel_extra_charges_comments.*.max' => 'Extra charges comments cannot exceed :max characters.',
                            'hotel_special_discount_comments.*.string' => 'Special discount comments must be text.',
                            'hotel_special_discount_comments.*.max' => 'Special discount comments cannot exceed :max characters.',
                            'hotel_room_categories.*.string' => 'Invalid room category selection.',
                            'room_types.*.string' => 'Invalid room type selection.',
                            'room_persons.*.array' => 'Invalid person selection.',
                            'hotel_specific_notes.*.*.string' => 'Hotel specific notes must be text.',
                            'hotel_specific_notes.*.*.max' => 'Hotel specific notes cannot exceed :max characters.',
                        ],
                    );

                    $responseData = $this->_handleStep5($request);
                    DB::commit();
                    return response()->json($responseData);
                    break;
                case 6:
                    $request->validate([
                        'service_start_date' => 'required|array',
                        'service_start_date.*' => 'required|date',
                        'service_number_of_person' => 'nullable|array',
                        'service_number_of_person.*' => 'nullable|integer|min:0',
                        'service_destination' => 'nullable|array',
                        'service_destination.*' => 'nullable|string|max:255',
                        'service_participant_ids' => 'nullable|array',
                        'service_participant_ids.*' => 'nullable|array',
                        'service_participant_ids.*.*' => 'nullable|string',
                        'service_id' => 'required|array',
                        'service_id.*' => 'required|string',
                        'service_time' => 'nullable|array',
                        'service_time.*' => 'nullable|string|max:255',
                        'service_supplier_id' => 'nullable|array',
                        'service_supplier_id.*' => 'nullable|string',
                        'service_price' => 'nullable|array',
                        'service_price.*' => 'nullable|numeric|min:0',
                        'service_extra_charges' => 'nullable|array',
                        'service_extra_charges.*' => 'nullable|numeric|min:0',
                        'service_special_discount' => 'nullable|array',
                        'service_special_discount.*' => 'nullable|numeric|min:0',
                        'service_extra_charges_comments' => 'nullable|array',
                        'service_extra_charges_comments.*' => 'nullable|string|max:1000',
                        'service_special_discount_comments' => 'nullable|array',
                        'service_special_discount_comments.*' => 'nullable|string|max:1000',
                        'service_general_notes' => 'nullable|array',
                        'service_general_notes.*' => 'nullable|array',
                        'service_general_notes.*.*' => 'nullable|string|max:1000',
                        'service_provider_notes_specific' => 'nullable|array',
                        'service_provider_notes_specific.*' => 'nullable|array',
                        'service_provider_notes_specific.*.*' => 'nullable|string|max:1000',
                        'trip_id' => 'required|string',
                        'booking_id' => 'required|string',
                    ]);
                    $responseData = $this->_handleStep6($request);
                    DB::commit();
                    return response()->json($responseData);
                    break;
                default:
                    return response()->json(['success' => false, 'message' => 'Invalid data provided.'], 400);
            }*/
            switch ($request->step) {
                case 1:
                    $request->validate([
                        'trip_name'     => 'required|string|max:255',
                        'no_of_persons' => 'required|integer|min:1',
                    ]);
                    $responseData = $this->_handleStep1($request);
                    DB::commit();
                    return response()->json($responseData);

                case 2:
                    $request->validate([
                        'tour_operator_id'     => 'nullable|required_if:tour_operator,1',
                        'contact_name'         => 'nullable|string|max:255',
                        'contact_email'        => 'nullable|email',
                        'nationality_id'       => 'nullable|string',
                        'state_id'             => 'nullable|string',
                        'city_id'              => 'nullable|string',
                        'person_name.*'        => 'required|string|max:255',
                        'person_passport_no.*' => 'nullable|string|max:50',
                    ]);
                    $responseData = $this->_handleStep2($request);
                    DB::commit();
                    return response()->json($responseData);

                case 3:
                    $request->validate([
                        'trip_start_date'           => 'nullable|date',
                        'trip_end_date'             => 'nullable|date|after_or_equal:trip_start_date',
                        'first_contact_date'        => 'nullable|date',
                        'trip_confirmation_date'    => 'nullable|date',
                        'itinerary_id'              => 'nullable',
                        'how_did_you_hear'          => 'nullable|string',
                        'staff_member_id'           => 'nullable',
                        'notes'                     => 'nullable|string',
                        'stats'                     => 'nullable|string',
                        'customer_notes'            => 'nullable|string',
                        'payment_date.*'            => 'nullable|date',
                        'payment_amount_received.*' => 'nullable|numeric|min:0',
                        'payment_bank_name.*'       => 'nullable|string|max:255',
                        'payment_account_no.*'      => 'nullable|string|max:50',
                    ]);
                    $responseData = $this->_handleStep3($request);
                    DB::commit();
                    return response()->json($responseData);

                case 4:
                    $request->validate([
                        'trip_id'          => 'nullable|string',
                        'booking_id'       => 'nullable|string',
                        'room_persons'     => 'nullable|array',
                        'room_persons.*'   => 'nullable|array',
                        'room_persons.*.*' => 'nullable|string',
                        'room_types'       => 'nullable|array',
                        'room_types.*'     => 'nullable|string',
                    ], [
                        'room_types.*.required_with' => 'A room type is required if persons are assigned to it.',
                        'room_persons.*.*.string'    => 'Person selection is invalid.',
                    ]);

                    $responseData = $this->_handleStep4($request);
                    DB::commit();
                    return response()->json($responseData);

                case 5:
                    $request->validate([
                        'trip_id'                           => 'nullable|string',
                        'booking_id'                        => 'nullable|string',
                        'booking_hotel_id'                  => 'nullable|array',
                        'booking_hotel_id.*'                => 'nullable|string',
                        'hotel_manual_name.*.0'             => 'nullable|string|max:255',
                        'hotel_check_in_date.*'             => 'nullable|date',
                        'hotel_check_out_date.*'            => 'nullable|date|after_or_equal:hotel_check_in_date.*',
                        'hotel_extra_charges.*'             => 'nullable|numeric|min:0',
                        'hotel_special_discount.*'          => 'nullable|numeric|min:0',
                        'hotel_extra_charges_comments.*'    => 'nullable|string|max:1000',
                        'hotel_special_discount_comments.*' => 'nullable|string|max:1000',
                        'hotel_room_category.*.*'           => 'nullable|string',
                        'hotel_room_type.*.*'               => 'nullable|string',
                        'hotel_specific_notes.*.*'          => 'nullable|string|max:1000',
                    ]);
                    $responseData = [
                        'success' => true,
                        'message' => 'Step 5 functionality will be implemented from scratch',
                        'step'    => (int) $request->step,
                    ];
                    DB::commit();
                    return response()->json($responseData);

                case 6:
                    $request->validate([
                        'trip_id'                             => 'nullable|string',
                        'booking_id'                          => 'nullable|string',
                        'service_start_date.*'                => 'nullable|date',
                        'service_number_of_person.*'          => 'nullable|integer|min:1',
                        'service_destination.*'               => 'nullable|string|max:255',
                        'service_participant_ids.*.*'         => 'nullable|string',
                        'service_id.*'                        => 'nullable|string',
                        'service_time.*'                      => 'nullable|string|max:255',
                        'service_supplier_id.*'               => 'nullable|string',
                        'service_price.*'                     => 'nullable|numeric|min:0',
                        'service_extra_charges.*'             => 'nullable|numeric|min:0',
                        'service_special_discount.*'          => 'nullable|numeric|min:0',
                        'service_extra_charges_comments.*'    => 'nullable|string|max:1000',
                        'service_special_discount_comments.*' => 'nullable|string|max:1000',
                        'service_general_notes.*.*'           => 'nullable|string|max:1000',
                        'service_provider_notes_specific.*.*' => 'nullable|string|max:1000',
                    ]);

                    // Custom validation for service capacity
                    $serviceIds      = $request->input('service_id', []);
                    $numberOfPersons = $request->input('service_number_of_person', []);

                    foreach ($serviceIds as $index => $serviceId) {
                        if (! empty($serviceId) && isset($numberOfPersons[$index])) {
                            try {
                                $decryptedServiceId = Crypt::decrypt($serviceId);
                                $service            = Service::with('details')->find($decryptedServiceId);

                                if ($service && $service->details && $service->details->count() > 0) {
                                    $maxCapacity      = $service->details->first()->max_capacity ?? 0;
                                    $requestedPersons = (int) $numberOfPersons[$index];

                                    if ($maxCapacity > 0 && $requestedPersons > $maxCapacity) {
                                        return response()->json([
                                            'success' => false,
                                            'message' => "Service '{$service->service_name}' has a maximum capacity of {$maxCapacity} guests, but {$requestedPersons} persons were requested.",
                                            'errors'                            => [
                                                "service_number_of_person.{$index}" => ["Number of persons exceeds service capacity"],
                                            ],
                                        ], 422);
                                    }
                                }
                            } catch (\Exception $e) {
                                // Skip validation if service ID is invalid
                                continue;
                            }
                        }
                    }

                    // Custom validation for comment fields based on charges/discounts
                    $extraCharges            = $request->input('service_extra_charges', []);
                    $specialDiscounts        = $request->input('service_special_discount', []);
                    $extraChargesComments    = $request->input('service_extra_charges_comments', []);
                    $specialDiscountComments = $request->input('service_special_discount_comments', []);

                    foreach ($extraCharges as $index => $charge) {
                        if (! empty($charge) && $charge > 0) {
                            if (empty($extraChargesComments[$index])) {
                                return response()->json([
                                    'success' => false,
                                    'message' => 'Extra Charges Comments is required when Extra Charges is filled.',
                                    'errors'  => ['service_extra_charges_comments.' . $index => ['Extra Charges Comments is required when Extra Charges is filled.']],
                                ], 422);
                            }
                        }
                    }

                    foreach ($specialDiscounts as $index => $discount) {
                        if (! empty($discount) && $discount > 0) {
                            if (empty($specialDiscountComments[$index])) {
                                return response()->json([
                                    'success' => false,
                                    'message' => 'Special Discount Comments is required when Special Discount is filled.',
                                    'errors'  => ['service_special_discount_comments.' . $index => ['Special Discount Comments is required when Special Discount is filled.']],
                                ], 422);
                            }
                        }
                    }

                    $responseData = $this->_handleStep6($request);
                    DB::commit();
                    return response()->json($responseData);

                case 7:
                    $responseData = $this->_handleStep7($request);
                    DB::commit();
                    return response()->json($responseData);

                default:
                    return response()->json(['success' => false, 'message' => 'Invalid data provided.'], 400);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking Store Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json(['success' => false, 'message' => 'An unexpected error occurred: ' . $e->getMessage()], 500);
        }
    }

    private function _step6Data($trip)
    {
        if (! $trip || ! $trip->booking) {
            return [];
        }

        $bookingServices = BookingService::with(['service', 'supplier.user', 'bookingServiceNotes', 'bookingServiceProviderNotes'])
            ->where('booking_id', $trip->booking->id)
            ->get();

        return $bookingServices->map(function ($bookingService, $index) {
            $participantIds = [];
            if ($bookingService->participants) {
                $rawParticipantIds = json_decode($bookingService->participants, true) ?? [];
                $participantIds    = array_map(function ($id) {
                    return $id;
                }, $rawParticipantIds);
            }

            $generalNotes = $bookingService->bookingServiceNotes->map(function ($note) {
                return ['text' => $note->notes];
            })->toArray();

            $providerNotes = $bookingService->bookingServiceProviderNotes->map(function ($note) {
                return ['text' => $note->notes];
            })->toArray();

            return [
                'service_start_date'                => $bookingService->service_start_date,
                'service_number_of_person'          => $bookingService->number_of_person,
                'service_destination'               => $bookingService->destination,
                'participant_ids'                   => $participantIds,
                'service_id'                        => $bookingService->services_id,
                'service_supplier_id'               => $bookingService->supplier_id,
                'service_time'                      => $bookingService->service_time,
                'service_price'                     => $bookingService->price,
                'service_extra_charges'             => $bookingService->extra_charges,
                'service_special_discount'          => $bookingService->special_discount,
                'service_extra_charges_comments'    => $bookingService->extra_charges_comments,
                'service_special_discount_comments' => $bookingService->special_discount_comments,
                'general_notes'                     => $generalNotes,
                'provider_notes'                    => $providerNotes,
            ];
        })->toArray();
    }

    private function _handleStep1(Request $request): array
    {
        $trip = null;
        if ($request->trip_id && $request->trip_id != '') {
            $tripId = Crypt::decrypt($request->trip_id);
            $trip   = Trip::find($tripId);
        }

        if (! $trip) {
            $trip           = new Trip();
            $trip->added_by = auth()->user()->id;
        }

        $trip->trip_name     = $request->trip_name;
        $trip->no_of_persons = $request->no_of_persons;
        $trip->save();

        $trip->loadMissing('booking.persons');

        $personsData = collect();
        if ($trip->booking && $trip->booking->persons) {
            $personsData = $trip->booking->persons->map(function ($person) {
                return [
                    'id'                 => Crypt::encrypt($person->id),
                    'person_name'        => $person->person_name,
                    'person_dob'         => $person->person_dob,
                    'person_passport_no' => $person->person_passport_no,
                    'person_phone'       => $person->person_phone,
                ];
            });
        }

        return [
            'success'       => true,
            'message'       => 'Step 1 Data Saved Successfully',
            'trip_id'       => Crypt::encrypt($trip->id),
            'no_of_persons' => $trip->no_of_persons,
            'persons'       => $personsData,
            'step'          => (int) $request->step,
            'redirect_url'  => route('admin.bookings.edit', [
                'id'   => Crypt::encrypt($trip->id),
                'step' => 2,
            ]),
        ];
    }

    private function _handleStep2(Request $request): array
    {
        $tripId = $request->trip_id ? Crypt::decrypt($request->trip_id) : null;
        $trip   = Trip::findOrFail($tripId);

        if (! $trip) {
            throw new \InvalidArgumentException('Trip is required for Step 2.');
        }

        $booking         = null;
        $isBookingUpdate = false;

        if ($request->booking_id && $request->booking_id != '') {
            $bookingId = Crypt::decrypt($request->booking_id);
            $booking   = Booking::find($bookingId);
            if ($booking) {
                $booking->trip_id = $tripId;
                $isBookingUpdate  = true;
            }
        }

        if (! $booking) {
            $booking           = new Booking();
            $booking->added_by = auth()->user()->id;
            $booking->trip_id  = $tripId;
        }

        $booking->contact_name     = $request->contact_name;
        $booking->contact_email    = $request->contact_email;
        $booking->nationality      = $request->nationality_id ? Crypt::decrypt($request->nationality_id) : null;
        $booking->state_id         = $request->state_id ? Crypt::decrypt($request->state_id) : null;
        $booking->city_id          = $request->city_id ? Crypt::decrypt($request->city_id) : null;
        $booking->tour_operator_id = $request->tour_operator_id ? Crypt::decrypt($request->tour_operator_id) : null;
        $booking->save();

        $person_ids_to_keep = [];
        if ($request->has('person_name')) {
            foreach ($request->person_name as $index => $name) {
                $person   = null;
                $personId = null;
                if (isset($request->person_id[$index]) && $request->person_id[$index] != '') {
                    $personId = Crypt::decrypt($request->person_id[$index]);
                    $person   = BookingPerson::find($personId);

                }

                if (! $person) {
                    $person             = new BookingPerson();
                    $person->booking_id = $booking->id;
                    $person->trip_id    = $tripId;
                }

                $person->person_name        = $name;
                $person->person_dob         = $request->person_dob[$index] ?? null;
                $person->person_passport_no = $request->person_passport_no[$index] ?? null;
                $person->person_phone       = $request->person_phone[$index] ?? null;
                $person->save();
                $person_ids_to_keep[] = $person->id;
            }
        }

        if ($isBookingUpdate) {
            BookingPerson::where('booking_id', $booking->id)->whereNotIn('id', $person_ids_to_keep)->delete();
        }

        $trip->loadMissing('booking.persons');
        $personsData = collect();
        if ($trip->booking && $trip->booking->persons) {
            $personsData = $trip->booking->persons->map(function ($person) {
                return [
                    'id'                 => Crypt::encrypt($person->id),
                    'raw_id'             => $person->id,
                    'person_name'        => $person->person_name,
                    'person_dob'         => $person->person_dob,
                    'person_passport_no' => $person->person_passport_no,
                    'person_phone'       => $person->person_phone,

                ];
            });
        }

        return [
            'success'      => true,
            'message'      => 'Step 2 Data Saved Successfully',
            'booking_id'   => Crypt::encrypt($booking->id),
            'trip_id'      => Crypt::encrypt($tripId),
            'step'         => (int) $request->step,
            'persons'      => $personsData,
            'redirect_url' => route('admin.bookings.edit', [
                'id'   => Crypt::encrypt($tripId),
                'step' => 3,
            ]),
        ];
    }

    private function _handleStep3(Request $request): array
    {
        $tripId    = $request->trip_id ? Crypt::decrypt($request->trip_id) : null;
        $bookingId = $request->booking_id ? Crypt::decrypt($request->booking_id) : null;

        if (! $tripId) {
            throw new \InvalidArgumentException('Trip ID is required for Step 3.');
        }
        if (! $bookingId) {
            $related_booking = Booking::where('trip_id', $tripId)->first();
            if (! $related_booking) {
                throw new \Exception('Booking could not be found for the Trip. Please Refresh and try again');
            }
            $bookingId = $related_booking->id;
        }

        $trip = Trip::find($tripId);
        if (! $trip) {
            throw new \Exception('Trip not found.');
        }

        $trip->trip_start_date        = $request->trip_start_date;
        $trip->trip_end_date          = $request->trip_end_date;
        $trip->first_contact_date     = $request->first_contact_date;
        $trip->trip_confirmation_date = $request->trip_confirmation_date;

        $itineraryIds = null;
        if ($request->has('itinerary_id') && is_array($request->itinerary_id)) {
            $itineraryIds = [];
            foreach ($request->itinerary_id as $itineraryId) {
                if (! empty($itineraryId)) {
                    $itineraryIds[] = Crypt::decrypt($itineraryId);
                }
            }
        }
        $trip->itinerary_id         = ! empty($itineraryIds) ? json_encode($itineraryIds) : null;
        $trip->how_know_about_us_id = $request->how_did_you_hear ? Crypt::decrypt($request->how_did_you_hear) : null;
        $trip->staff_member_id      = $request->staff_member_id ? Crypt::decrypt($request->staff_member_id) : null;
        $trip->notes                = $request->notes;
        $trip->stats                = $request->stats;
        $trip->customer_notes       = $request->customer_notes;
        $trip->save();

        $payment_ids_to_keep = [];
        if ($request->has('payment_amount_received')) {
            foreach ($request->payment_amount_received as $index => $payment_amount_received) {
                if (empty($payment_amount_received) && empty($request->payment_date[$index])) {
                    continue;
                }
                $payment   = null;
                $paymentId = null;

                if (isset($request->payment_id[$index]) && $request->payment_id[$index] != '') {
                    $paymentId = Crypt::decrypt($request->payment_id[$index]);
                    $payment   = BookingPayment::find($paymentId);
                }

                if (! $payment) {
                    $payment             = new BookingPayment();
                    $payment->booking_id = $bookingId;
                }

                if ($payment->booking_id != $bookingId && $payment->exists) {
                    Log::warning("Attempt to update payment (ID: {$payment->id}) not belonging to current booking (ID: {$bookingId}).");
                    continue;
                }

                $payment->payment_date            = $request->payment_date[$index] ?? null;
                $payment->payment_amount_received = $payment_amount_received ?? null;
                $payment->payment_bank_name       = $request->payment_bank_name[$index] ?? null;
                $payment->payment_account_no      = $request->payment_account_no[$index] ?? null;
                $payment->save();
                $payment_ids_to_keep[] = $payment->id;
            }
        }

        BookingPayment::where('booking_id', $bookingId)->whereNotIn('id', $payment_ids_to_keep)->delete();

        return [
            'success'      => true,
            'message'      => 'Step 3 Data Saved Successfully',
            'booking_id'   => Crypt::encrypt($bookingId),
            'trip_id'      => Crypt::encrypt($tripId),
            'step'         => (int) $request->step,
            'redirect_url' => route('admin.bookings.edit', [
                'id'   => Crypt::encrypt($tripId),
                'step' => 4,
            ]),
        ];
    }

    private function _handleStep4(Request $request): array
    {
        $tripId    = Crypt::decrypt($request->trip_id);
        $bookingId = Crypt::decrypt($request->booking_id);

        $booking = Booking::with('persons')->findOrFail($bookingId);
        if ($booking->trip_id != $tripId) {
            throw new \Exception('Booking does not belong to the specified trip.');
        }

        $existingDbAssignments = TripBookingPersonRoom::where('booking_id', $bookingId)->where('trip_id', $tripId)->get();

        $submittedRoomPersonsData = $request->input('room_persons', []);
        $submittedRoomTypesData   = $request->input('room_types', []);

        $processedDbAssignmentIds = [];

        foreach ($submittedRoomTypesData as $roomIndex => $encryptedSubmittedRoomTypeId) {
            if (empty($encryptedSubmittedRoomTypeId) || ! isset($submittedRoomPersonsData[$roomIndex]) || empty($submittedRoomPersonsData[$roomIndex])) {
                continue;
            }

            $submittedRoomTypeId = Crypt::decrypt($encryptedSubmittedRoomTypeId);

            foreach ($submittedRoomPersonsData[$roomIndex] as $encryptedSubmittedPersonId) {
                $submittedPersonId = Crypt::decrypt($encryptedSubmittedPersonId);

                if (! $booking->persons->contains('id', $submittedPersonId)) {
                    Log::warning("Attempt to assign person ID {$submittedPersonId} not belonging to booking ID {$bookingId} in Step 4.");
                    continue;
                }

                $foundDbAssignment = $existingDbAssignments->first(function ($dbAssignment) use ($submittedPersonId, $submittedRoomTypeId) {
                    return $dbAssignment->booking_person_id == $submittedPersonId && $dbAssignment->booking_room_type_id == $submittedRoomTypeId;
                });

                if ($foundDbAssignment) {
                    // Update existing assignment
                    $foundDbAssignment->booking_room_type_id = $submittedRoomTypeId;
                    $foundDbAssignment->save();
                    $processedDbAssignmentIds[] = $foundDbAssignment->id;
                } else {
                    $newAssignment = TripBookingPersonRoom::create([
                        'booking_person_id'        => $submittedPersonId,
                        'booking_room_category_id' => null, // No room categories in Step 4
                        'booking_room_type_id'     => $submittedRoomTypeId,
                        'booking_id'               => $booking->id,
                        'trip_id'                  => $tripId,
                    ]);
                    $processedDbAssignmentIds[] = $newAssignment->id;
                }
            }
        }

        TripBookingPersonRoom::where('booking_id', $bookingId)->where('trip_id', $tripId)->whereNotIn('id', $processedDbAssignmentIds)->delete();

        $existingBookingNotes = TripBookingNote::where('trip_id', $tripId)->where('booking_id', $bookingId)->get();
        $submittedNotesData   = $request->input('rooming_booking_notes', []);
        $submittedNoteIds     = $request->input('rooming_booking_note_ids', []);
        $processedNoteIds     = [];

        if (is_array($submittedNotesData)) {
            foreach ($submittedNotesData as $index => $noteText) {
                if (empty(trim($noteText))) {
                    continue;
                }

                $noteId = null;
                if (isset($submittedNoteIds[$index]) && ! empty($submittedNoteIds[$index])) {
                    $noteId       = Crypt::decrypt($submittedNoteIds[$index]);
                    $existingNote = $existingBookingNotes->find($noteId);
                    if ($existingNote) {
                        $existingNote->booking_notes = $noteText;
                        $existingNote->save();
                        $processedNoteIds[] = $existingNote->id;
                    }
                } else {
                    $newNote = TripBookingNote::create([
                        'trip_id'       => $tripId,
                        'booking_id'    => $bookingId,
                        'booking_notes' => $noteText,
                    ]);
                    $processedNoteIds[] = $newNote->id;
                }
            }
        }

        TripBookingNote::where('trip_id', $tripId)->where('booking_id', $bookingId)->whereNotIn('id', $processedNoteIds)->delete();

        // Get persons data for step 5
        $personsData = $booking->persons->map(function ($person) {
            return [
                'id'                 => $person->id,
                'encrypted_id'       => Crypt::encrypt($person->id),
                'person_name'        => $person->person_name,
                'person_dob'         => $person->person_dob,
                'person_passport_no' => $person->person_passport_no,
            ];
        });

        return [
            'success'         => true,
            'message'         => 'Step 4 Data (Rooming List) Saved Successfully',
            'booking_id'      => Crypt::encrypt($bookingId),
            'trip_id'         => Crypt::encrypt($tripId),
            'step'            => (int) $request->step,
            'booking_persons' => $personsData,
            'redirect_url'    => route('admin.bookings.edit', [
                'id'   => Crypt::encrypt($tripId),
                'step' => 5,
            ]),
        ];
    }

    // Step 5 functionality will be implemented from scratch

    private function _handleStep6(Request $request): array
    {
        $decryptedTripId    = $request->trip_id ? Crypt::decrypt($request->trip_id) : null;
        $decryptedBookingId = $request->booking_id ? Crypt::decrypt($request->booking_id) : null;

        $booking = Booking::findOrFail($decryptedBookingId);
        if ($booking->trip_id != $decryptedTripId) {
            throw new \Exception('Booking does not belong to the specified trip.');
        }

        // Delete existing notes for this booking
        BookingServiceNote::where('booking_id', $decryptedBookingId)->delete();
        BookingServiceProviderNote::where('booking_id', $decryptedBookingId)->delete();
        BookingService::where('booking_id', $decryptedBookingId)->delete();

        if ($request->has('service_id') && is_array($request->service_id)) {
            foreach ($request->service_id as $index => $encryptedServiceId) {
                $decryptedServiceId  = $encryptedServiceId ? $encryptedServiceId : null;
                $decryptedSupplierId = isset($request->service_supplier_id[$index]) && $request->service_supplier_id[$index] ? $request->service_supplier_id[$index] : null;

                $participantIds = [];
                if ($request->has("service_participant_ids.{$index}") && is_array($request->input("service_participant_ids.{$index}"))) {
                    foreach ($request->input("service_participant_ids.{$index}") as $encryptedParticipantId) {
                        if ($encryptedParticipantId) {
                            $participantIds[] = $encryptedParticipantId;
                        }
                    }
                }

                $bookingService = BookingService::create([
                    'booking_id'                => $decryptedBookingId,
                    'trip_id'                   => $decryptedTripId,
                    'services_id'               => is_numeric($decryptedServiceId) ? $decryptedServiceId : Crypt::decrypt($decryptedServiceId),
                    'service_start_date'        => $request->service_start_date[$index] ?? null,
                    'number_of_person'          => $request->service_number_of_person[$index] ?? null,
                    'destination'               => $request->service_destination[$index] ?? null,
                    'participants'              => ! empty($participantIds) ? json_encode(array_map(fn($id) => Crypt::decrypt($id), $participantIds)) : null,
                    'service_time'              => $request->service_time[$index] ?? null,
                    'supplier_id'               => $decryptedSupplierId ? Crypt::decrypt($decryptedSupplierId) : null,
                    'price'                     => $request->service_price[$index] ?? null,
                    'extra_charges'             => $request->service_extra_charges[$index] ?? null,
                    'special_discount'          => $request->service_special_discount[$index] ?? null,
                    'extra_charges_comments'    => $request->service_extra_charges_comments[$index] ?? null,
                    'special_discount_comments' => $request->service_special_discount_comments[$index] ?? null,
                ]);

                if ($request->has("service_general_notes.{$index}") && is_array($request->input("service_general_notes.{$index}"))) {
                    foreach ($request->input("service_general_notes.{$index}") as $noteText) {
                        if (! empty(trim($noteText))) {
                            BookingServiceNote::create([
                                'booking_id' => $decryptedBookingId,
                                'notes'      => $noteText,
                            ]);
                        }
                    }
                }

                if ($request->has("service_provider_notes_specific.{$index}") && is_array($request->input("service_provider_notes_specific.{$index}"))) {
                    foreach ($request->input("service_provider_notes_specific.{$index}") as $noteText) {
                        if (! empty(trim($noteText))) {
                            BookingServiceProviderNote::create([
                                'booking_id' => $decryptedBookingId,
                                'notes'      => $noteText,
                            ]);
                        }
                    }
                }
            }
        }

        return [
            'success'      => true,
            'message'      => 'Step 6 Data Saved Successfully',
            'booking_id'   => Crypt::encrypt($decryptedBookingId),
            'trip_id'      => Crypt::encrypt($decryptedTripId),
            'step'         => (int) $request->step,
            'redirect_url' => route('admin.bookings.edit', ['id' => Crypt::encrypt($decryptedTripId), 'step' => 7]),
        ];

    }

    private function _handleStep7(Request $request): array
    {
        $decryptedTripId    = $request->trip_id ? Crypt::decrypt($request->trip_id) : null;
        $decryptedBookingId = $request->booking_id ? Crypt::decrypt($request->booking_id) : null;

        Trip::findOrFail($decryptedTripId)->update(['status' => 'Not Confirmed']);
        return [
            'success'    => true,
            'message'    => 'Step 7 Data Saved Successfully',
            'booking_id' => Crypt::encrypt($decryptedBookingId),
            'trip_id'    => Crypt::encrypt($decryptedTripId),
            'step'       => (int) $request->step,
        ];

    }

    public function details()
    {
        return view('admin.bookings.details');
    }

    public function serviceDetails(Request $request)
    {
        try {
            $id = $request->get('id');
            \Log::info('ServiceDetails - Received ID:', ['id' => $id]);

            if (! $id) {
                \Log::warning('ServiceDetails - No ID provided');
                return redirect()->route('admin.bookings.index')
                    ->with('error', 'Booking ID is required.');
            }

            $tripId = Crypt::decrypt($id);
            \Log::info('ServiceDetails - Decrypted Trip ID:', ['trip_id' => $tripId]);

            $trip = Trip::with([
                'booking.persons',
                'booking.payments',
                'booking.bookingHotels.hotel',
                'booking.bookingHotels.rooms.roomType',
                'booking.bookingHotels.rooms.roomCategory',
                'booking.bookingHotels.rooms.persons',
                'booking.bookingServices.service',
                'booking.bookingServices.service.details',
                'booking.bookingServices.service.details.vehicleType',
                'booking.bookingServices.supplier.user',
                'booking.bookingServices.bookingServiceNotes',
                'booking.bookingServices.bookingServiceProviderNotes',
                'booking.addedBy',
                'booking.tourOperator',
                'booking.country',
                'booking.state',
                'booking.city',
            ])->findOrFail($tripId);
            \Log::info('ServiceDetails - Trip found:', ['trip_id' => $trip->id, 'has_booking' => $trip->booking ? 'yes' : 'no']);

            if (! $trip) {
                \Log::warning('ServiceDetails - Trip not found after query');
                return redirect()->route('admin.bookings.index')
                    ->with('error', 'Booking not found.');
            }

            // Fetch booking data
            $bookingData = [
                'trip'          => $trip,
                'booking'       => $trip->booking,
                'persons'       => $trip->booking->persons ?? collect(),
                'hotels'        => $trip->booking->bookingHotels ?? collect(),
                'services'      => $trip->booking->bookingServices ?? collect(),
                'payments'      => $trip->booking->payments ?? collect(),
                'added_by'      => $trip->booking->addedBy ?? null,
                'tour_operator' => $trip->booking->tourOperator ?? null,
                'location'      => [
                    'country' => $trip->booking->country ?? null,
                    'state'   => $trip->booking->state ?? null,
                    'city'    => $trip->booking->city ?? null,
                ],
            ];
            \Log::info('ServiceDetails - Booking data prepared:', [
                'trip_id'        => $trip->id,
                'booking_id'     => $trip->booking ? $trip->booking->id : 'no booking',
                'persons_count'  => $trip->booking ? $trip->booking->persons->count() : 0,
                'hotels_count'   => $trip->booking ? $trip->booking->bookingHotels->count() : 0,
                'services_count' => $trip->booking ? $trip->booking->bookingServices->count() : 0,
            ]);

            // Log all services to see if any have car types
            if ($trip->booking && $trip->booking->bookingServices) {
                \Log::info('ServiceDetails - All services overview:', [
                    'total_services'          => $trip->booking->bookingServices->count(),
                    'services_with_car_types' => $trip->booking->bookingServices->filter(function ($service) {
                        return $service->service && $service->service->carType;
                    })->count(),
                ]);
            }

            // Log service details
            if ($trip->booking && $trip->booking->bookingServices) {
                foreach ($trip->booking->bookingServices as $index => $service) {
                    \Log::info('ServiceDetails - Service ' . ($index + 1) . ':', [
                        'services_id'         => $service->services_id,
                        'supplier_id'         => $service->supplier_id,
                        'service_name'        => $service->service ? $service->service->service_name : 'N/A',
                        'service_internal_id' => $service->service ? $service->service->internal_id : 'N/A',
                        'supplier_name'       => $service->supplier ? $service->supplier->name : 'N/A',
                        'service_start_date'  => $service->service_start_date,
                        'number_of_person'    => $service->number_of_person,
                        'service_time'        => $service->service_time,
                        'destination'         => $service->destination,
                        'price'               => $service->price,
                        'has_notes'           => $service->bookingServiceProviderNotes ? $service->bookingServiceProviderNotes->count() : 0,
                        'has_car_type'        => $service->service && $service->service->carType ? 'yes' : 'no',
                        'car_type_name'       => $service->service && $service->service->carType ? $service->service->carType->name : 'N/A',
                        'car_type_logo'       => $service->service && $service->service->carType ? $service->service->carType->logo : 'N/A',
                    ]);
                }
            }

            return view('admin.bookings.services.details', $bookingData);

        } catch (\Exception $e) {
            \Log::error('Error fetching booking details: ' . $e->getMessage());
            return redirect()->route('admin.bookings.index')
                ->with('error', 'Error loading booking details.');
        }
    }

    public function voucher()
    {
        return view('admin.bookings.vouchers.voucher');
    }

    public function addVoucher()
    {
        return view('admin.bookings.vouchers.add_voucher');
    }

    public function editVoucher()
    {
        return view('admin.bookings.vouchers.edit_voucher');
    }

    public function totalBookings()
    {
        return view('admin.bookings.total');
    }

    public function activeBookings()
    {
        return view('admin.bookings.active');
    }

    public function pendingBookings()
    {
        return view('admin.bookings.pending');
    }

    public function filterBookings(Request $request)
    {
        try {
            $query = Trip::with(['booking.persons', 'booking.payments', 'booking.addedBy']);

            // Filter by client/people/tour operator name
            if ($request->filled('client_people')) {
                $searchTerm = $request->client_people;
                $query->whereHas('booking', function ($q) use ($searchTerm) {
                    $q->where('contact_name', 'like', "%{$searchTerm}%")
                        ->orWhere('contact_email', 'like', "%{$searchTerm}%")
                        ->orWhereHas('persons', function ($pq) use ($searchTerm) {
                            $pq->where('person_name', 'like', "%{$searchTerm}%");
                        })
                        ->orWhereHas('tourOperator', function ($tq) use ($searchTerm) {
                            $tq->where('name', 'like', "%{$searchTerm}%");
                        });
                });
            }

            // Filter by trip name
            if ($request->filled('trip_name')) {
                $query->where('trip_name', 'like', "%{$request->trip_name}%");
            }

            // Filter by date range
            if ($request->filled('from_date')) {
                $query->where('trip_start_date', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->where('trip_end_date', '<=', $request->to_date);
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter by service
            if ($request->filled('service')) {
                $query->whereHas('booking.bookingServices', function ($q) use ($request) {
                    $q->where('services_id', $request->service);
                });
            }

            // Filter by hotel
            if ($request->filled('hotel')) {
                $query->whereHas('booking.bookingHotels.hotel', function ($q) use ($request) {
                    $q->where('id', $request->hotel);
                });
            }

            // Filter by supplier
            if ($request->filled('supplier')) {
                $query->whereHas('booking.bookingServices.supplier', function ($q) use ($request) {
                    $q->where('id', $request->supplier);
                });
            }

            // Filter by reservation type (radio buttons)
            if ($request->filled('reservation_type')) {
                switch ($request->reservation_type) {
                    case 'this_month':
                        // Show reservations that overlap the current calendar month
                        $currentMonth    = now()->startOfMonth();
                        $currentMonthEnd = now()->endOfMonth();

                        $query->where(function ($q) use ($currentMonth, $currentMonthEnd) {
                            $q->where(function ($subQ) use ($currentMonth, $currentMonthEnd) {
                                // Trip starts within current month
                                $subQ->whereBetween('trip_start_date', [$currentMonth, $currentMonthEnd]);
                            })->orWhere(function ($subQ) use ($currentMonth, $currentMonthEnd) {
                                // Trip ends within current month
                                $subQ->whereBetween('trip_end_date', [$currentMonth, $currentMonthEnd]);
                            })->orWhere(function ($subQ) use ($currentMonth, $currentMonthEnd) {
                                // Trip spans across current month (starts before and ends after)
                                $subQ->where('trip_start_date', '<=', $currentMonth)
                                    ->where('trip_end_date', '>=', $currentMonthEnd);
                            });
                        });
                        break;
                    case 'past':
                        // Show historical reservations only (exclude current/future)
                        $query->where('trip_end_date', '<', now()->startOfDay());
                        break;
                    case 'all':
                    default:
                        // Show current and future reservations only (exclude completed/past reservations)
                        $query->where('trip_end_date', '>=', now()->startOfDay());
                        break;
                }
            }

            $trips = $query->orderBy('created_at', 'desc')->get();

            // Prepare the data for the response
            $filteredTrips = $trips->map(function ($trip, $index) {
                $hasHotels   = $trip->booking && $trip->booking->bookingHotels && $trip->booking->bookingHotels->count() > 0;
                $hasServices = $trip->booking && $trip->booking->bookingServices && $trip->booking->bookingServices->count() > 0;
                $canDelete   = ! $hasHotels && ! $hasServices;
                return [
                    'booking_id'               => $trip->booking ? Crypt::encrypt($trip->booking->id) : '',
                    'trip_id'                  => Crypt::encrypt($trip->id),
                    'contact_name'             => $trip->booking->contact_name ?? '',
                    'trip_start_date'          => $trip->trip_start_date ? \Carbon\Carbon::parse($trip->trip_start_date)->format('d/m/Y') : '',
                    'trip_end_date'            => $trip->trip_end_date ? \Carbon\Carbon::parse($trip->trip_end_date)->format('d/m/Y') : '',
                    'no_of_persons'            => $trip->no_of_persons ?? '',
                    'contact_email'            => $trip->booking->contact_email ?? '',
                    'total_amount'             => $trip->booking && $trip->booking->payments->count() > 0 ? '$' . $trip->booking->payments->sum('payment_amount_received') : '$0',
                    'hotels'                   => $trip->booking ? $trip->booking->bookingHotels->pluck('hotel.name')->filter()->implode('<br>') : '',
                    'services'                 => $trip->booking ? $trip->booking->bookingServices->pluck('service.service_name')->filter()->implode('<br>') : '',
                    'notes'                    => $trip->booking ? $trip->booking->serviceNotes->pluck('notes')->filter()->implode('<br>') : '',
                    'responsible_collaborator' => '-', // Currently not implemented
                    'added_by'                 => $trip->booking?->addedBy?->name ?? '',
                    'status'                   => $trip->status ?? '',
                    'status_class'             => $trip->status == 'Confirmed' ? 'green' :
                    ($trip->status == 'Not Confirmed' ? 'purple' :
                        ($trip->status == 'Cancelled' ? 'red' :
                            ($trip->status == 'Draft' ? 'yellow' : ''))),
                    'loop_iteration'           => $index + 1,
                    'actions'                  => [
                        'edit_url'   => route('admin.bookings.edit', ['id' => Crypt::encrypt($trip->id)]),
                        'view_url'   => route('admin.bookings.service.details'),
                        'delete_url' => $trip->status === 'Draft'
                            ? route('admin.bookings.draft.delete', ['id' => Crypt::encrypt($trip->id)])
                            : route('admin.bookings.delete', ['id' => Crypt::encrypt($trip->id)]),
                        'is_draft'   => $trip->status === 'Draft',
                        'can_delete' => $canDelete,
                    ],
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $filteredTrips,
                'count'   => $filteredTrips->count(),
                'message' => 'Bookings filtered successfully',
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error filtering bookings: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error occurred while filtering bookings: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getFilterOptions()
    {
        try {
            $hotels    = Hotel::select('id', 'name')->orderBy('name')->get();
            $suppliers = Supplier::join('users', 'suppliers.user_id', '=', 'users.id')
                ->select('suppliers.id', 'users.name')
                ->orderBy('users.name')
                ->get();

            $services = Service::select('id', 'service_name')->orderBy('service_name')->get();

            // Debug logging
            \Illuminate\Support\Facades\Log::info('Filter options data:', [
                'hotels_count'    => $hotels->count(),
                'suppliers_count' => $suppliers->count(),
                'services_count'  => $services->count(),
                'suppliers_data'  => $suppliers->toArray(),
            ]);

            return response()->json([
                'success'   => true,
                'hotels'    => $hotels,
                'suppliers' => $suppliers,
                'services'  => $services,
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching filter options: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching filter options',
            ], 500);
        }
    }

    public function deleteDraft(Request $request, $id)
    {
        try {
            $tripId = Crypt::decrypt($id);
            $trip   = Trip::with('booking.persons', 'booking.payments', 'booking.notes', 'booking.bookingHotels', 'booking.bookingServices')->findOrFail($tripId);

            if ($trip->status !== 'Draft') {
                return response()->json(['success' => false, 'message' => 'Only draft bookings can be deleted this way.'], 403);
            }

            // Check if booking has hotels or services
            if ($trip->booking) {
                $hasHotels   = $trip->booking->bookingHotels && $trip->booking->bookingHotels->count() > 0;
                $hasServices = $trip->booking->bookingServices && $trip->booking->bookingServices->count() > 0;

                if ($hasHotels || $hasServices) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete draft booking - it has associated hotels or services. Please remove hotels and services first.',
                    ], 403);
                }
            }

            DB::beginTransaction();

            if ($trip->booking) {
                // Delete children of BookingService
                $trip->booking->bookingServiceNotes()?->delete();
                $trip->booking->bookingServiceProviderNotes()?->delete();
                $trip->booking->bookingServices()?->delete();

                // Delete TripBookingPersonRoom records associated with the booking
                // These might be linked to BookingHotel records, so delete them before BookingHotel
                $trip->booking->personRooms()?->delete();

                // Delete children of BookingHotel, then BookingHotel itself
                foreach ($trip->booking->bookingHotels as $bookingHotel) {
                    $bookingHotel->bookingHotelNotes()?->delete();
                }
                $trip->booking->bookingHotels()?->delete();

                // Existing deletions for Booking children
                $trip->booking->persons()?->delete();
                $trip->booking->payments()?->delete();
                $trip->booking->notes()?->delete(); // This deletes TripBookingNote records

                // Delete the Booking record itself
                $trip->booking->delete();
            }
            // Finally, delete the Trip
            $trip->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Draft booking deleted successfully.',
            ]);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Invalid Trip ID for deletion.'], 400);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting draft booking: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete draft booking. ' . $e->getMessage()], 500);
        }
    }

    public function delete(Request $request, $id)
    {
        try {
            $tripId = Crypt::decrypt($id);
            $trip   = Trip::with('booking.persons', 'booking.payments', 'booking.notes', 'booking.bookingHotels', 'booking.bookingServices')->findOrFail($tripId);

            // Check if booking has hotels or services
            if ($trip->booking) {
                $hasHotels   = $trip->booking->bookingHotels && $trip->booking->bookingHotels->count() > 0;
                $hasServices = $trip->booking->bookingServices && $trip->booking->bookingServices->count() > 0;

                if ($hasHotels || $hasServices) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete booking - it has associated hotels or services. Please remove hotels and services first.',
                    ], 403);
                }
            }

            DB::beginTransaction();

            if ($trip->booking) {
                $trip->booking->bookingServiceNotes()->delete();
                $trip->booking->bookingServiceProviderNotes()->delete();
                $trip->booking->bookingServices()->delete();
                $trip->booking->personRooms()->delete();

                foreach ($trip->booking->bookingHotels as $bookingHotel) {
                    $bookingHotel->bookingHotelNotes()->delete();
                }
                $trip->booking->bookingHotels()->delete();

                $trip->booking->persons()->delete();
                $trip->booking->payments()->delete();
                $trip->booking->notes()->delete();
                $trip->booking->delete();
            }
            $trip->delete();

            DB::commit();
            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Staff member removed successfully.');
            return response()->json($response);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Invalid Trip ID for deletion.'], 400);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting draft booking: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete draft booking. ' . $e->getMessage()], 500);
        }
    }

    /**
     * Save step data (universal method for all steps)
     */
    public function saveStep(Request $request, $step)
    {
        try {
            $step = (int) $step;

            switch ($step) {
                case 5:
                    return $this->_handleStep5($request);
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Step ' . $step . ' not implemented yet',
                    ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Save Step Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving step ' . $step . ': ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get services for a specific supplier
     */
    public function getServicesForSupplier(Request $request, $supplierId)
    {
        $supplierId = is_numeric($supplierId) ? $supplierId : Crypt::decrypt($supplierId);
        try {
            $supplier = Supplier::findOrFail($supplierId);

            // Fix: Use distinct on specific columns and select them explicitly
            $services = $supplier->services()
                ->select('services.id', 'services.service_name', 'services.internal_id')
                ->distinct('services.id') // Make distinct on service ID
                ->get()
                ->map(function ($service) {
                    return [
                        'id'          => Crypt::encrypt($service->id),
                        'name'        => $service->service_name,
                        'internal_id' => $service->internal_id, // Include internal ID for reference
                    ];
                });

            return response()->json([
                'success'  => true,
                'services' => $services,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching services: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get price and time for a specific service from a specific supplier
     */
    public function getServicePriceAndTime(Request $request, $supplierId, $serviceId)
    {
        try {
            $decryptedServiceId = Crypt::decrypt($serviceId);
            $supplierId         = is_numeric($supplierId) ? $supplierId : Crypt::decrypt($supplierId);
            $supplierService    = SupplierService::where('supplier_id', $supplierId)
                ->where('service_id', $decryptedServiceId)
                ->first();

            if (! $supplierService) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found for this supplier',
                ], 404);
            }

            return response()->json([
                'success'    => true,
                'price'      => $supplierService->price,
                'start_time' => $supplierService->start_time,
                'end_time'   => $supplierService->end_time,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching service details: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update hotel status via AJAX
     */
    public function updateHotelStatus(Request $request)
    {
        try {
            $request->validate([
                'hotel_id'   => 'required|integer',
                'booking_id' => 'required|integer',
                'status'     => 'required|in:Not Confirmed,Waiting for Confirmation of Change,Confirmed by Email,Confirmed - Added to Allotment',
            ]);

            $hotel = BookingHotel::where('id', $request->hotel_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $hotel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hotel not found',
                ], 404);
            }

            $hotel->status = $request->status;
            $hotel->save();

            \Log::info('Hotel status updated', [
                'hotel_id'   => $hotel->id,
                'booking_id' => $request->booking_id,
                'new_status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Hotel status updated successfully',
                'status'  => $hotel->status,
            ]);

        } catch (\Exception $e) {
            \Log::error('Error updating hotel status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating hotel status: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateServiceStatus(Request $request)
    {
        try {
            $request->validate([
                'service_id' => 'required|integer',
                'booking_id' => 'required|integer',
                'status'     => 'required|in:Not Confirmed,Waiting for Confirmation of Change,Confirmed by Email,Confirmed by WhatsApp',
            ]);

            $service = BookingService::where('id', $request->service_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found',
                ], 404);
            }

            $service->status = $request->status;
            $service->save();

            \Log::info('Service status updated', [
                'service_id' => $service->id,
                'booking_id' => $request->booking_id,
                'new_status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service status updated successfully',
                'status'  => $service->status,
            ]);

        } catch (\Exception $e) {
            \Log::error('Error updating service status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error updating service status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get hotel data for email request modal
     */
    public function getHotelEmailData(Request $request)
    {
        try {
            $request->validate([
                'hotel_id'   => 'required|integer',
                'booking_id' => 'required|integer',
            ]);

            $hotel = BookingHotel::with(['hotel', 'rooms.roomType', 'rooms.roomCategory', 'rooms.persons.person'])
                ->where('id', $request->hotel_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $hotel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hotel not found',
                ], 404);
            }

            // Get email status for this hotel
            $emailRequests = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                ->where('type', 'hotel')
                ->where('item_id', $request->hotel_id)
                ->where('status', 'sent')
                ->get();

            $sentRoomIds = [];
            foreach ($emailRequests as $email) {
                if (isset($email->selected_items['rooms'])) {
                    $sentRoomIds = array_merge($sentRoomIds, $email->selected_items['rooms']);
                }
            }
            $sentRoomIds = array_unique($sentRoomIds);

            // Format rooms data with email status
            $rooms = $hotel->rooms->map(function ($room) use ($sentRoomIds) {
                return [
                    'id'            => $room->id,
                    'room_type'     => $room->roomType,
                    'room_category' => $room->roomCategory,
                    'persons'       => $room->persons->map(function ($person) {
                        return $person->person->person_name ?? 'Unknown';
                    }),
                    'email_sent'    => in_array($room->id, $sentRoomIds),
                ];
            });

            return response()->json([
                'success' => true,
                'hotel'   => [
                    'id'             => $hotel->id,
                    'name'           => $hotel->hotel->name,
                    'check_in_date'  => $hotel->check_in_date,
                    'check_out_date' => $hotel->check_out_date,
                ],
                'rooms'   => $rooms,
            ]);

        } catch (\Exception $e) {
            \Log::error('Error fetching hotel email data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching hotel data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get service data for email request modal
     */
    public function getServiceEmailData(Request $request)
    {
        try {
            $request->validate([
                'service_id' => 'required|integer',
                'booking_id' => 'required|integer',
            ]);

            $service = BookingService::with(['supplier', 'service'])
                ->where('id', $request->service_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found',
                ], 404);
            }

            // Get all services for the same supplier in this booking
            $services = BookingService::with(['service'])
                ->where('booking_id', $request->booking_id)
                ->where('supplier_id', $service->supplier_id)
                ->get();

            // Get email status for services
            $emailRequests = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                ->where('type', 'service')
                ->where('item_id', $request->service_id)
                ->where('status', 'sent')
                ->get();

            $sentServiceIds = [];
            foreach ($emailRequests as $email) {
                if (isset($email->selected_items['services'])) {
                    $sentServiceIds = array_merge($sentServiceIds, $email->selected_items['services']);
                }
            }
            $sentServiceIds = array_unique($sentServiceIds);

            return response()->json([
                'success'  => true,
                'supplier' => [
                    'id'   => $service->supplier->id,
                    'name' => $service->supplier?->user?->name,
                ],
                'services' => $services->map(function ($svc) use ($sentServiceIds) {
                    return [
                        'id'                 => $svc->id,
                        'service'            => $svc->service,
                        'service_start_date' => $svc->service_start_date,
                        'service_time'       => $svc->service_time,
                        'email_sent'         => in_array($svc->id, $sentServiceIds),
                    ];
                }),
            ]);

        } catch (\Exception $e) {
            \Log::error('Error fetching service email data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching service data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send hotel email request
     */
    public function sendHotelEmail(Request $request)
    {
        try {
            $request->validate([
                'hotel_id'       => 'required|integer',
                'booking_id'     => 'required|integer',
                'selected_rooms' => 'required|array',
                'selected_dates' => 'required|array',
            ]);

            $hotel = BookingHotel::with(['hotel', 'rooms.roomType', 'rooms.roomCategory', 'rooms.persons.person'])
                ->where('id', $request->hotel_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $hotel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hotel not found',
                ], 404);
            }

            // Get selected rooms data
            $selectedRooms = $hotel->rooms->whereIn('id', $request->selected_rooms)->map(function ($room) {
                return [
                    'type'     => $room->roomType->name ?? 'N/A',
                    'category' => $room->roomCategory->name ?? 'N/A',
                    'persons'  => $room->persons->map(function ($person) {
                        return $person->person->person_name ?? 'Unknown';
                    })->toArray(),
                ];
            })->toArray();

            // Get hotel emails (support multiple emails)
            $hotelEmails = $this->parseHotelEmails($hotel->hotel->emails);

            if (empty($hotelEmails)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid email addresses found for this hotel',
                ], 400);
            }

            // Send email to all hotel email addresses
            $emailSent    = false;
            $sentToEmails = [];

            foreach ($hotelEmails as $email) {
                try {
                    \Mail::to($email)->send(new \App\Mail\HotelEmailRequest(
                        $hotel,
                        $hotel->booking,
                        $selectedRooms,
                        $request->selected_dates
                    ));
                    $sentToEmails[] = $email;
                    $emailSent      = true;
                } catch (\Exception $e) {
                    \Log::error("Failed to send email to {$email}: " . $e->getMessage());
                }
            }

            if (! $emailSent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send email to any hotel email addresses',
                ], 500);
            }

            // Log email request
            \App\Models\BookingEmailRequest::create([
                'booking_id'      => $request->booking_id,
                'type'            => 'hotel',
                'item_id'         => $request->hotel_id,
                'selected_items'  => [
                    'rooms' => $request->selected_rooms,
                    'dates' => $request->selected_dates,
                ],
                'status'          => 'sent',
                'recipient_email' => implode(', ', $sentToEmails),
                'sent_at'         => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Hotel email request sent successfully',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error sending hotel email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error sending email: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Send service email request
     */
    public function sendServiceEmail(Request $request)
    {
        try {
            $request->validate([
                'service_id'        => 'required|integer',
                'booking_id'        => 'required|integer',
                'selected_services' => 'required|array',
            ]);

            $service = BookingService::with(['supplier', 'service'])
                ->where('id', $request->service_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found',
                ], 404);
            }

            // Get selected services data
            $selectedServices = BookingService::with(['service'])
                ->whereIn('id', $request->selected_services)
                ->get()
                ->map(function ($svc) {
                    return [
                        'name' => $svc->service->service_name ?? 'N/A',
                        'date' => $svc->service_start_date,
                        'time' => $svc->service_time,
                    ];
                })->toArray();

            // Get supplier emails (support multiple emails)
            $supplierEmails = $this->parseSupplierEmails($service->supplier, $service->supplier->user);

            if (empty($supplierEmails)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid email addresses found for this supplier',
                ], 400);
            }

            // Send email to all supplier email addresses
            $emailSent    = false;
            $sentToEmails = [];

            foreach ($supplierEmails as $email) {
                try {
                    \Mail::to($email)->send(new \App\Mail\ServiceEmailRequest(
                        $service,
                        $service->booking,
                        $selectedServices
                    ));
                    $sentToEmails[] = $email;
                    $emailSent      = true;
                } catch (\Exception $e) {
                    \Log::error("Failed to send email to {$email}: " . $e->getMessage());
                }
            }

            if (! $emailSent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send email to any supplier email addresses',
                ], 500);
            }

            // Log email request
            \App\Models\BookingEmailRequest::create([
                'booking_id'      => $request->booking_id,
                'type'            => 'service',
                'item_id'         => $request->service_id,
                'selected_items'  => [
                    'services' => $request->selected_services,
                ],
                'status'          => 'sent',
                'recipient_email' => implode(', ', $sentToEmails),
                'sent_at'         => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service email request sent successfully',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error sending service email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error sending email: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check email request status for hotels and services
     */
    public function checkEmailStatus(Request $request)
    {
        try {
            $request->validate([
                'booking_id' => 'required|integer',
                'type'       => 'required|in:hotel,service',
                'item_ids'   => 'required|array',
            ]);

            if ($request->type === 'hotel') {
                // For hotels, check room-level tracking
                $emailRequests = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                    ->where('type', 'hotel')
                    ->whereIn('item_id', $request->item_ids)
                    ->where('status', 'sent')
                    ->get();

                $status = [];
                foreach ($request->item_ids as $hotelId) {
                    $hotelEmails = $emailRequests->where('item_id', $hotelId);
                    $allRoomIds  = [];
                    $sentRoomIds = [];

                    // Get all rooms for this hotel
                    $hotel = BookingHotel::with('rooms')->find($hotelId);
                    if ($hotel) {
                        $allRoomIds = $hotel->rooms->pluck('id')->toArray();

                        // Get all rooms that have been included in emails
                        foreach ($hotelEmails as $email) {
                            if (isset($email->selected_items['rooms'])) {
                                $sentRoomIds = array_merge($sentRoomIds, $email->selected_items['rooms']);
                            }
                        }
                        $sentRoomIds = array_unique($sentRoomIds);
                    }

                    $status[$hotelId] = [
                        'has_emails'     => $hotelEmails->count() > 0,
                        'all_rooms_sent' => count($sentRoomIds) === count($allRoomIds) && count($allRoomIds) > 0,
                        'sent_rooms'     => $sentRoomIds,
                        'total_rooms'    => count($allRoomIds),
                        'sent_count'     => count($sentRoomIds),
                    ];
                }
            } else {
                // For services, use the original logic
                $emailRequests = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                    ->where('type', $request->type)
                    ->whereIn('item_id', $request->item_ids)
                    ->where('status', 'sent')
                    ->get()
                    ->keyBy('item_id');

                $status = [];
                foreach ($request->item_ids as $itemId) {
                    $status[$itemId] = $emailRequests->has($itemId);
                }
            }

            return response()->json([
                'success' => true,
                'status'  => $status,
            ]);

        } catch (\Exception $e) {
            \Log::error('Error checking email status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error checking email status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resend hotel email request
     */
    public function resendHotelEmail(Request $request)
    {
        try {
            $request->validate([
                'hotel_id'   => 'required|integer',
                'booking_id' => 'required|integer',
            ]);

            // Get the most recent email request for this hotel
            $emailRequest = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                ->where('type', 'hotel')
                ->where('item_id', $request->hotel_id)
                ->where('status', 'sent')
                ->orderBy('sent_at', 'desc')
                ->first();

            if (! $emailRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'No previous email request found for this hotel',
                ], 404);
            }

            // Get hotel data
            $hotel = BookingHotel::with(['hotel', 'rooms.roomType', 'rooms.roomCategory', 'rooms.persons.person'])
                ->where('id', $request->hotel_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $hotel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hotel not found',
                ], 404);
            }

            // Get the same rooms and dates from the original request
            $selectedRooms = $hotel->rooms->whereIn('id', $emailRequest->selected_items['rooms'])->map(function ($room) {
                return [
                    'type'     => $room->roomType->name ?? 'N/A',
                    'category' => $room->roomCategory->name ?? 'N/A',
                    'persons'  => $room->persons->map(function ($person) {
                        return $person->person->person_name ?? 'Unknown';
                    })->toArray(),
                ];
            })->toArray();

            // Get hotel emails (support multiple emails)
            $hotelEmails = $this->parseHotelEmails($hotel->hotel->emails);

            if (empty($hotelEmails)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid email addresses found for this hotel',
                ], 400);
            }

            // Resend email to all hotel email addresses
            $emailSent    = false;
            $sentToEmails = [];

            foreach ($hotelEmails as $email) {
                try {
                    \Mail::to($email)->send(new \App\Mail\HotelEmailRequest(
                        $hotel,
                        $hotel->booking,
                        $selectedRooms,
                        $emailRequest->selected_items['dates']
                    ));
                    $sentToEmails[] = $email;
                    $emailSent      = true;
                } catch (\Exception $e) {
                    \Log::error("Failed to resend email to {$email}: " . $e->getMessage());
                }
            }

            if (! $emailSent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to resend email to any hotel email addresses',
                ], 500);
            }

            // Create new email request record for resend
            \App\Models\BookingEmailRequest::create([
                'booking_id'      => $request->booking_id,
                'type'            => 'hotel',
                'item_id'         => $request->hotel_id,
                'selected_items'  => $emailRequest->selected_items,
                'status'          => 'sent',
                'recipient_email' => implode(', ', $sentToEmails),
                'sent_at'         => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Hotel email request resent successfully',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error resending hotel email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error resending email: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resend service email request
     */
    public function resendServiceEmail(Request $request)
    {
        try {
            $request->validate([
                'service_id' => 'required|integer',
                'booking_id' => 'required|integer',
            ]);

            // Get the most recent email request for this service
            $emailRequest = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                ->where('type', 'service')
                ->where('item_id', $request->service_id)
                ->where('status', 'sent')
                ->orderBy('sent_at', 'desc')
                ->first();

            if (! $emailRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'No previous email request found for this service',
                ], 404);
            }

            // Get service data
            $service = BookingService::with(['supplier', 'service'])
                ->where('id', $request->service_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found',
                ], 404);
            }

            // Get the same services from the original request
            $selectedServices = BookingService::with(['service'])
                ->whereIn('id', $emailRequest->selected_items['services'])
                ->get()
                ->map(function ($svc) {
                    return [
                        'name' => $svc->service->service_name ?? 'N/A',
                        'date' => $svc->service_start_date,
                        'time' => $svc->service_time,
                    ];
                })->toArray();

            // Get supplier emails (support multiple emails)
            $supplierEmails = $this->parseSupplierEmails($service->supplier, $service->supplier->user);

            if (empty($supplierEmails)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid email addresses found for this supplier',
                ], 400);
            }

            // Resend email to all supplier email addresses
            $emailSent    = false;
            $sentToEmails = [];

            foreach ($supplierEmails as $email) {
                try {
                    \Mail::to($email)->send(new \App\Mail\ServiceEmailRequest(
                        $service,
                        $service->booking,
                        $selectedServices
                    ));
                    $sentToEmails[] = $email;
                    $emailSent      = true;
                } catch (\Exception $e) {
                    \Log::error("Failed to resend email to {$email}: " . $e->getMessage());
                }
            }

            if (! $emailSent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to resend email to any supplier email addresses',
                ], 500);
            }

            // Create new email request record for resend
            \App\Models\BookingEmailRequest::create([
                'booking_id'      => $request->booking_id,
                'type'            => 'service',
                'item_id'         => $request->service_id,
                'selected_items'  => $emailRequest->selected_items,
                'status'          => 'sent',
                'recipient_email' => implode(', ', $sentToEmails),
                'sent_at'         => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service email request resent successfully',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error resending service email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error resending email: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resend hotel email request with selected rooms only
     */
    public function resendHotelEmailSelected(Request $request)
    {
        try {
            $request->validate([
                'hotel_id'         => 'required|integer',
                'booking_id'       => 'required|integer',
                'selected_rooms'   => 'required|array',
                'selected_rooms.*' => 'integer',
            ]);

            // Get hotel data
            $hotel = BookingHotel::with(['hotel', 'rooms.roomType', 'rooms.roomCategory', 'rooms.persons.person'])
                ->where('id', $request->hotel_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $hotel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hotel not found',
                ], 404);
            }

            // Get selected rooms data
            $selectedRooms = $hotel->rooms->whereIn('id', $request->selected_rooms)->map(function ($room) {
                return [
                    'type'     => $room->roomType->name ?? 'N/A',
                    'category' => $room->roomCategory->name ?? 'N/A',
                    'persons'  => $room->persons->map(function ($person) {
                        return $person->person->person_name ?? 'Unknown';
                    })->toArray(),
                ];
            })->toArray();

            // Get hotel emails (support multiple emails)
            $hotelEmails = $this->parseHotelEmails($hotel->hotel->emails);

            if (empty($hotelEmails)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid email addresses found for this hotel',
                ], 400);
            }

            // Get the original dates from the most recent email request
            $emailRequest = \App\Models\BookingEmailRequest::where('booking_id', $request->booking_id)
                ->where('type', 'hotel')
                ->where('item_id', $request->hotel_id)
                ->where('status', 'sent')
                ->orderBy('sent_at', 'desc')
                ->first();

            $dates = $emailRequest ? $emailRequest->selected_items['dates'] : [];

            // Send email with selected rooms only to all hotel email addresses
            $emailSent    = false;
            $sentToEmails = [];

            foreach ($hotelEmails as $email) {
                try {
                    \Mail::to($email)->send(new \App\Mail\HotelEmailRequest(
                        $hotel,
                        $hotel->booking,
                        $selectedRooms,
                        $dates
                    ));
                    $sentToEmails[] = $email;
                    $emailSent      = true;
                } catch (\Exception $e) {
                    \Log::error("Failed to send selected rooms email to {$email}: " . $e->getMessage());
                }
            }

            if (! $emailSent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send email to any hotel email addresses',
                ], 500);
            }

            // Create new email request record for resend
            \App\Models\BookingEmailRequest::create([
                'booking_id'      => $request->booking_id,
                'type'            => 'hotel',
                'item_id'         => $request->hotel_id,
                'selected_items'  => [
                    'rooms' => $request->selected_rooms,
                    'dates' => $dates,
                ],
                'status'          => 'sent',
                'recipient_email' => implode(', ', $sentToEmails),
                'sent_at'         => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Hotel email request resent successfully for selected rooms',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error resending hotel email with selected rooms: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error resending email: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Resend service email request with selected services only
     */
    public function resendServiceEmailSelected(Request $request)
    {
        try {
            $request->validate([
                'service_id'          => 'required|integer',
                'booking_id'          => 'required|integer',
                'selected_services'   => 'required|array',
                'selected_services.*' => 'integer',
            ]);

            // Get service data
            $service = BookingService::with(['supplier', 'service'])
                ->where('id', $request->service_id)
                ->where('booking_id', $request->booking_id)
                ->first();

            if (! $service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found',
                ], 404);
            }

            // Get selected services data
            $selectedServices = BookingService::with(['service'])
                ->whereIn('id', $request->selected_services)
                ->get()
                ->map(function ($svc) {
                    return [
                        'name' => $svc->service->service_name ?? 'N/A',
                        'date' => $svc->service_start_date,
                        'time' => $svc->service_time,
                    ];
                })->toArray();

            // Get supplier emails (support multiple emails)
            $supplierEmails = $this->parseSupplierEmails($service->supplier, $service->supplier->user);

            if (empty($supplierEmails)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No valid email addresses found for this supplier',
                ], 400);
            }

            // Send email with selected services only to all supplier email addresses
            $emailSent    = false;
            $sentToEmails = [];

            foreach ($supplierEmails as $email) {
                try {
                    \Mail::to($email)->send(new \App\Mail\ServiceEmailRequest(
                        $service,
                        $service->booking,
                        $selectedServices
                    ));
                    $sentToEmails[] = $email;
                    $emailSent      = true;
                } catch (\Exception $e) {
                    \Log::error("Failed to send selected services email to {$email}: " . $e->getMessage());
                }
            }

            if (! $emailSent) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to send email to any supplier email addresses',
                ], 500);
            }

            // Create new email request record for resend
            \App\Models\BookingEmailRequest::create([
                'booking_id'      => $request->booking_id,
                'type'            => 'service',
                'item_id'         => $request->service_id,
                'selected_items'  => [
                    'services' => $request->selected_services,
                ],
                'status'          => 'sent',
                'recipient_email' => implode(', ', $sentToEmails),
                'sent_at'         => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service email request resent successfully for selected services',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error resending service email with selected services: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error resending email: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Parse hotel emails from comma-separated string
     */
    private function parseHotelEmails($emailsString)
    {
        if (empty($emailsString)) {
            return [];
        }

        // Split by comma and clean up
        $emails = array_map('trim', explode(',', $emailsString));

        // Filter out empty strings and validate emails
        $validEmails = [];
        foreach ($emails as $email) {
            if (! empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $validEmails[] = $email;
            }
        }

        return $validEmails;
    }

    /**
     * Parse supplier emails from supplier email and user contact emails
     */
    private function parseSupplierEmails($supplier, $user)
    {
        $emails = [];

        // Add supplier's main email
        if (! empty($supplier->email) && filter_var($supplier->email, FILTER_VALIDATE_EMAIL)) {
            $emails[] = $supplier->email;
        }

        // Add user's contact emails
        if ($user && $user->hasContactEmails()) {
            $contactEmails = $user->getContactEmailsArray();
            foreach ($contactEmails as $email) {
                if (! empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $email;
                }
            }
        }

        // Remove duplicates and return
        return array_unique($emails);
    }

}
