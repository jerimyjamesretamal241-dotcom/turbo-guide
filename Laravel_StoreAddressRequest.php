// Laravel Request Validation Class
// Place this in: app/Http/Requests/StoreAddressRequest.php

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'region_code' => 'required|string',
            'region_name' => 'required|string',
            'province_code' => 'required|string',
            'province_name' => 'required|string',
            'city_code' => 'required|string',
            'city_name' => 'required|string',
            'barangay_code' => 'required|string',
            'barangay_name' => 'required|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'region_code.required' => 'Please select a region.',
            'province_code.required' => 'Please select a province.',
            'city_code.required' => 'Please select a city/municipality.',
            'barangay_code.required' => 'Please select a barangay.',
        ];
    }
}
