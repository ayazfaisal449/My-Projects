<?php
namespace App\Http\Requests\Api\Client;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'broker_id'          => 'required|exists:brokers,id',
            'due_date'           => 'required|date|after_or_equal:today',
            'customer_name'      => 'required|string|max:255',
            'customer_email'     => 'required|email|max:255',
            'customer_phone'     => 'required|string|max:20',
            'amount'             => 'required|numeric|min:0',
            'currency'           => 'required|string|size:3',
            'note'               => 'nullable|string',
            'documents'          => 'nullable|array',
            'documents.*'        => 'file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:5120',
            'delete_documents'   => 'nullable|array',
            'delete_documents.*' => 'exists:documents,id',
        ];
    }
}
