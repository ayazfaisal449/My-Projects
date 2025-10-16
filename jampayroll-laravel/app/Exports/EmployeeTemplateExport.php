<?php
namespace App\Exports;

use App\Helpers\InitS;
use App\Models\AccuralPolicies;
use App\Models\Company;
use App\Models\JobCarrer;
use App\Models\Location;
use App\Models\Shift;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class EmployeeTemplateExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithEvents
{

    protected int $companyId;

    protected array $departmentOptions;

    protected array $payTypeOptions;

    protected array $policyOptions;

    protected array $shiftOptions;

    protected array $locationOptions;

    protected array $jobOptions;

    public function __construct()
    {
        $this->companyId         = InitS::getCompanyId();
        $company                 = Company::find($this->companyId);
        $this->departmentOptions = $company?->departments()
            ->where('status', 1)
            ->pluck('department_name')
            ->toArray() ?? [];

        $this->payTypeOptions = $company?->paytypes()
            ->where('status', 1)
            ->pluck('pay_type')
            ->toArray() ?? [];

        $this->policyOptions = AccuralPolicies::where('company_id', $this->companyId)
            ->latest('id')
            ->pluck('policy_name')
            ->toArray();

        $this->shiftOptions = Shift::where('company_id', $this->companyId)
            ->latest('id')
            ->pluck('title')
            ->toArray();

        $this->locationOptions = Location::where('company_id', $this->companyId)
            ->pluck('location_name')
            ->toArray();

        $this->jobOptions = JobCarrer::where('company_id', $this->companyId)
            ->pluck('job_title')
            ->toArray();
    }

    public function collection(): Collection
    {
        return collect([]);
    }

    public function headings(): array
    {
        return [
            'TRN',
            'NIS ID',
            'First Name',
            'Last Name',
            'Date of Birth (YYYY-MM-DD)',
            'Mobile Number',
            'Personal Email',
            'Gender (male/female)',
            'Marital Status (single/married/divorced)',
            'Nationality',
            'Comments',
            'Street Address',
            'City/Town',
            'Post Office',
            'Parish',
            'Employee ID',
            'Work Email',
            'Location',
            'Hire Date (YYYY-MM-DD)',
            'Department',
            'Job Title',
            'Report To (hr_manager/manager)',
            'Status (active/inactive)',
            'Shift',
            'Default Hours Per Day',
            'Default Hours Per Week',
            'Is Contractor (0/1)',
            'Policy',
            'Compensation Amount',
            'Compensation Pay Type',
            'Compensation Pay Rate (hour/month/year)',
        ];
    }

    public function map($row): array
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $maxDataRow = 100;

                                                                                                         // Set dropdowns for various columns
                $this->setColumnValidation($event, 'H', $maxDataRow, ['male', 'female']);                // Gender
                $this->setColumnValidation($event, 'I', $maxDataRow, ['single', 'married', 'divorced']); // Marital Status
                $this->setColumnValidation($event, 'R', $maxDataRow, $this->locationOptions);            // Location
                $this->setColumnValidation($event, 'T', $maxDataRow, $this->departmentOptions);          // Department
                $this->setColumnValidation($event, 'U', $maxDataRow, $this->jobOptions);                 // Job Title
                $this->setColumnValidation($event, 'V', $maxDataRow, ['hr_manager', 'manager']);         // Report To
                $this->setColumnValidation($event, 'W', $maxDataRow, ['active', 'inactive']);            // Status
                $this->setColumnValidation($event, 'X', $maxDataRow, $this->shiftOptions);               // Shift
                $this->setColumnValidation($event, 'AB', $maxDataRow, $this->policyOptions);             // Policy
                $this->setColumnValidation($event, 'AD', $maxDataRow, $this->payTypeOptions);            // Compensation Pay Type
                $this->setColumnValidation($event, 'AE', $maxDataRow, ['hour', 'month', 'year']);        // Compensation Pay Rate

            },
        ];
    }

    private function setColumnValidation(AfterSheet $event, string $columnLetter, int $maxRow, array $options): void
    {
        if (empty($options)) {
            return;
        }

        $validation = $event->sheet->getDataValidation("{$columnLetter}2:{$columnLetter}{$maxRow}");
        $validation->setType(DataValidation::TYPE_LIST);
        $validation->setErrorStyle(DataValidation::STYLE_STOP);
        $validation->setAllowBlank(true); // Allow blank cells for optional fields
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setShowDropDown(true);
        $validation->setFormula1('"' . implode(',', $options) . '"');
    }
}
