<?php

namespace App\Models;

use App\Models\BookingHotel;
use App\Models\BookingPayment;
use App\Models\BookingPerson;
use App\Models\BookingService;
use App\Models\BookingServiceNote;
use App\Models\BookingServiceProviderNote;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\Trip;
use App\Models\TripBookingNote;
use App\Models\TripBookingPersonRoom;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['trip_id', 'contact_name', 'contact_email', 'nationality', 'city_id', 'state_id', 'tour_operator_id', 'added_by'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function persons()
    {
        return $this->hasMany(BookingPerson::class);
    }

    public function payments()
    {
        return $this->hasMany(BookingPayment::class);
    }

    public function notes()
    {
        return $this->hasMany(TripBookingNote::class);
    }

    public function bookingServiceNotes()
    {
        return $this->hasMany(BookingServiceNote::class);
    }

    public function bookingServiceProviderNotes()
    {
        return $this->hasMany(BookingServiceProviderNote::class);
    }

    public function personRooms()
    {
        return $this->hasMany(TripBookingPersonRoom::class);
    }

    public function tripNotes()
    {
        return $this->hasMany(TripBookingNote::class);
    }

    public function serviceNotes()
    {
        return $this->hasMany(BookingServiceNote::class, 'booking_id');
    }

    public function serviceProviderNotes()
    {
        return $this->hasMany(BookingServiceProviderNote::class, 'booking_id');
    }

    public function bookingHotels()
    {
        return $this->hasMany(BookingHotel::class);
    }

    public function bookingServices()
    {
        return $this->hasMany(BookingService::class);
    }

    public function tourOperator()
    {
        return $this->belongsTo(User::class);
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'nationality');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function getTotalAmountAttribute()
    {
        $this->loadMissing(['bookingServices', 'bookingHotels.hotel.rooms', 'bookingHotels.hotel.periods', 'persons.rooms']);

        $totalAmount = 0;

        foreach ($this->bookingServices as $bookingService) {
            $totalAmount += ($bookingService->price ?? 0) + ($bookingService->extra_charges ?? 0);
            if ($bookingService->special_discount) {
                $totalAmount -= $bookingService->special_discount;
            }
        }

        $processedRoomStaySegments = [];

        foreach ($this->bookingHotels as $bookingHotel) {
            $totalAmount += $bookingHotel->extra_charges ?? 0;
            if ($bookingHotel->special_discount) {
                $totalAmount -= $bookingHotel->special_discount;
            }
            $hotelCheckIn = Carbon::parse($bookingHotel->check_in_date);
            $hotelCheckOut = Carbon::parse($bookingHotel->check_out_date);

            $currentHotel = $bookingHotel->hotel;
            if (!$currentHotel) {
                continue;
            }
            $hotelPeriods = $currentHotel->relationLoaded('periods') ? $currentHotel->periods->sortBy('from') : collect();

            foreach ($this->persons as $person) {
                foreach ($person->rooms as $tripBookingPersonRoom) {
                    if ($tripBookingPersonRoom->booking_hotel_id == $bookingHotel->id) {
                        if (!$currentHotel->relationLoaded('rooms')) {
                            continue;
                        }

                        $actualHotelRoom = null;
                        foreach ($currentHotel->rooms as $roomInHotel) {
                            if ($roomInHotel->room_type_id == $tripBookingPersonRoom->booking_room_type_id && $roomInHotel->room_category_id == $tripBookingPersonRoom->booking_room_category_id) {
                                $actualHotelRoom = $roomInHotel;
                                break;
                            }
                        }

                        if ($actualHotelRoom) {
                            $roomStayKey = $tripBookingPersonRoom->id . '_' . $bookingHotel->id;

                            if (isset($processedRoomStaySegments[$roomStayKey])) {
                                continue;
                            }

                            $defaultPriceForNight = $actualHotelRoom->price ?? 0;
                            $currentSegmentRoomCost = 0;

                            for ($date = $hotelCheckIn->copy(); $date->lt($hotelCheckOut); $date->addDay()) {
                                $priceForThisNight = $defaultPriceForNight;
                                $activePeriodForDate = null;

                                foreach ($hotelPeriods as $period) {
                                    $periodFrom = Carbon::parse($period->from);
                                    $periodTo = Carbon::parse($period->to);
                                    if ($date->betweenIncluded($periodFrom, $periodTo)) {
                                        $activePeriodForDate = $period;
                                        break;
                                    }
                                }

                                if (!$activePeriodForDate && $hotelPeriods->isNotEmpty()) {
                                    $activePeriodForDate = $hotelPeriods->first();
                                }

                                if ($activePeriodForDate) {
                                    $periodSpecificRoomFound = false;
                                    foreach ($currentHotel->rooms as $roomVariant) {
                                        if ($roomVariant->room_type_id == $tripBookingPersonRoom->booking_room_type_id && $roomVariant->room_category_id == $tripBookingPersonRoom->booking_room_category_id && isset($roomVariant->hotel_period_id) && $roomVariant->hotel_period_id == $activePeriodForDate->id) {
                                            $priceForThisNight = $roomVariant->price ?? $defaultPriceForNight;
                                            $periodSpecificRoomFound = true;
                                            break;
                                        }
                                    }
                                }

                                $currentSegmentRoomCost += $priceForThisNight;
                            }
                            $totalAmount += $currentSegmentRoomCost;
                            $processedRoomStaySegments[$roomStayKey] = true;
                        }
                    }
                }
            }
        }
        return $totalAmount;
    }
}
