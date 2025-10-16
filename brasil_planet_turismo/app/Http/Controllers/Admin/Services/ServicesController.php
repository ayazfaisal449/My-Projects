<?php
namespace App\Http\Controllers\Admin\Services;

use App\Helpers\FileUpload;
use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\Language;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\ServiceAgenda;
use App\Models\ServiceDetail;
use App\Models\ServicePeriodPrice;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ServicesController extends Controller
{
    public function index()
    {
        // Get services with their details for the listing
        $services = Service::with(['details.vehicleType'])->get();

        // Calculate service counts based on ServiceDetail status (same as create/edit forms)
        $total_services  = $services->count();
        $active_services = $services->filter(function ($service) {
            return $service->details->where('status', 'Active')->count() > 0;
        })->count();
        $inactive_services = $services->filter(function ($service) {
            return $service->details->where('status', 'Deactivated')->count() > 0 &&
            $service->details->where('status', 'Active')->count() == 0;
        })->count();

        $data = [
            'suppliers'         => User::where('type', 'Supplier')->get(),
            'services'          => $services,
            'total_services'    => $total_services,
            'active_services'   => $active_services,
            'inactive_services' => $inactive_services,
            'service_agenda'    => ServiceAgenda::where('added_by', auth()->user()->id)->count() ?? 0,
            'service_car_type'  => CarType::where('added_by', auth()->user()->id)->count() ?? 0,
        ];
        // dd($data['services'][1]->city);
        return view('admin.services.index', $data);
    }

    public function servicesNotConfirmed(): \Illuminate\Contracts\View\Factory  | \Illuminate\Contracts\View\View  | \Illuminate\Contracts\Foundation\Application
    {
        return view('admin.dashboard.services_not_confirmed');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'service_name'                                       => 'required',
                'internal_id'                                        => 'required|string|unique:services,internal_id',
                'service_by'                                         => 'required',
                'services'                                           => 'required|array',
                'services.*.status'                                  => 'required',
                'services.*.service_agenda_id'                       => 'nullable',
                'services.*.service_agenda_id.*'                     => 'nullable|string',
                'services.*.vehicle_type_id'                         => 'required',
                'services.*.descriptions'                            => 'required|array',
                'services.*.descriptions.pt-BR.short_description'    => 'required',
                'services.*.descriptions.pt-BR.detailed_description' => 'required',
                'services.*.descriptions.en-US.short_description'    => 'required',
                'services.*.descriptions.en-US.detailed_description' => 'required',
                'services.*.descriptions.it-IT.short_description'    => 'required',
                'services.*.descriptions.it-IT.detailed_description' => 'required',
                'services.*.descriptions.fr-FR.short_description'    => 'required',
                'services.*.descriptions.fr-FR.detailed_description' => 'required',
                'services.*.descriptions.es-ES.short_description'    => 'required',
                'services.*.descriptions.es-ES.detailed_description' => 'required',
                'services.*.max_capacity'                            => [
                    Rule::when(
                        $request->service_by === 'Service',
                        ['required', 'integer', 'min:1'],
                        ['nullable', 'integer']
                    ),
                ],
            ],
            [
                'service_name.required'                                       => 'Service name is required.',
                'service_by.required'                                         => 'Service provider is required.',
                'services.*.status.required'                                  => 'Please select a status.',
                'services.*.vehicle_type_id.required'                         => 'Please select a vehicle type.',
                'services.*.descriptions.required'                            => 'Multilingual descriptions are required.',
                'services.*.descriptions.pt-BR.short_description.required'    => 'Short description is required for Portuguese.',
                'services.*.descriptions.pt-BR.detailed_description.required' => 'Detailed description is required for Portuguese.',
                'services.*.descriptions.en-US.short_description.required'    => 'Short description is required for English.',
                'services.*.descriptions.en-US.detailed_description.required' => 'Detailed description is required for English.',
                'services.*.descriptions.it-IT.short_description.required'    => 'Short description is required for Italian.',
                'services.*.descriptions.it-IT.detailed_description.required' => 'Detailed description is required for Italian.',
                'services.*.descriptions.fr-FR.short_description.required'    => 'Short description is required for French.',
                'services.*.descriptions.fr-FR.detailed_description.required' => 'Detailed description is required for French.',
                'services.*.descriptions.es-ES.short_description.required'    => 'Short description is required for Spanish.',
                'services.*.descriptions.es-ES.detailed_description.required' => 'Detailed description is required for Spanish.',
                'services.*.max_capacity.required'                            => 'Maximum capacity is required.',
                'services.*.max_capacity.integer'                             => 'Maximum capacity must be a number.',
                'services.*.max_capacity.min'                                 => 'Maximum capacity must be at least 1.',
            ],
        );

        try {
            DB::beginTransaction();

            $service = Service::create([
                'service_name' => $request->service_name,
                'internal_id'  => $request->internal_id, // Use manual internal ID from request
                'service_by'   => $request->service_by,
                'added_by'     => auth()->id(),
            ]);

            foreach ($request->services as $index => $serviceDetail) {
                // Handle multiple service agenda IDs
                $serviceAgendaIds = [];
                if (isset($serviceDetail['service_agenda_id'])) {
                    // Ensure it's an array
                    $agendaIds = is_array($serviceDetail['service_agenda_id'])
                        ? $serviceDetail['service_agenda_id']
                        : [$serviceDetail['service_agenda_id']];

                    foreach ($agendaIds as $agendaId) {
                        if (! empty($agendaId) && $agendaId !== '') {
                            try {
                                $serviceAgendaIds[] = Crypt::decrypt($agendaId);
                            } catch (\Exception $e) {
                                // Skip invalid encrypted values
                                continue;
                            }
                        }
                    }
                }

                $service_details = ServiceDetail::create([
                    'added_by'          => auth()->id(),
                    'service_id'        => $service->id,
                    'status'            => $serviceDetail['status'],
                    'vehicle_type_id'   => Crypt::decrypt($serviceDetail['vehicle_type_id']),
                    'service_agenda_id' => ! empty($serviceAgendaIds) ? json_encode($serviceAgendaIds) : null,
                    'max_capacity'      => $service->service_by === 'Per Person' ? 0 : (int) $serviceDetail['max_capacity'], // Set to 0 if 'Per Person', else use provided value
                ]);

                // Create translations for each language
                if (isset($serviceDetail['descriptions'])) {
                    foreach ($serviceDetail['descriptions'] as $langCode => $descriptions) {
                        $language = \App\Models\Language::where('code', $langCode)->first();
                        if ($language) {
                            \App\Models\ServiceDetailTranslation::create([
                                'service_detail_id'    => $service_details->id,
                                'language_id'          => $language->id,
                                'short_description'    => $descriptions['short_description'] ?? '',
                                'detailed_description' => $descriptions['detailed_description'] ?? '',
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Service added successfully.');
            $response['redirect_url'] = route('admin.services.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Service creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Service information. Please try again later.');
            return response()->json($response);
        }
    }

    public function edit(Request $request, $id)
    {
        $service_id = Crypt::decrypt($id);
        $service    = Service::findOrFail($service_id);

        $data = [
            /*'cities' => City::select('id', 'name')->get(),
            'states' => State::select('id', 'name')->get(),*/
            'service_agenda'  => ServiceAgenda::all(),
            'car_types'       => CarType::all(),
            'payment_methods' => PaymentMethod::all(),
            'service'         => $service,
            'service_details' => $service->details()->with('translations.language')->get(),
        ];

        return view('admin.services.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'service_name'                                       => 'required',
                'internal_id'                                        => 'required|string|unique:services,internal_id,' . Crypt::decrypt($id),
                'service_by'                                         => 'required',
                'services'                                           => 'required|array',
                'services.*.status'                                  => 'required',
                'services.*.service_agenda_id'                       => 'nullable',
                'services.*.service_agenda_id.*'                     => 'nullable|string',
                'services.*.vehicle_type_id'                         => 'required',
                'services.*.descriptions'                            => 'required|array',
                'services.*.descriptions.pt-BR.short_description'    => 'required',
                'services.*.descriptions.pt-BR.detailed_description' => 'required',
                'services.*.descriptions.en-US.short_description'    => 'required',
                'services.*.descriptions.en-US.detailed_description' => 'required',
                'services.*.descriptions.it-IT.short_description'    => 'required',
                'services.*.descriptions.it-IT.detailed_description' => 'required',
                'services.*.descriptions.fr-FR.short_description'    => 'required',
                'services.*.descriptions.fr-FR.detailed_description' => 'required',
                'services.*.descriptions.es-ES.short_description'    => 'required',
                'services.*.descriptions.es-ES.detailed_description' => 'required',
                'services.*.max_capacity'                            => [
                    Rule::when(
                        $request->service_by === 'Service',
                        ['required', 'integer', 'min:1'],
                        ['nullable', 'integer']
                    ),
                ],
            ],
            [
                'service_name.required'                                       => 'Service name is required.',
                'service_by.required'                                         => 'Service provider is required.',
                'services.*.status.required'                                  => 'Please select a status.',
                'services.*.vehicle_type_id.required'                         => 'Please select a vehicle type.',
                'services.*.descriptions.required'                            => 'Multilingual descriptions are required.',
                'services.*.descriptions.pt-BR.short_description.required'    => 'Short description is required for Portuguese.',
                'services.*.descriptions.pt-BR.detailed_description.required' => 'Detailed description is required for Portuguese.',
                'services.*.descriptions.en-US.short_description.required'    => 'Short description is required for English.',
                'services.*.descriptions.en-US.detailed_description.required' => 'Detailed description is required for English.',
                'services.*.descriptions.it-IT.short_description.required'    => 'Short description is required for Italian.',
                'services.*.descriptions.it-IT.detailed_description.required' => 'Detailed description is required for Italian.',
                'services.*.descriptions.fr-FR.short_description.required'    => 'Short description is required for French.',
                'services.*.descriptions.fr-FR.detailed_description.required' => 'Detailed description is required for French.',
                'services.*.descriptions.es-ES.short_description.required'    => 'Short description is required for Spanish.',
                'services.*.descriptions.es-ES.detailed_description.required' => 'Detailed description is required for Spanish.',
                'services.*.max_capacity.required'                            => 'Maximum capacity is required.',
                'services.*.max_capacity.integer'                             => 'Maximum capacity must be a number.',
                'services.*.max_capacity.min'                                 => 'Maximum capacity must be at least 1.',
            ],
        );

        try {
            DB::beginTransaction();

            $service_id = Crypt::decrypt($id);
            $service    = Service::findOrFail($service_id);

            $service->update([
                'service_name' => $request->service_name,
                'internal_id'  => $request->internal_id,
                'service_by'   => $request->service_by,
                'updated_by'   => auth()->id(),
            ]);

            $activeServiceDetailIds = [];

            foreach ($request->services as $index => $serviceDetail) {
                // Handle multiple service agenda IDs
                $serviceAgendaIds = [];
                if (isset($serviceDetail['service_agenda_id'])) {
                    // Ensure it's an array
                    $agendaIds = is_array($serviceDetail['service_agenda_id'])
                        ? $serviceDetail['service_agenda_id']
                        : [$serviceDetail['service_agenda_id']];

                    foreach ($agendaIds as $agendaId) {
                        if (! empty($agendaId) && $agendaId !== '') {
                            try {
                                $serviceAgendaIds[] = Crypt::decrypt($agendaId);
                            } catch (\Exception $e) {
                                // Skip invalid encrypted values
                                continue;
                            }
                        }
                    }
                }

                if (isset($serviceDetail['service_detail_id'])) {
                    $serviceDetailId    = Crypt::decrypt($serviceDetail['service_detail_id']);
                    $serviceDetailModel = ServiceDetail::findOrFail($serviceDetailId);

                    $serviceDetailModel->update([
                        'status'            => $serviceDetail['status'],
                        'vehicle_type_id'   => Crypt::decrypt($serviceDetail['vehicle_type_id']),
                        'service_agenda_id' => ! empty($serviceAgendaIds) ? json_encode($serviceAgendaIds) : null,
                        'max_capacity'      => $service->service_by === 'Per Person' ? 0 : (int) $serviceDetail['max_capacity'],
                        'updated_by'        => auth()->id(),
                    ]);

                    // Update translations
                    if (isset($serviceDetail['descriptions'])) {
                        // Delete existing translations
                        $serviceDetailModel->translations()->delete();

                        // Create new translations
                        foreach ($serviceDetail['descriptions'] as $langCode => $descriptions) {
                            $language = \App\Models\Language::where('code', $langCode)->first();
                            if ($language) {
                                \App\Models\ServiceDetailTranslation::create([
                                    'service_detail_id'    => $serviceDetailModel->id,
                                    'language_id'          => $language->id,
                                    'short_description'    => $descriptions['short_description'] ?? '',
                                    'detailed_description' => $descriptions['detailed_description'] ?? '',
                                ]);
                            }
                        }
                    }
                } else {
                    $serviceDetailModel = ServiceDetail::create([
                        'service_id'        => $service->id,
                        'status'            => $serviceDetail['status'],
                        'vehicle_type_id'   => Crypt::decrypt($serviceDetail['vehicle_type_id']),
                        'service_agenda_id' => ! empty($serviceAgendaIds) ? json_encode($serviceAgendaIds) : null,
                        'max_capacity'      => (int) $serviceDetail['max_capacity'],
                        'added_by'          => auth()->id(),
                    ]);

                    // Create translations for new service detail
                    if (isset($serviceDetail['descriptions'])) {
                        foreach ($serviceDetail['descriptions'] as $langCode => $descriptions) {
                            $language = \App\Models\Language::where('code', $langCode)->first();
                            if ($language) {
                                \App\Models\ServiceDetailTranslation::create([
                                    'service_detail_id'    => $serviceDetailModel->id,
                                    'language_id'          => $language->id,
                                    'short_description'    => $descriptions['short_description'] ?? '',
                                    'detailed_description' => $descriptions['detailed_description'] ?? '',
                                ]);
                            }
                        }
                    }
                }

                $activeServiceDetailIds[] = $serviceDetailModel->id;
            }

            $deletedDetails = ServiceDetail::where('service_id', $service->id)->whereNotIn('id', $activeServiceDetailIds)->get();

            foreach ($deletedDetails as $detail) {
                if ($detail->vehicle_icon) {
                    FileUpload::FileDelete($detail->vehicle_icon, 'Services');
                }

                ServicePeriodPrice::where('service_detail_id', $detail->id)->delete();

                $detail->periods()->detach();

                $detail->delete();
            }

            DB::commit();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Service updated successfully.');
            $response['redirect_url'] = route('admin.services.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Service update failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Service information. Please try again later.');
            return response()->json($response);
        }
    }

    public function updateStatus(Request $request)
    {
        try {
            $request->validate([
                'service_id' => 'required|string',
                'status'     => 'required|in:Active,Inactive,Deactivated',
            ]);

            $serviceId = Crypt::decrypt($request->service_id);
            $service   = Service::findOrFail($serviceId);

            // Update the first service detail status instead of service status
            if ($service->details()->count() > 0) {
                $serviceDetail = $service->details()->first();
                $serviceDetail->update([
                    'status'     => $request->status,
                    'updated_by' => auth()->id(),
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No service details found to update status',
                ], 400);
            }

            // Calculate updated counts after status change (same logic as index method)
            $services        = Service::with(['details.vehicleType'])->get();
            $total_services  = $services->count();
            $active_services = $services->filter(function ($service) {
                return $service->details->where('status', 'Active')->count() > 0;
            })->count();
            $inactive_services = $services->filter(function ($service) {
                return $service->details->where('status', 'Deactivated')->count() > 0 &&
                $service->details->where('status', 'Active')->count() == 0;
            })->count();

            return response()->json([
                'success' => true,
                'message' => 'Service status updated successfully!',
                'counts'  => [
                    'total_services'    => $total_services,
                    'active_services'   => $active_services,
                    'inactive_services' => $inactive_services,
                ],
            ]);

        } catch (Exception $e) {
            Log::error('Service status update failed', [
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
                'service_id' => $request->service_id,
                'status'     => $request->status,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update service status. Please try again later.',
            ], 500);
        }
    }

    /**
     * Display the specified service details.
     */
    public function details($id)
    {
        try {
            $serviceId = Crypt::decrypt($id);

            $service = Service::with([
                'details.translations.language',
                'details.vehicleType',
                'details.periods',
                'suppliers',
                'addedByUser',
                'city',
                'state',
            ])->findOrFail($serviceId);

            $languages = Language::all();

            return view('admin.services.details', compact('service', 'languages'));
        } catch (\Exception $e) {
            Log::error('Error fetching service details: ' . $e->getMessage(), [
                'service_id' => $id,
                'error'      => $e->getMessage(),
                'trace'      => $e->getTraceAsString(),
            ]);

            return redirect()->route('admin.services.index')
                ->with('error', 'Service not found or an error occurred.');
        }
    }

    public function checkInternalId(Request $request)
    {
        $request->validate([
            'internal_id' => 'required|string',
        ]);

        $internalId = $request->internal_id;
        $exists     = Service::where('internal_id', $internalId)->exists();

        return response()->json([
            'exists' => $exists,
        ]);
    }
}
