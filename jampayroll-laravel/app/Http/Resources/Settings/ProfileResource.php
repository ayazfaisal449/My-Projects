<?php

namespace App\Http\Resources\Settings;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): ?array
    {
        if ($request->query('type') == 'personal_information') 
        {
            $employee = $this->employee;
            return $this->resource ? [
                'trn' => $employee->trn ?? '', 
                'image' => getProfileImage(),
                'first_name' => $employee->first_name ?? '',
                'last_name' => $employee->last_name ?? '',
                'email' => $employee->email ?? '',
                'mobile' => $employee->mobile ?? '',
                'dob' => $employee->dob ?? '',
                'gender' => $employee->gender ?? '',
                'marital_status' => $employee->martial_status ?? '',
                'nationality' => $employee->nationality ?? '',
                'comment' => $employee->comment ?? '',
                'city' => $address->city ?? '',
                'street_address' => $address->street_address ?? '',
                'post_office' => $address->post_office ?? '',
                'parish' => $address->parish_city ?? '',
            ] : null;
        } elseif ($request->query('type') == 'employment_detail') 
        {
            $employee = $this->employee;
            $company = $employee->companyDetails;
            return $this->resource ? [
                'employee_id' => $employee->id ?? '',
                'email' => $company->email ?? '',
                'department' => $company->department ?? '',
                'job_title' => $company->job_title ?? '',
                'status' => $this->verify == '1' ? 'Active' : 'Inactive',
                'role' => ucfirst($this->getRoleNames()[0] ?? ''),
                'hire_date' => $company->hire_date ?? '',
                'location' => $company->location ?? '',
                'is_contract' => $company->is_contractor == '1' ? 'Yes' : 'No',
                'shift' => ucfirst($company->shift ?? ''),
            ] : null;
        } elseif ($request->query('type') == 'bank_information') 
        {
            $bank = $this->employee->bank;
            return $this->resource ? [
                'account_holder_name' => $bank->account_holder_name ?? '',
                'account_number' => $bank->account_number ?? '',
                'cheque' => ucfirst($bank->cheque ?? ''),
                'bank_name' => $bank->bank_name ?? '',
                'bank_branch' => $bank->branch ?? '',
                'bank_code' => $bank->bank_code ?? '',
                'account_type' => ucfirst($bank->account_type ?? ''),
            ] : null;
        } else {
            // return parent::toArray($request);
            return null;
        }
    }
}

