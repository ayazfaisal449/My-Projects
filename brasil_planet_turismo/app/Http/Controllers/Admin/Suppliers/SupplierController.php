<?php
namespace App\Http\Controllers\Admin\Suppliers;

use App\Helpers\ResponseMessage;
use App\Http\Controllers\Controller;
use App\Models\CarType;
use App\Models\City;
use App\Models\Country;
use App\Models\PaymentMethod;
use App\Models\Service;
use App\Models\ServiceAgenda;
use App\Models\StaffDetail;
use App\Models\State;
use App\Models\Supplier;
use App\Models\SupplierService;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    public function index()
    {
        //'suppliers' => User::where('type', 'Supplier')->get(),
        $data = [
            'suppliers'           => Supplier::with('serviceInfo')->get(),
            'total_suppliers'     => User::where('type', 'Supplier')->count(),
            'active_suppliers'    => User::where('type', 'Supplier')->where('status', 'Active')->count(),
            'in_active_suppliers' => User::where('type', 'Supplier')->where('status', 'In-Active')->count(),
            'active_services'     => Service::all(),
        ];

        return view('admin.suppliers.index', $data);
    }

    public function create()
    {
        $data = [
            'countries'       => Country::orderBy('name', 'asc')->get(),
            'cities'          => City::select('id', 'name')->get(),
            'states'          => State::select('id', 'name', 'country_id')->get(),
            'service_agenda'  => ServiceAgenda::all(),
            'services'        => Service::orderBy('service_name', 'asc')->get(),
            'car_types'       => CarType::all(),
            'payment_methods' => PaymentMethod::all(),
        ];

        return view('admin.suppliers.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'status'              => 'required',
            'supplier_type'       => 'required',
            'payment_method_id'   => 'required',
            'name'                => 'required|max:25',
            'contact_no'          => 'required|string|max:255',
            'email'               => 'required|email|unique:users,email',
//            'description' => 'required|max:255',
            'address'             => 'required',
            'country_id'          => 'required',
            'city_id'             => 'required',
            'state_id'            => 'nullable',
            'zip_code'            => 'required',
            'allow_access'        => 'required',
            'password'            => 'nullable|string|min:6',
            'contact_emails'      => 'nullable|string',
            'employee_name.*'     => 'nullable|string|max:255',
            'employee_email.*'    => 'nullable|email|unique:users,email',
            'employee_password.*' => 'nullable|string|min:6',
            'service.*'           => 'nullable|string',
            'start_time.*'        => 'nullable|date',
            'end_time.*'          => 'nullable|date',
            'price.*'             => 'nullable|numeric|min:0',
        ]);

        // Validate contact emails format
        if ($request->contact_emails) {
            $this->validateContactEmails($request->contact_emails);
        }

        try {
            DB::beginTransaction();

            $supplier = User::create([
                'name'           => $request->name,
                'email'          => $request->email,
                'contact_no'     => $request->contact_no,
                'contact_emails' => $request->contact_emails,
                'status'         => $request->status,
                'type'           => 'Supplier',
                'password'       => Hash::make($request->password),
                'added_by'       => auth()->user()->id,
            ]);

            $supplierDetails = Supplier::create([
                'supplier_type'           => $request->supplier_type,
                'payment_method_id'       => $request->payment_method_id ? Crypt::decrypt($request->payment_method_id) : null,
                'description'             => $request->description,
                'address'                 => $request->address,
                'country_id'              => $request->country_id ? Crypt::decrypt($request->country_id) : null,
                'state_id'                => $request->state_id ? Crypt::decrypt($request->state_id) : null,
                'city_id'                 => $request->city_id ? Crypt::decrypt($request->city_id) : null,
                'zip_code'                => $request->zip_code,
                'allow_access'            => $request->allow_access,
                'supplier_pay_in_advance' => $request->supplier_payment_type === 'advance' ? 1 : 0,
                'added_by'                => auth()->user()->id,
                'user_id'                 => $supplier->id,
            ]);

            // Handle services array (only if services are provided)
            if ($request->has('service') && ! empty($request->service)) {
                $services   = $request->service;
                $start_time = $request->start_time;
                $end_time   = $request->end_time;
                $price      = $request->price;

                Log::info('Creating services for supplier', [
                    'supplier_id'    => $supplierDetails->id,
                    'services_count' => count($services),
                    'services'       => $services,
                ]);

                // Filter out empty services before processing
                $validServices = [];
                foreach ($services as $key => $service) {
                    if ($service && ! empty($service)) {
                        $validServices[$key] = $service;
                    }
                }

                foreach ($validServices as $key => $service) {
                    $serviceInfo = null;
                    try {
                        $serviceId   = Crypt::decrypt($service);
                        $serviceInfo = Service::find($serviceId);
                    } catch (\Exception $e) {
                        Log::error('Failed to decrypt service_id in create: ' . $e->getMessage());
                        throw new \Exception('Invalid service selection. Please try again.');
                    }

                    if ($serviceInfo) {
                        $supplierService = SupplierService::create([
                            'supplier_id' => $supplierDetails->id,
                            'service_id'  => $serviceInfo->id,
                            'service'     => $serviceInfo->service_name,
                            'start_time'  => $start_time[$key] ?? null,
                            'end_time'    => $end_time[$key] ?? null,
                            'price'       => $price[$key] ?? null,
                        ]);

                        Log::info('Created supplier service', [
                            'supplier_service_id' => $supplierService->id,
                            'supplier_id'         => $supplierDetails->id,
                            'service_id'          => $serviceInfo->id,
                            'service_name'        => $serviceInfo->service_name,
                        ]);
                    }
                }
            }

            // Create employee users (Staff) - linked to supplier via added_by
            if ($request->has('employee_name')) {
                foreach ($request->employee_name as $key => $employeeName) {
                    $employee = User::create([
                        'name'       => $employeeName,
                        'email'      => $request->employee_email[$key],
                        'contact_no' => $request->contact_no,
                        'city_id'    => $request->city_id ? Crypt::decrypt($request->city_id) : null,
                        'state_id'   => $request->state_id ? Crypt::decrypt($request->state_id) : null,
                        'status'     => 'Active',
                        'type'       => 'Staff',
                        'password'   => Hash::make($request->employee_password[$key]),
                        'added_by'   => $supplier->id, // Supplier's user ID (not admin ID)
                    ]);

                    // Create staff details
                    StaffDetail::create([
                        'user_id' => $employee->id,
                        'contact' => $request->contact_no,
                        'status'  => 'Active',
                    ]);

                    // Send welcome email to employee
                    $this->sendEmployeeWelcomeEmail($employee, $request->employee_password[$key]);
                }
            }

            // Send welcome email to supplier
            $this->sendSupplierWelcomeEmail($supplier, $request->password);

            DB::commit();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Supplier added successfully.');
            $response['redirect_url'] = route('admin.suppliers.index');
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to add the Supplier information. Please try again later.');
            Log::info('The system is unable to add the Supplier information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    public function details(Request $request, $id)
    {
        $user_id = Crypt::decrypt($id);
        $user    = User::findOrFail($user_id);

        return view('admin.suppliers.details', compact('user'));
    }

    public function edit(Request $request, $id)
    {
        $user_id = Crypt::decrypt($id);
        $user    = User::findOrFail($user_id);

        $data = [
            'countries'       => Country::orderBy('name', 'asc')->get(),
            'cities'          => City::select('id', 'name')->get(),
            'states'          => State::select('id', 'name', 'country_id')->get(),
            'service_agenda'  => ServiceAgenda::all(),
            'car_types'       => CarType::all(),
            'user'            => $user,
            'payment_methods' => PaymentMethod::all(),
            'services'        => Service::orderBy('service_name', 'asc')->get(),
        ];

        return view('admin.suppliers.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status'            => 'required',
            'supplier_type'     => 'required',
            'payment_method_id' => 'required',
            'name'              => 'required|max:25',
            'contact_no'        => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . Crypt::decrypt($id),
//            'description' => 'required|max:255',
            'address'           => 'required',
            'country_id'        => 'required',
            'city_id'           => 'required',
            'state_id'          => 'nullable',
            'zip_code'          => 'required',
            'allow_access'      => 'required',
            // 'service_id' => 'required',
            'contact_emails'    => 'nullable|string',
            'employee_name.*'   => 'nullable|string|max:255',
            'employee_email.*'  => 'nullable|email',
        ]);

        // Validate contact emails format
        if ($request->contact_emails) {
            $this->validateContactEmails($request->contact_emails);
        }
        $user_id = Crypt::decrypt($id);
        try {
            DB::beginTransaction();

            $user = User::findOrFail($user_id);

            $user->name           = $request->name;
            $user->email          = $request->email;
            $user->contact_no     = $request->contact_no;
            $user->contact_emails = $request->contact_emails;
            $user->status         = $request->status;
            $user->update();

            $supplier_details                          = Supplier::where('user_id', $user->id)->first();
            $supplier_details->supplier_type           = $request->supplier_type;
            $supplier_details->payment_method_id       = $request->payment_method_id ? Crypt::decrypt($request->payment_method_id) : null;
            $supplier_details->description             = $request->description;
            $supplier_details->address                 = $request->address;
            $supplier_details->country_id              = $request->country_id ? Crypt::decrypt($request->country_id) : null;
            $supplier_details->state_id                = $request->state_id ? Crypt::decrypt($request->state_id) : null;
            $supplier_details->city_id                 = $request->city_id ? Crypt::decrypt($request->city_id) : null;
            $supplier_details->zip_code                = $request->zip_code;
            $supplier_details->allow_access            = $request->allow_access;
            $supplier_details->supplier_pay_in_advance = $request->supplier_payment_type === 'advance' ? 1 : 0;
            $supplier_details->update();
            // Handle services array (same approach as create method)
            if ($request->has('service')) {
                // Delete existing supplier services
                SupplierService::where('supplier_id', $supplier_details->id)->delete();

                $services   = $request->service;
                $start_time = $request->start_time;
                $end_time   = $request->end_time;
                $price      = $request->price;

                foreach ($services as $key => $service) {
                    $serviceInfo = null;
                    if ($service && ! empty($service)) {
                        try {
                            $serviceId   = Crypt::decrypt($service);
                            $serviceInfo = Service::find($serviceId);
                        } catch (\Exception $e) {
                            Log::error('Failed to decrypt service_id in update: ' . $e->getMessage());
                            throw new \Exception('Invalid service selection. Please try again.');
                        }
                    }

                    SupplierService::create([
                        'supplier_id' => $supplier_details->id,
                        'service_id'  => $serviceInfo ? $serviceInfo->id : null,
                        'service'     => $serviceInfo ? $serviceInfo->service_name : null,
                        'start_time'  => $start_time[$key] ?? null,
                        'end_time'    => $end_time[$key] ?? null,
                        'price'       => $price[$key] ?? null,
                    ]);
                }
            }

            // Update employee information
            if ($request->has('employee_name')) {
                // Get existing staff members
                $existingStaff    = $user->staffMembers;
                $existingStaffIds = $existingStaff->pluck('id')->toArray();

                // Process submitted employees
                $submittedEmployeeIds = [];

                foreach ($request->employee_name as $key => $employeeName) {
                    $employeeEmail = $request->employee_email[$key];

                    // Check if this is an existing employee (by email)
                    $existingEmployee = $existingStaff->where('email', $employeeEmail)->first();

                    if ($existingEmployee) {
                        // Update existing employee
                        $existingEmployee->name       = $employeeName;
                        $existingEmployee->email      = $employeeEmail;
                        $existingEmployee->contact_no = $request->contact_no;
                        $existingEmployee->city_id    = $request->city_id ? Crypt::decrypt($request->city_id) : null;
                        $existingEmployee->state_id   = $request->state_id ? Crypt::decrypt($request->state_id) : null;
                        $existingEmployee->update();

                        $submittedEmployeeIds[] = $existingEmployee->id;
                    } else {
                        // Create new employee (this shouldn't happen in edit, but just in case)
                        $newEmployee = User::create([
                            'name'       => $employeeName,
                            'email'      => $employeeEmail,
                            'contact_no' => $request->contact_no,
                            'city_id'    => $request->city_id ? Crypt::decrypt($request->city_id) : null,
                            'state_id'   => $request->state_id ? Crypt::decrypt($request->state_id) : null,
                            'status'     => 'Active',
                            'type'       => 'Staff',
                            'password'   => Hash::make('temp123'), // Temporary password
                            'added_by'   => $user->id,
                        ]);

                        // Create staff details
                        StaffDetail::create([
                            'user_id' => $newEmployee->id,
                            'contact' => $request->contact_no,
                            'status'  => 'Active',
                        ]);

                        $submittedEmployeeIds[] = $newEmployee->id;
                    }
                }

                // Soft delete employees that are no longer in the form
                $employeesToDelete = array_diff($existingStaffIds, $submittedEmployeeIds);
                if (! empty($employeesToDelete)) {
                    User::whereIn('id', $employeesToDelete)->delete();
                }
            }

            DB::commit();

            $response                 = ResponseMessage::ResponseNotifySuccess('Success!', 'Supplier updated successfully.');
            $response['redirect_url'] = route('admin.suppliers.edit', $id);
            return response()->json($response);
        } catch (Exception $e) {
            DB::rollBack();
            $response = ResponseMessage::ResponseNotifyError('Error!', 'The system is unable to update the Supplier information. Please try again later.');
            Log::info('The system is unable to add the Supplier information. Please try again later.', ['title' => $e->getMessage(), 'error', $e]);

            return response()->json($response);
        }
    }

    /**
     * Send welcome email to supplier
     */
    private function sendSupplierWelcomeEmail($supplier, $password)
    {
        try {
            // TODO: Implement email sending logic
            // This would typically use Laravel's Mail facade
            // For now, we'll just log the information
            Log::info('Supplier Welcome Email', [
                'supplier_name'  => $supplier->name,
                'supplier_email' => $supplier->email,
                'password'       => $password,
                'login_url'      => route('login'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send supplier welcome email', [
                'supplier_id' => $supplier->id,
                'error'       => $e->getMessage(),
            ]);
        }
    }

    /**
     * Send welcome email to employee
     */
    private function sendEmployeeWelcomeEmail($employee, $password)
    {
        try {
            // TODO: Implement email sending logic
            // This would typically use Laravel's Mail facade
            // For now, we'll just log the information
            Log::info('Employee Welcome Email', [
                'employee_name'  => $employee->name,
                'employee_email' => $employee->email,
                'password'       => $password,
                'login_url'      => route('login'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send employee welcome email', [
                'employee_id' => $employee->id,
                'error'       => $e->getMessage(),
            ]);
        }
    }

    /**
     * Validate contact emails format
     */
    private function validateContactEmails($contactEmails)
    {
        if (empty($contactEmails)) {
            return;
        }

        $emails = array_map('trim', explode(',', $contactEmails));

        foreach ($emails as $email) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new \Illuminate\Validation\ValidationException(
                    validator([], []),
                    ['contact_emails' => ['One or more contact emails are invalid.']]
                );
            }
        }
    }
}
