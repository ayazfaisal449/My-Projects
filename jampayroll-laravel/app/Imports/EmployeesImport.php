<?php
namespace App\Imports;

use App\Enums\RoleEnum;
use App\Helpers\InitS;
use App\Models\AccuralPolicies;
use App\Models\Company;
use App\Models\Employee;
use App\Models\JobCarrer;
use App\Models\Location;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EmployeesImport implements ToCollection, WithHeadingRow, WithValidation
{
    protected $companyId;
    protected $departments;
    protected $payTypes;
    protected $policies;
    protected $shifts;
    protected $rowCount    = 0;
    protected $failures    = [];
    protected $isEmptyFile = false;
    protected $locations;
    protected $jobs;
    protected $currentUserId;

    public function __construct($userId = null, $companyId = null)
    {
        $this->companyId     = $companyId ?? InitS::getCompanyId();
        $this->currentUserId = $userId ?? (Auth::check() ? Auth::id() : null);

        // Optimize queries to prevent N+1 - load only needed fields and create lookup arrays
        $this->loadLookupData();
    }

    /**
     * Load all lookup data efficiently to prevent N+1 queries
     */
    private function loadLookupData(): void
    {
        $company = Company::find($this->companyId);

        if (! $company) {
            throw new \Exception("Company not found for ID: {$this->companyId}");
        }

        // Load departments as key-value pairs for fast lookup
        $this->departments = $company->departments()
            ->where('status', 1)
            ->select('id', 'department_name')
            ->pluck('id', 'department_name')
            ->toArray();

        // Load pay types as key-value pairs
        $this->payTypes = $company->paytypes()
            ->where('status', 1)
            ->select('id', 'pay_type')
            ->pluck('id', 'pay_type')
            ->toArray();

        // Load policies as key-value pairs
        $this->policies = AccuralPolicies::where('company_id', $this->companyId)
            ->select('id', 'policy_name')
            ->latest('id')
            ->pluck('id', 'policy_name')
            ->toArray();

        // Load shifts as key-value pairs
        $this->shifts = Shift::where('company_id', $this->companyId)
            ->select('id', 'title')
            ->latest('id')
            ->pluck('id', 'title')
            ->toArray();

        // Load locations as key-value pairs
        $this->locations = Location::where('company_id', $this->companyId)
            ->select('id', 'location_name')
            ->pluck('id', 'location_name')
            ->toArray();

        // Load jobs as key-value pairs
        $this->jobs = JobCarrer::where('company_id', $this->companyId)
            ->select('id', 'job_title')
            ->pluck('id', 'job_title')
            ->toArray();
    }

    public function chunkSize(): int
    {
        return 100; // Process 100 rows at a time for memory efficiency
    }

    public function rules(): array
    {
        return [
            '*.trn'                                  => 'required|integer',
            '*.nis_id'                               => 'required|integer',
            '*.first_name'                           => 'required|string',
            '*.last_name'                            => 'required|string',
            '*.date_of_birth_yyyy_mm_dd'             => 'required|date',
            '*.mobile_number'                        => 'required|string',
            '*.personal_email'                       => 'required|email|unique:employees,email|unique:users,email',
            '*.work_email'                           => 'required|email|unique:users,email',
            '*.gender_malefemale'                    => 'required|in:male,female',
            '*.marital_status_singlemarrieddivorced' => 'required|in:single,married,divorced',
            '*.nationality'                          => 'nullable|string',
            '*.comments'                             => 'nullable|string',

            // Address fields
            '*.citytown'                             => 'required|string',
            '*.street_address'                       => 'required|string',
            '*.post_office'                          => 'nullable|string',
            '*.parish'                               => 'nullable|string',

            // Employment details
            '*.employee_id'                          => 'required|string|unique:employee_company_details,emp_id',

            '*.hire_date_yyyy_mm_dd'                 => 'required|date',
            '*.department'                           => [
                'required',
                'string',
                Rule::in(array_keys($this->departments)),
            ],
            '*.job_title'                            => 'required|string',
            '*.report_to_hr_managermanager'          => 'required|in:manager,hr_manager',
            '*.status_activeinactive'                => 'required|in:active,inactive',
            '*.shift'                                => [
                'nullable',
                'string',
                Rule::in(array_keys($this->shifts)),
            ],
            '*.default_hours_per_day'                => 'nullable|numeric',
            '*.default_hours_per_week'               => 'nullable|numeric',
            '*.is_contractor_01'                     => 'nullable|in:0,1',

            // Policy validation
            '*.policy'                               => [
                'nullable',
                'string',
                Rule::in(array_keys($this->policies)),
            ],

            // Compensation validation
            '*.compensation_amount'                  => 'nullable|required_with:compensation_pay_type,compensation_pay_rate_hourmonthyear|numeric',
            '*.compensation_pay_type'                => [
                'nullable',
                'required_with:compensation_amount',
                'string',
                Rule::in(array_keys($this->payTypes)),
            ],
            '*.compensation_pay_rate_hourmonthyear'  => 'nullable|required_with:compensation_amount|in:hour,month,year',
            '*.location'                             => [
                'required',
                'string',
                Rule::in(array_keys($this->locations)),
            ],
            '*.job_title'                            => [
                'required',
                'string',
                Rule::in(array_keys($this->jobs)),
            ],

        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.personal_email.unique'         => 'The personal email :input already exists in our system.',
            '*.work_email.unique'             => 'The work email :input already exists in our system.',
            '*.employee_id.unique'            => 'The employee ID :input already exists.',
            '*.department.in'                 => 'The department :input does not exist or is not active.',
            '*.shift.in'                      => 'The shift :input does not exist.',
            '*.policy.in'                     => 'The policy :input does not exist.',
            '*.compensation_pay_type.in'      => 'The pay type :input does not exist or is not active.',
            '*.date_of_birth_yyyy_mm_dd.date' => 'The date of birth must be a valid date.',
            '*.hire_date_yyyy_mm_dd.date'     => 'The hire date must be a valid date.',
            '*.location.in'                   => 'The location :input does not exist.',
            '*.job_title.in'                  => 'The job title :input does not exist.',
        ];
    }

    /**
     * Pre-process data before validation
     */
    public function prepareForValidation($data)
    {

        return $this->preProcessRow($data);
    }
    public function checkIfEmptyFile(Collection $rows): bool
    {
        // If collection is completely empty
        if ($rows->isEmpty()) {
            return true;
        }

        // If there's only one row but it contains only null/empty values
        $firstRow = $rows->first();
        if ($rows->count() === 1) {
            $nonEmptyValues = collect($firstRow)->filter(function ($value) {
                return ! empty($value) && $value !== null && $value !== '';
            });

            return $nonEmptyValues->isEmpty();
        }

        return false;
    }
    public function collection(Collection $rows)
    {
        $this->isEmptyFile = $this->checkIfEmptyFile($rows);

        if ($this->isEmptyFile) {
            Log::warning('Employee import attempted with empty file');
            throw new \Exception('The uploaded file contains no employee data. Please ensure the file has data rows below the header.');
        }
        foreach ($rows as $row) {
            $this->rowCount++;
            DB::beginTransaction();
            try {
                // Pre-process data to handle Excel date formats and numeric strings
                $processedRow = $this->preProcessRow($row);

                // We already have the company from loadLookupData, no need to fetch again
                $company = Company::find($this->companyId);

                // Create user
                $employeeUser = User::create([
                    'company_id' => $company->user_id,
                    'email'      => $processedRow['work_email'],
                    'password'   => Hash::make('12345678'),
                    'verify'     => $processedRow['status_activeinactive'] == 'active' ? '1' : '0',
                ]);
                $employeeUser->assignRole(RoleEnum::EMPLOYEE->value);

                // Get policy ID using optimized lookup
                $policyId = $this->policies[$processedRow['policy']] ?? null;

                // Get location ID using optimized lookup
                $locationId = $this->locations[$processedRow['location']] ?? null;

                // Get job ID using optimized lookup
                $jobId = $this->jobs[$processedRow['job_title']] ?? null;

                // Create employee
                $employee = Employee::create([
                    'policy_id'      => $policyId,
                    'user_id'        => $employeeUser->id,
                    'created_by'     => $this->currentUserId,
                    'trn'            => $processedRow['trn'],
                    'nis_id'         => $processedRow['nis_id'],
                    'first_name'     => $processedRow['first_name'],
                    'last_name'      => $processedRow['last_name'],
                    'dob'            => $processedRow['date_of_birth_yyyy_mm_dd'],
                    'mobile'         => $processedRow['mobile_number'],
                    'email'          => $processedRow['personal_email'],
                    'gender'         => $processedRow['gender_malefemale'],
                    'martial_status' => $processedRow['marital_status_singlemarrieddivorced'],
                    'nationality'    => $processedRow['nationality'],
                    'comment'        => $processedRow['comments'],
                ]);

                // Store address
                $employee->address()->create([
                    'city'           => $processedRow['citytown'],
                    'street_address' => $processedRow['street_address'],
                    'post_office'    => $processedRow['post_office'],
                    'parish_city'    => $processedRow['parish'],
                ]);

                // Get department ID using optimized lookup
                $departmentId = $this->departments[$processedRow['department']] ?? null;

                // Get shift ID using optimized lookup
                $shiftId = $this->shifts[$processedRow['shift']] ?? null;

                // Store company details
                $employee->companyDetails()->create([
                    'emp_id'        => $processedRow['employee_id'],
                    'department_id' => $departmentId,
                    'shift_id'      => $shiftId,
                    'location_id'   => $locationId,
                    'job_carrer_id' => $jobId,
                    'hire_date'     => $processedRow['hire_date_yyyy_mm_dd'],
                    'report_to'     => $processedRow['report_to_hr_managermanager'],
                    'status'        => $processedRow['status_activeinactive'],
                    'per_day'       => $processedRow['default_hours_per_day'],
                    'per_week'      => $processedRow['default_hours_per_week'],
                    'is_contractor' => $processedRow['is_contractor_01'] ?? 0,
                ]);

                // Store compensation details (single compensation section)
                if (! empty($processedRow['compensation_amount'])) {
                    // Get pay type ID using optimized lookup
                    $payTypeId = $this->payTypes[$processedRow['compensation_pay_type']] ?? null;

                    $employee->compensations()->create([
                        'amount'      => $processedRow['compensation_amount'],
                        'pay_type_id' => $payTypeId,
                        'pay_rate'    => $processedRow['compensation_pay_rate_hourmonthyear'],
                    ]);
                }

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw new \Exception("Error importing employee: " . $e->getMessage());
            }
        }
    }

    /**
     * Pre-process row data to handle Excel-specific formats
     */
    protected function preProcessRow($row)
    {
        $processed = [];

        foreach ($row as $key => $value) {
            // Convert Excel date numbers to proper date strings
            if (in_array($key, ['date_of_birth_yyyy_mm_dd', 'hire_date_yyyy_mm_dd']) && is_numeric($value)) {
                try {
                    $value = $this->convertExcelDate($value);
                } catch (\Exception $e) {
                    // If conversion fails, keep original value for validation to catch
                }
            }

            // Convert numeric values to strings for fields that should be strings
            if (in_array($key, [
                'employee_id',
            ]) && is_numeric($value)) {
                $value = (string) $value;
            }

            $processed[$key] = $value;
        }

        return $processed;
    }

    /**
     * Convert Excel date number to YYYY-MM-DD format
     */
    protected function convertExcelDate($excelDate)
    {
        if (is_numeric($excelDate)) {
            try {
                // Use PhpSpreadsheet's built-in function to convert Excel dates
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($excelDate)->format('Y-m-d');
            } catch (\Exception $e) {
                                                          // Fallback calculation if PhpSpreadsheet fails
                $unixDate = ($excelDate - 25569) * 86400; // 25569 = days from 1900-01-01 to 1970-01-01
                return date('Y-m-d', $unixDate);
            }
        }

        return $excelDate;
    }

    public function getRowCount()
    {
        return $this->rowCount;
    }

    public function getFailures()
    {
        return $this->failures;
    }
}
