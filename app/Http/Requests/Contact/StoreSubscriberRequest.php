<?php

namespace App\Http\Requests\Contact;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class StoreSubscriberRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'email' => 'required|email|max:255|unique:subscribers',
        ];
        return $rules;
    }
}
