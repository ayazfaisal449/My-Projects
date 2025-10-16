<?php
namespace App\Http\Controllers\Admin\Hotels;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\BookingHotel;
use App\Models\City;
use App\Models\Country;
use App\Models\Hotel;
use App\Models\HotelPeriod;
use App\Models\HotelRoom;
use App\Models\PaymentMethod;
use App\Models\RoomCategory;
use App\Models\RoomType;
use App\Models\State;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class HotelsController extends Controller
{
    /**
     * Ensure upload directory exists
     */
    private function ensureUploadDirectoryExists($type = 'hotel-images')
    {
        $uploadPath = public_path('portal/assets/upload/' . $type);
        if (! file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        return $uploadPath;
    }

    public function index()
    {
        $data = [
            'hotels'          => Hotel::all(),
            'category'        => RoomCategory::count() ?? 0,
            'type'            => RoomType::count() ?? 0,
            'total_hotels'    => Hotel::count() ?? 0,
            'active_hotels'   => Hotel::where('status', 'Active')->count() ?? 0,
            'inactive_hotels' => Hotel::where('status', 'In-active')->count() ?? 0,
        ];
        return view('admin.hotels.index', $data);
    }

    public function hotelsNotConfirmed(): \Illuminate\Contracts\View\Factory  | \Illuminate\Contracts\View\View  | \Illuminate\Contracts\Foundation\Application
    {
        return view('admin.dashboard.hotels_not_confirmed');
    }

    public function create()
    {
        $data = [
            'countries'       => Country::orderBy('name', 'asc')->get(),
            'cities'          => City::select('id', 'name')->get(),
            'states'          => State::select('id', 'name', 'country_id')->get(),
            'room_categories' => RoomCategory::orderBy('name', 'asc')->get(),
            'room_types'      => RoomType::orderBy('name', 'asc')->get(),
            'payment_methods' => PaymentMethod::all(),
        ];
        return view('admin.hotels.create', $data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'payment_method_id' => 'required',
                'name'              => 'required|string|max:255',
                'email'             => 'required|string',
                'contact_no'        => 'required|digits_between:10,15',
                'room_category_id'  => 'required',
                'room_type_id'      => 'required',
                'country_id'        => 'required',
                'state_id'          => 'nullable',
                'city_id'           => 'required',
                'address'           => 'required|string',
                'check_in_time'     => 'required|date_format:H:i',
                'check_out_time'    => 'required|date_format:H:i',
                'add_ons'           => 'required|array',
                'payment'           => 'required|array',
                'allow_access'      => 'required|in:Yes,No',
                'status'            => 'required|in:Active,In-active',
            ],
            [
                'payment_method_id.required' => 'Please select a payment method.',
                'name.required'              => 'Hotel name is required.',
                'email.required'             => 'Email is required.',
                'email.string'               => 'Please enter valid email addresses.',
                'contact_no.required'        => 'Contact number is required.',
                'contact_no.digits_between'  => 'Contact number must be between 10 to 15 digits.',
                'room_category_id.required'  => 'Please select at least one room category.',
                'room_type_id.required'      => 'Please select at least one room type.',
                'country_id.required'        => 'Please select a country.',
                'state_id.required'          => 'Please select a state.',
                'city_id.required'           => 'Please select a city.',
                'address.required'           => 'Address is required.',
                'check_in_time.required'     => 'Check-in time is required.',
                'check_in_time.date_format'  => 'Check-in time must be in HH:MM format.',
                'check_out_time.required'    => 'Check-out time is required.',
                'check_out_time.date_format' => 'Check-out time must be in HH:MM format.',
                'add_ons.required'           => 'Please select at least one add-on.',
                'payment.required'           => 'Please select a payment method.',
                'allow_access.required'      => 'Please specify if access is allowed.',
                'status.required'            => 'Please select the hotel status.',
            ],
        );

        // Custom validation for multiple emails
        if ($request->email) {
            $emails = array_map('trim', explode(',', $request->email));
            foreach ($emails as $email) {
                if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return back()->withErrors(['email' => 'Please enter valid email addresses separated by commas.'])->withInput();
                }
            }
        }

        try {
            DB::beginTransaction();

            $hotel                    = new Hotel();
            $hotel->payment_method_id = $request->payment_method_id ? Crypt::decrypt($request->payment_method_id) : null;
            $hotel->name              = $request->name;
            $hotel->emails            = $request->email;
            $hotel->contact_no        = $request->contact_no;
            $hotel->hotel_website     = $request->hotel_website;

            // Handle image upload
            if ($request->hasFile('image')) {
                $image     = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();

                // Ensure directory exists
                $uploadPath = $this->ensureUploadDirectoryExists('hotel-images');

                $image->move($uploadPath, $imageName);
                $hotel->image = $imageName;
            }

            $hotel->country_id     = $request->country_id ? Crypt::decrypt($request->country_id) : null;
            $hotel->state_id       = $request->state_id ? Crypt::decrypt($request->state_id) : null;
            $hotel->city_id        = $request->city_id ? Crypt::decrypt($request->city_id) : null;
            $hotel->address        = $request->address;
            $hotel->check_in_time  = $request->check_in_time;
            $hotel->check_out_time = $request->check_out_time;
            $hotel->notes          = $request->notes;
            $hotel->add_ons        = json_encode($request->add_ons);
            $hotel->payment        = json_encode($request->payment);
            $hotel->allow_access   = $request->allow_access;
            $hotel->status         = $request->status;
            $hotel->pix_code       = $request->pix_code;
            $hotel->account_detail = $request->account_detail;
            $hotel->added_by       = auth()->id();
            $hotel->save();

            // Handle room categories - allow empty selection
            $roomCategoryIds = $request->room_category_id ?
            collect($request->room_category_id)->map(fn($id) => Crypt::decrypt($id)) :
            collect();
            $hotel->roomCategories()->sync($roomCategoryIds);

            // Handle room types - allow empty selection
            $roomTypeIds = $request->room_type_id ?
            collect($request->room_type_id)->map(fn($id) => Crypt::decrypt($id)) :
            collect();

            // Debug: Log room type data
            Log::info('Room Type Data Debug', [
                'request_room_type_id'  => $request->room_type_id,
                'room_type_ids_to_sync' => $roomTypeIds->toArray(),
                'hotel_id'              => $hotel->id,
            ]);

            $hotel->roomTypes()->sync($roomTypeIds);

            // Handle room category-type relationships
            $this->saveRoomCategoryTypeRelationships($hotel, $request, false);

            foreach ($request->periods as $periodIndex => $period) {
                $hotelPeriod           = new HotelPeriod();
                $hotelPeriod->hotel_id = $hotel->id;
                $hotelPeriod->name     = $period['name'];
                $hotelPeriod->from     = $period['from_date'];
                $hotelPeriod->to       = $period['to_date'];
                $hotelPeriod->save();

                if (isset($period['rooms']) && is_array($period['rooms'])) {
                    foreach ($period['rooms'] as $roomData) {
                        $hotelRoom                   = new HotelRoom();
                        $hotelRoom->hotel_id         = $hotel->id;
                        $hotelRoom->room_type_id     = Crypt::decrypt($roomData['type_id']);
                        $hotelRoom->room_category_id = Crypt::decrypt($roomData['category_id']);
                        $hotelRoom->price            = $roomData['price'];
                        $hotelRoom->extra            = $roomData['extra'] ?? null;
                        $hotelRoom->discount_type    = $roomData['discount_type'] ?? 'Percentage';
                        $hotelRoom->hotel_period_id  = $hotelPeriod->id;
                        $hotelRoom->save();
                    }
                }
            }

            DB::commit();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Hotel added successfully.');
            $response['redirect_url'] = route('admin.hotels.edit', Crypt::encrypt($hotel->id));
            // Preserve active tab if provided
            if ($request->has('active_tab')) {
                $response['redirect_url'] .= '#' . $request->active_tab;
            }
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Service creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Hotels information. Please try again later.');
            return response()->json($response);
        }
    }

    public function edit(Request $request, $id)
    {
        $hotel_id = Crypt::decrypt($id);
        $hotel    = Hotel::findOrFail($hotel_id);

        $data = [
            'countries'          => Country::orderBy('name', 'asc')->get(),
            'cities'             => City::select('id', 'name')->get(),
            'states'             => State::select('id', 'name', 'country_id')->get(),
            'room_categories'    => RoomCategory::orderBy('name', 'asc')->get(),
            'room_types'         => RoomType::orderBy('name', 'asc')->get(),
            'payment_methods'    => PaymentMethod::all(),
            'hotel'              => $hotel,
            'hotel_periods'      => $hotel->periods,
            'hotel_period_group' => $hotel->periods->groupBy('name'),
        ];

        return view('admin.hotels.edit', $data);
    }

    public function rates(Request $request, $id)
    {
        $hotel_id = Crypt::decrypt($id);
        $hotel    = Hotel::findOrFail($hotel_id);

        $data = [
            'countries'          => Country::orderBy('name', 'asc')->get(),
            'room_categories'    => RoomCategory::orderBy('name', 'asc')->get(),
            'room_types'         => RoomType::orderBy('name', 'asc')->get(),
            'states'             => State::all(),
            'payment_methods'    => PaymentMethod::all(),
            'hotel'              => $hotel,
            'hotel_periods'      => $hotel->periods,
            'hotel_period_group' => $hotel->periods->groupBy('name'),
            'rates_only'         => true, // Flag to indicate rates-only mode
        ];

        return view('admin.hotels.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $url      = $request->fullUrl();
        $hotel_id = Crypt::decrypt($id);
        $hotel    = Hotel::findOrFail($hotel_id);

        // Check if this is a rates-only update
        $isRatesOnly = str_contains($url, 'save-rates');

        // Different validation rules for rates-only vs full update
        $validationRules = [
            'hotel_periods' => 'required|json',
        ];

        if (! $isRatesOnly) {
            // Full hotel update - require all fields
            $validationRules = array_merge($validationRules, [
                'payment_method_id' => 'required',
                'name'              => 'required|string|max:255',
                'email'             => 'required|string',
                'contact_no'        => 'required|digits_between:10,15',
                'room_category_id'  => 'required|array',
                'room_type_id'      => 'required|array',
                'country_id'        => 'required',
                'state_id'          => 'nullable',
                'city_id'           => 'required',
                'address'           => 'required|string',
                'check_in_time'     => 'required|date_format:H:i',
                'check_out_time'    => 'required|date_format:H:i',
                'add_ons'           => 'required|array',
                'payment'           => 'required|array',
                'allow_access'      => 'required|in:Yes,No',
                'status'            => 'required|in:Active,In-active',
            ]);
        }

        $validated = $request->validate($validationRules,
            [
                'payment_method_id.required' => 'Please select a payment method.',
                'name.required'              => 'Hotel name is required.',
                'email.required'             => 'Email is required.',
                'email.string'               => 'Please enter valid email addresses.',
                'contact_no.required'        => 'Contact number is required.',
                'contact_no.digits_between'  => 'Contact number must be between 10 to 15 digits.',
                'hotel_website.required'     => 'Hotel website is required.',
                'hotel_website.url'          => 'Please enter a valid URL.',
                'room_category_id.required'  => 'Please select at least one room category.',
                'room_type_id.required'      => 'Please select at least one room type.',
                'country_id.required'        => 'Please select a country.',
                'state_id.required'          => 'Please select a state.',
                'city_id.required'           => 'Please select a city.',
                'address.required'           => 'Address is required.',
                'check_in_time.required'     => 'Check-in time is required.',
                'check_in_time.date_format'  => 'Check-in time must be in HH:MM format.',
                'check_out_time.required'    => 'Check-out time is required.',
                'check_out_time.date_format' => 'Check-out time must be in HH:MM format.',
                'add_ons.required'           => 'Please select at least one add-on.',
                'payment.required'           => 'Please select a payment method.',
                'allow_access.required'      => 'Please specify if access is allowed.',
                'status.required'            => 'Please select the hotel status.',
                'hotel_periods.required'     => 'Period and pricing data is missing.',
                'hotel_periods.json'         => 'Period and pricing data is not valid JSON.',
            ],
        );

        // Custom validation for multiple emails
        if ($request->email) {
            $emails = array_map('trim', explode(',', $request->email));
            foreach ($emails as $email) {
                if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return back()->withErrors(['email' => 'Please enter valid email addresses separated by commas.'])->withInput();
                }
            }
        }

        try {
            DB::beginTransaction();

            // Only update hotel basic info for full updates (not rates-only)
            if (! $isRatesOnly) {
                $hotel->payment_method_id = $request->payment_method_id ? Crypt::decrypt($request->payment_method_id) : null;
                $hotel->name              = $request->name;
                $hotel->emails            = $request->email;
                $hotel->contact_no        = $request->contact_no;
                $hotel->hotel_website     = $request->hotel_website;

                // Handle image upload
                if ($request->hasFile('image')) {
                    // Delete old image if exists
                    if ($hotel->image && file_exists(public_path("portal/assets/upload/hotel-images/{$hotel->image}"))) {
                        File::delete(public_path("portal/assets/upload/hotel-images/{$hotel->image}"));
                    }

                    $image     = $request->file('image');
                    $imageName = time() . '_' . $image->getClientOriginalName();

                    // Ensure directory exists
                    $uploadPath = $this->ensureUploadDirectoryExists('hotel-images');

                    $image->move($uploadPath, $imageName);
                    $hotel->image = $imageName;
                }

                $hotel->country_id     = $request->country_id ? Crypt::decrypt($request->country_id) : null;
                $hotel->state_id       = $request->state_id ? Crypt::decrypt($request->state_id) : null;
                $hotel->city_id        = $request->city_id ? Crypt::decrypt($request->city_id) : null;
                $hotel->address        = $request->address;
                $hotel->check_in_time  = $request->check_in_time;
                $hotel->check_out_time = $request->check_out_time;
                $hotel->notes          = $request->notes;
                $hotel->add_ons        = json_encode($request->add_ons);
                $hotel->payment        = json_encode($request->payment);
                $hotel->allow_access   = $request->allow_access;
                $hotel->status         = $request->status;
                $hotel->pix_code       = $request->pix_code;
                $hotel->account_detail = $request->account_detail;
                $hotel->save();

                // Handle room categories - allow empty selection (deselection)
                $roomCategoryIds = $request->room_category_id ?
                collect($request->room_category_id)->map(fn($id) => Crypt::decrypt($id)) :
                collect();
                $hotel->roomCategories()->sync($roomCategoryIds);

                // Handle room types - allow empty selection (deselection)
                $roomTypeIds = $request->room_type_id ?
                collect($request->room_type_id)->map(fn($id) => Crypt::decrypt($id)) :
                collect();

                // Debug: Log room type data for update
                Log::info('Room Type Update Debug', [
                    'request_room_type_id'  => $request->room_type_id,
                    'room_type_ids_to_sync' => $roomTypeIds->toArray(),
                    'hotel_id'              => $hotel->id,
                ]);

                $hotel->roomTypes()->sync($roomTypeIds);

                // Handle room category-type relationships
                $this->saveRoomCategoryTypeRelationships($hotel, $request, true);
            }

            // Only clean up room categories/types for full updates
            if (! $isRatesOnly) {
                HotelRoom::where('hotel_id', $hotel->id)
                    ->where(function ($query) use ($roomCategoryIds, $roomTypeIds) {
                        $query->whereNotIn('room_category_id', $roomCategoryIds)->orWhereNotIn('room_type_id', $roomTypeIds);
                    })
                    ->delete();
            }

            // Handle removed combinations (explicitly removed by user with confirmation)
            if (isset($request->removed_combinations) && ! empty($request->removed_combinations)) {
                $removedCombinations = json_decode($request->removed_combinations, true);
                if (is_array($removedCombinations)) {
                    $deletedCount = 0;

                    foreach ($removedCombinations as $combo) {
                        if (isset($combo['categoryId']) && isset($combo['typeId'])) {
                            try {
                                // Decrypt the encrypted IDs to get the actual integer IDs
                                $categoryId = Crypt::decrypt($combo['categoryId']);
                                $typeId     = Crypt::decrypt($combo['typeId']);

                                $deleted = HotelRoom::where('hotel_id', $hotel->id)
                                    ->where('room_category_id', $categoryId)
                                    ->where('room_type_id', $typeId)
                                    ->delete();

                                $deletedCount += $deleted;

                                Log::info('Deleted pricing data for removed combination', [
                                    'hotel_id'      => $hotel->id,
                                    'category_id'   => $categoryId,
                                    'type_id'       => $typeId,
                                    'category_name' => $combo['categoryName'] ?? 'Unknown',
                                    'type_name'     => $combo['typeName'] ?? 'Unknown',
                                    'deleted_count' => $deleted,
                                ]);
                            } catch (\Exception $e) {
                                Log::error('Failed to decrypt IDs for removed combination', [
                                    'hotel_id'              => $hotel->id,
                                    'encrypted_category_id' => $combo['categoryId'],
                                    'encrypted_type_id'     => $combo['typeId'],
                                    'error'                 => $e->getMessage(),
                                ]);
                            }
                        }
                    }

                    Log::info('Total removed combinations processed', [
                        'hotel_id'           => $hotel->id,
                        'total_deleted'      => $deletedCount,
                        'combinations_count' => count($removedCombinations),
                    ]);
                }
            }

            $periodsData = json_decode($request->hotel_periods, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Hotel information. Please try again later.');
                return response()->json($response);
            }

            $processedPeriodIds = [];

            foreach ($periodsData as $periodData) {
                $hotelPeriod    = null;
                $activePeriodId = null;
                $period_id      = null;

                if (isset($periodData['period_id'])) {
                    $period_id = Crypt::decrypt($periodData['period_id']);
                }

                if (isset($periodData['delete']) && $periodData['delete'] === true && $period_id) {
                    $periodToDelete = HotelPeriod::where('hotel_id', $hotel->id)->find($period_id);
                    if ($periodToDelete) {
                        HotelRoom::where('hotel_period_id', $periodToDelete->id)->delete();
                        $periodToDelete->delete();
                    }
                    continue;
                }

                if (isset($periodData['is_new']) && $periodData['is_new'] === false && $period_id) {
                    $hotelPeriod       = HotelPeriod::where('hotel_id', $hotel->id)->findOrFail($period_id);
                    $hotelPeriod->name = $periodData['name'];
                    $hotelPeriod->from = $periodData['from_date'];
                    $hotelPeriod->to   = $periodData['to_date'];
                    $hotelPeriod->save();
                    $activePeriodId = $hotelPeriod->id;
                } elseif (isset($periodData['is_new']) && $periodData['is_new'] === true) {
                    $hotelPeriod           = new HotelPeriod();
                    $hotelPeriod->hotel_id = $hotel->id;
                    $hotelPeriod->name     = $periodData['name'];
                    $hotelPeriod->from     = $periodData['from_date'];
                    $hotelPeriod->to       = $periodData['to_date'];
                    $hotelPeriod->save();
                    $activePeriodId = $hotelPeriod->id;
                }

                if ($hotelPeriod && $activePeriodId) {
                    $processedPeriodIds[] = $activePeriodId;

                    if (isset($periodData['rooms']) && is_array($periodData['rooms'])) {
                        $existingRoomIdsForCurrentPeriod  = $hotelPeriod->rooms()->pluck('id')->toArray();
                        $processedRoomIdsForCurrentPeriod = [];

                        foreach ($periodData['rooms'] as $roomData) {
                            $decryptedCategoryId = Crypt::decrypt($roomData['category_id']);
                            $decryptedTypeId     = Crypt::decrypt($roomData['type_id']);
                            $price               = $roomData['price'];
                            $extra               = $roomData['extra'] ?? null;

                            if (isset($roomData['status']) && $roomData['status'] === 'existing' && isset($roomData['room_id'])) {
                                $decryptedRoomId = Crypt::decrypt($roomData['room_id']);
                                $hotelRoom       = HotelRoom::where('hotel_period_id', $hotelPeriod->id)->find($decryptedRoomId);
                                if ($hotelRoom) {
                                    $hotelRoom->price = $price;
                                    $hotelRoom->extra = $extra;
                                    $hotelRoom->save();
                                    $processedRoomIdsForCurrentPeriod[] = $hotelRoom->id;
                                }
                            } elseif (isset($roomData['status']) && $roomData['status'] === 'new') {
                                $hotelRoom                   = new HotelRoom();
                                $hotelRoom->hotel_id         = $hotelPeriod->hotel_id;
                                $hotelRoom->hotel_period_id  = $hotelPeriod->id;
                                $hotelRoom->room_category_id = $decryptedCategoryId;
                                $hotelRoom->room_type_id     = $decryptedTypeId;
                                $hotelRoom->price            = $price;
                                $hotelRoom->extra            = $extra;
                                $hotelRoom->save();
                            }
                        }

                        $roomIdsToDelete = array_diff($existingRoomIdsForCurrentPeriod, $processedRoomIdsForCurrentPeriod);
                        if (! empty($roomIdsToDelete)) {
                            HotelRoom::whereIn('id', $roomIdsToDelete)->where('hotel_period_id', $hotelPeriod->id)->delete();
                        }
                    }
                }
            }

            DB::commit();

            if (str_contains($url, 'save-rates')) {
                $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Rates info updated successfully.');
            } else {
                $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Hotel updated successfully.');
                $response['redirect_url'] = route('admin.hotels.edit', $id);
                // Preserve active tab if provided
                if ($request->has('active_tab')) {
                    $response['redirect_url'] .= '#' . $request->active_tab;
                }
            }
            return response()->json($response);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Hotel update failed', ['hotel_id' => $hotel_id, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Hotel information. Please try again later.');
            return response()->json($response, 500);
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $hotel_id = Crypt::decrypt($id);
            $hotel    = Hotel::findOrFail($hotel_id);

            $periodIds = $hotel->periods()->pluck('id');

            HotelRoom::whereIn('hotel_period_id', $periodIds)->delete();
            HotelPeriod::where('hotel_id', $hotel->id)->delete();
            $hotel->delete();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Hotel removed successfully.');

            DB::commit();
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to remove the Hotel. Please try again later.');
            Log::info('The system is unable to remove the Hotel. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function bookings(Request $request, $id)
    {
        $hotel_id = Crypt::decrypt($id);
        $hotel    = Hotel::findOrFail($hotel_id);

        $data = [
            'hotel' => $hotel,
        ];

        return view('admin.hotels.bookings', $data);
    }

    public function searchBookings(Request $request, $id)
    {
        try {
            $hotel_id = Crypt::decrypt($id);
            $hotel    = Hotel::findOrFail($hotel_id);

            // Log the request parameters for debugging
            Log::info('Hotel bookings search request', [
                'hotel_id'       => $hotel_id,
                'request_params' => $request->all(),
            ]);

            $query = BookingHotel::with([
                'booking' => function ($q) {
                    $q->with(['tourOperator', 'persons', 'trip']);
                },
            ])
                ->where('hotel_id', $hotel_id);

            // Apply search filters
            if ($request->filled('customer_name')) {
                $customerName = $request->customer_name;
                $query->whereHas('booking', function ($q) use ($customerName) {
                    $q->where('contact_name', 'like', "%{$customerName}%")
                        ->orWhereHas('tourOperator', function ($subQ) use ($customerName) {
                            $subQ->where('name', 'like', "%{$customerName}%");
                        });
                });
            }

            if ($request->filled('start_date')) {
                $query->whereHas('booking', function ($q) use ($request) {
                    $q->where('created_at', '>=', $request->start_date . ' 00:00:00');
                });
            }

            if ($request->filled('end_date')) {
                $query->whereHas('booking', function ($q) use ($request) {
                    $q->where('created_at', '<=', $request->end_date . ' 23:59:59');
                });
            }

            if ($request->filled('allotment_only') && $request->allotment_only) {
                // Temporary implementation: filter by booking ID (odd numbers as mock allotment)
                // Replace this with actual allotment field when available
                $query->whereRaw('MOD(booking_id, 2) = 1');
            }

            // Pagination
            $perPage  = 20;
            $page     = $request->get('page', 1);
            $bookings = $query->paginate($perPage, ['*'], 'page', $page);

            // Format results
            $formattedBookings = $bookings->map(function ($bookingHotel) {
                $booking = $bookingHotel->booking;

                // Skip if no booking found
                if (! $booking) {
                    return null;
                }

                $guestCount = $booking->persons ? $booking->persons->count() : 0;

                return [
                    'booking_id'         => Crypt::encrypt($booking->id),
                    'trip_id'            => Crypt::encrypt($booking->trip_id), // This is what we need for the edit link
                    'contact_name'       => $booking->contact_name ?? '-',
                    'tour_operator_name' => $booking->tourOperator ? $booking->tourOperator->name : '-',
                    'booking_date'       => $booking->created_at ? \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') : '-',
                    'check_out_date'     => $bookingHotel->check_out_date ? \Carbon\Carbon::parse($bookingHotel->check_out_date)->format('d/m/Y') : '-',
                    'room_category'      => '-', // You may need to add this relationship
                    'room_type'          => '-', // You may need to add this relationship
                    'guest_count'        => $guestCount,
                    'is_allotment'       => ($booking->id % 2 == 1), // Temporary mock: odd booking IDs are allotment
                ];
            })->filter(); // Remove null entries

            return response()->json([
                'success'      => true,
                'bookings'     => $formattedBookings,
                'total'        => $bookings->total(),
                'current_page' => $bookings->currentPage(),
                'last_page'    => $bookings->lastPage(),
            ]);

        } catch (\Exception $e) {
            Log::error('Error searching hotel bookings: ' . $e->getMessage(), [
                'hotel_id'       => $hotel_id ?? 'unknown',
                'request_params' => $request->all(),
                'trace'          => $e->getTraceAsString(),
            ]);

            // Return more detailed error for debugging
            return response()->json([
                'success'       => false,
                'message'       => 'An error occurred while searching bookings. Please try again.',
                'error_details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function allHotelsAgenda()
    {
        $hotels = Hotel::where('status', 'Active')->orderBy('name')->get();
        return view('admin.hotels.all-agenda', compact('hotels'));
    }

    public function searchAllHotelsBookings(Request $request)
    {
        try {
            $query = BookingHotel::with(['booking', 'hotel', 'booking.tourOperator']);

            // Filter by hotel if specified
            if ($request->filled('hotel_id')) {
                $hotel_id = Crypt::decrypt($request->hotel_id);
                $query->where('hotel_id', $hotel_id);
            }

            // Filter by customer name or tour operator
            if ($request->filled('customer_name')) {
                $searchTerm = $request->customer_name;
                $query->whereHas('booking', function ($q) use ($searchTerm) {
                    $q->where('contact_name', 'like', "%{$searchTerm}%")
                        ->orWhereHas('tourOperator', function ($subQ) use ($searchTerm) {
                            $subQ->where('name', 'like', "%{$searchTerm}%");
                        });
                });
            }

            // Filter by booking date range
            if ($request->filled('start_date')) {
                $query->whereHas('booking', function ($q) use ($request) {
                    $q->whereDate('created_at', '>=', $request->start_date);
                });
            }

            if ($request->filled('end_date')) {
                $query->whereHas('booking', function ($q) use ($request) {
                    $q->whereDate('created_at', '<=', $request->end_date);
                });
            }

            $bookings = $query->orderBy('created_at', 'desc')->paginate(20);

            $formattedBookings = $bookings->getCollection()->map(function ($bookingHotel) {
                $booking = $bookingHotel->booking;
                $hotel   = $bookingHotel->hotel;

                if (! $booking || ! $hotel) {
                    return null;
                }

                // Count guests
                $guestCount = $booking->bookingGuests()->count();

                return [
                    'id'                 => $booking->id,
                    'hotel_name'         => $hotel->name,
                    'hotel_id'           => Crypt::encrypt($hotel->id),
                    'contact_name'       => $booking->contact_name ?? '-',
                    'tour_operator_name' => $booking->tourOperator ? $booking->tourOperator->name : '-',
                    'booking_date'       => $booking->created_at ? \Carbon\Carbon::parse($booking->created_at)->format('d/m/Y') : '-',
                    'check_in_date'      => $bookingHotel->check_in_date ? \Carbon\Carbon::parse($bookingHotel->check_in_date)->format('d/m/Y') : '-',
                    'check_out_date'     => $bookingHotel->check_out_date ? \Carbon\Carbon::parse($bookingHotel->check_out_date)->format('d/m/Y') : '-',
                    'room_category'      => '-', // You may need to add this relationship
                    'room_type'          => '-', // You may need to add this relationship
                    'guest_count'        => $guestCount,
                    'is_allotment'       => ($booking->id % 2 == 1), // Temporary mock: odd booking IDs are allotment
                ];
            })->filter(); // Remove null entries

            return response()->json([
                'success'      => true,
                'bookings'     => $formattedBookings,
                'total'        => $bookings->total(),
                'current_page' => $bookings->currentPage(),
                'last_page'    => $bookings->lastPage(),
            ]);

        } catch (\Exception $e) {
            Log::error('Error searching all hotels bookings: ' . $e->getMessage(), [
                'request_params' => $request->all(),
                'trace'          => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success'       => false,
                'message'       => 'An error occurred while searching bookings. Please try again.',
                'error_details' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleStatus(Request $request)
    {
        try {
            $request->validate([
                'hotel_id' => 'required|string',
                'status'   => 'required|string|in:Active,In-active',
            ]);

            $hotel_id = Crypt::decrypt($request->hotel_id);
            $hotel    = Hotel::findOrFail($hotel_id);

            $hotel->status = $request->status;
            $hotel->save();

            return response()->json([
                'success' => true,
                'message' => 'Hotel status updated successfully.',
                'status'  => $hotel->status,
            ]);

        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid hotel ID format.',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Error toggling hotel status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating hotel status. Please try again later.',
            ], 500);
        }
    }

    /**
     * Save room category-type relationships for a hotel
     */
    private function saveRoomCategoryTypeRelationships($hotel, $request, $isUpdate = false)
    {
        // Get current categories before update (only for updates)
        $currentCategoryIds = $isUpdate ? $hotel->roomCategories()->pluck('room_categories.id')->toArray() : [];

        // dd($request->all());
        // Clear existing relationships using direct DB query to ensure it works
        $existingCount = DB::table('hotel_room_category_types')
            ->where('hotel_id', $hotel->id)
            ->count();

        DB::table('hotel_room_category_types')
            ->where('hotel_id', $hotel->id)
            ->delete();

        Log::info('Cleared existing relationships', [
            'hotel_id'      => $hotel->id,
            'deleted_count' => $existingCount,
        ]);

        $relationshipCount = 0;

        // Debug: Log all request data to see what's being received
        Log::info('Hotel update request data', [
            'hotel_id'                 => $hotel->id,
            'has_room_relationships'   => $request->has('room_relationships'),
            'room_relationships_value' => $request->input('room_relationships'),
            'all_request_keys'         => array_keys($request->all()),
        ]);

        // Check if we have structured relationship data from frontend
        if ($request->has('room_relationships')) {
            $roomRelationships = json_decode($request->room_relationships, true);

            if (is_array($roomRelationships)) {
                Log::info('Processing structured room relationships', [
                    'hotel_id'      => $hotel->id,
                    'relationships' => $roomRelationships,
                ]);

                foreach ($roomRelationships as $relationship) {
                    $categoryId = Crypt::decrypt($relationship['category_id']);

                    foreach ($relationship['types'] as $type) {
                        $typeId = Crypt::decrypt($type['id']);

                        $hotel->roomCategoryTypes()->create([
                            'room_category_id' => $categoryId,
                            'room_type_id'     => $typeId,
                        ]);
                        $relationshipCount++;
                    }
                }
            }
        } else {
            // Fallback to old method for backward compatibility
            $selectedCategories = $request->room_category_id ?
            collect($request->room_category_id)->map(fn($id) => Crypt::decrypt($id)) :
            collect();

            $selectedTypes = $request->room_type_id ?
            collect($request->room_type_id)->map(fn($id) => Crypt::decrypt($id)) :
            collect();

            Log::info('Using fallback method - creating all combinations', [
                'hotel_id'            => $hotel->id,
                'selected_categories' => $selectedCategories->toArray(),
                'selected_types'      => $selectedTypes->toArray(),
            ]);

            // Create relationships for each category-type combination
            foreach ($selectedCategories as $categoryId) {
                foreach ($selectedTypes as $typeId) {
                    $hotel->roomCategoryTypes()->create([
                        'room_category_id' => $categoryId,
                        'room_type_id'     => $typeId,
                    ]);
                    $relationshipCount++;
                }
            }
        }

        Log::info('Created room category-type relationships', [
            'hotel_id'           => $hotel->id,
            'relationship_count' => $relationshipCount,
        ]);

        // After saving relationships, check for new categories and add them to existing periods (only for updates)
        if ($isUpdate) {
            $this->addNewCategoriesToExistingPeriods($hotel, $currentCategoryIds);
        }
    }

    /**
     * Add new room categories to existing hotel periods
     */
    private function addNewCategoriesToExistingPeriods($hotel, $previousCategoryIds)
    {
        // Get current categories after update
        $currentCategoryIds = $hotel->roomCategories()->pluck('room_categories.id')->toArray();

        // Find newly added categories
        $newCategoryIds = array_diff($currentCategoryIds, $previousCategoryIds);

        if (empty($newCategoryIds)) {
            Log::info('No new categories detected', [
                'hotel_id'            => $hotel->id,
                'previous_categories' => $previousCategoryIds,
                'current_categories'  => $currentCategoryIds,
            ]);
            return;
        }

        Log::info('New categories detected', [
            'hotel_id'            => $hotel->id,
            'new_category_ids'    => $newCategoryIds,
            'previous_categories' => $previousCategoryIds,
            'current_categories'  => $currentCategoryIds,
        ]);

        // Get all existing periods for this hotel
        $existingPeriods = $hotel->periods()->get();

        if ($existingPeriods->isEmpty()) {
            Log::info('No existing periods found for hotel', ['hotel_id' => $hotel->id]);
            return;
        }

        // Get room types for the new categories from the hotel's category-type relationships
        $newCategoryTypeRelationships = $hotel->roomCategoryTypes()
            ->whereIn('room_category_id', $newCategoryIds)
            ->with(['roomCategory', 'roomType'])
            ->get();

        $roomsCreated = 0;

        // For each new category, create room entries in all existing periods
        foreach ($newCategoryTypeRelationships as $relationship) {
            $categoryId = $relationship->room_category_id;
            $typeId     = $relationship->room_type_id;

            foreach ($existingPeriods as $period) {
                // Check if this category-type combination already exists in this period
                $existingRoom = HotelRoom::where('hotel_id', $hotel->id)
                    ->where('hotel_period_id', $period->id)
                    ->where('room_category_id', $categoryId)
                    ->where('room_type_id', $typeId)
                    ->first();

                if (! $existingRoom) {
                    // Create new room entry for this period
                    $hotelRoom                   = new HotelRoom();
                    $hotelRoom->hotel_id         = $hotel->id;
                    $hotelRoom->hotel_period_id  = $period->id;
                    $hotelRoom->room_category_id = $categoryId;
                    $hotelRoom->room_type_id     = $typeId;
                    $hotelRoom->price            = 0; // Default price - user can update later
                    $hotelRoom->extra            = null;
                    $hotelRoom->discount_type    = 'Percentage';
                    $hotelRoom->save();

                    $roomsCreated++;

                    Log::info('Created room entry for new category in existing period', [
                        'hotel_id'      => $hotel->id,
                        'period_id'     => $period->id,
                        'period_name'   => $period->name,
                        'category_id'   => $categoryId,
                        'category_name' => $relationship->roomCategory->name,
                        'type_id'       => $typeId,
                        'type_name'     => $relationship->roomType->name,
                        'room_id'       => $hotelRoom->id,
                    ]);
                }
            }
        }

        Log::info('Auto-added new categories to existing periods', [
            'hotel_id'        => $hotel->id,
            'new_categories'  => $newCategoryIds,
            'periods_updated' => $existingPeriods->count(),
            'rooms_created'   => $roomsCreated,
        ]);
    }
}
