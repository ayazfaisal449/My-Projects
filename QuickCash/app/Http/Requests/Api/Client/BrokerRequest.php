<?php
namespace App\Http\Requests\Api\Client;

use Illuminate\Foundation\Http\FormRequest;

class BrokerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $brokerId = $this->input('broker_id');

        return [
            'code'      => 'required|string|max:255|unique:brokers,code,' . ($brokerId ?? 'NULL'),
            'name'      => 'required|string|max:255',
            'broker_id' => 'sometimes|required|exists:brokers,id,user_id,' . auth()->id(),
        ];
    }

    public function messages()
    {
        return [
            'code.unique'      => 'This broker code is already in use',
            'broker_id.exists' => 'The selected broker does not exist or doesn\'t belong to you',
        ];
    }
}
