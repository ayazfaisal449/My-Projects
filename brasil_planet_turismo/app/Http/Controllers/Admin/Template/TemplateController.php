<?php

namespace App\Http\Controllers\Admin\Template;

use Exception;
use App\Models\Service;
use App\Models\Template;
use Illuminate\Http\Request;
use App\Models\TemplateService;
use App\Helpers\ResponseMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use App\Models\TemplateServiceDescription;

class TemplateController extends Controller
{
    public function template()
    {
        $data = [
            'service_list' => Service::all(),
            'template' => Template::first(),
        ];
        // dd($data['template']->services[0]->descriptions->toArray());
        return view('admin/templates/template', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'departure_date' => 'required|date',
            'end_date' => 'required|date',
            'departure_time' => 'required|date_format:H:i',
            'services' => 'required|array|min:1',
            'services.*.service_date' => 'required|date',
            'services.*.service_time' => 'required|date_format:H:i',
            'services.*.service_id' => 'required|string',
            'services.*.service_voucher_text' => 'nullable|string|max:255',
            'services.*.service_price' => 'required|numeric|min:0',
            'services.*.descriptions' => 'required|array|min:1',
            'services.*.descriptions.*.description' => 'required|string|max:65535',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            if ($request->filled('template_id')) {
                $template = Template::findOrFail($request->template_id);

                $template->update([
                    'departure_date' => $request->departure_date,
                    'end_date' => $request->end_date,
                    'departure_time' => $request->departure_time,
                    'updated_by' => auth()->user()->id,
                ]);

                $existingServiceIds = $template->services()->pluck('id')->toArray();
                $updatedServiceIds = [];

                foreach ($request->services as $serviceData) {
                    $serviceId = Crypt::decrypt($serviceData['service_id']);

                    if (isset($serviceData['template_service_id'])) {
                        $templateService = TemplateService::where('id', $serviceData['template_service_id'])->where('template_id', $template->id)->first();

                        if ($templateService) {
                            $templateService->update([
                                'service_id' => $serviceId,
                                'service_date' => $serviceData['service_date'],
                                'service_time' => $serviceData['service_time'],
                                'service_voucher_text' => $serviceData['service_voucher_text'] ?? null,
                                'service_price' => $serviceData['service_price'],
                            ]);
                            $updatedServiceIds[] = $templateService->id;

                            $existingDescriptionIds = $templateService->descriptions()->pluck('id')->toArray();
                            $updatedDescriptionIds = [];

                            foreach ($serviceData['descriptions'] as $descriptionData) {
                                if (isset($descriptionData['id'])) {
                                    $description = TemplateServiceDescription::where('id', $descriptionData['id'])->where('template_service_id', $templateService->id)->first();

                                    if ($description) {
                                        $description->update([
                                            'description' => $descriptionData['description'],
                                        ]);
                                        $updatedDescriptionIds[] = $description->id;
                                    }
                                } else {
                                    $description = TemplateServiceDescription::create([
                                        'template_service_id' => $templateService->id,
                                        'description' => $descriptionData['description'],
                                    ]);
                                    $updatedDescriptionIds[] = $description->id;
                                }
                            }

                            $deletedDescriptions = array_diff($existingDescriptionIds, $updatedDescriptionIds);
                            if (!empty($deletedDescriptions)) {
                                TemplateServiceDescription::whereIn('id', $deletedDescriptions)->delete();
                            }
                        }
                    } else {
                        $templateService = TemplateService::create([
                            'template_id' => $template->id,
                            'service_id' => $serviceId,
                            'service_date' => $serviceData['service_date'],
                            'service_time' => $serviceData['service_time'],
                            'service_voucher_text' => $serviceData['service_voucher_text'] ?? null,
                            'service_price' => $serviceData['service_price'],
                        ]);
                        $updatedServiceIds[] = $templateService->id;

                        foreach ($serviceData['descriptions'] as $descriptionData) {
                            TemplateServiceDescription::create([
                                'template_service_id' => $templateService->id,
                                'description' => $descriptionData['description'],
                            ]);
                        }
                    }
                }

                $deletedServices = array_diff($existingServiceIds, $updatedServiceIds);
                if (!empty($deletedServices)) {
                    TemplateService::whereIn('id', $deletedServices)->delete();
                }
            } else {
                $template = Template::create([
                    'departure_date' => $request->departure_date,
                    'end_date' => $request->end_date,
                    'departure_time' => $request->departure_time,
                    'added_by' => auth()->user()->id,
                ]);

                foreach ($request->services as $serviceData) {
                    $serviceId = Crypt::decrypt($serviceData['service_id']);

                    $templateService = TemplateService::create([
                        'template_id' => $template->id,
                        'service_id' => $serviceId,
                        'service_date' => $serviceData['service_date'],
                        'service_time' => $serviceData['service_time'],
                        'service_voucher_text' => $serviceData['service_voucher_text'] ?? null,
                        'service_price' => $serviceData['service_price'],
                    ]);

                    foreach ($serviceData['descriptions'] as $descriptionData) {
                        TemplateServiceDescription::create([
                            'template_service_id' => $templateService->id,
                            'description' => $descriptionData['description'],
                        ]);
                    }
                }
            }

            DB::commit();

            $response = ResponseMessage::ResponseNotifySuccess('Success!', 'Template saved successfully.');
            $response['redirect_url'] = route('admin.template.download', ['id' => Crypt::encrypt($template->id)]);
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Template save error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to save the template. Please try again later.');
            return response()->json($response);
        }
    }

    public function download(Request $request, $id)
    {
        $template_id = Crypt::decrypt($id);
        $template = Template::findOrFail($template_id);
        return view('admin/templates/download', compact('template'));
    }
}
