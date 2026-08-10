<?php

namespace App\Http\Requests\Contact;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class StoreApplyRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|min:3',
            'company'=>'required|min:3',
        ];
        return $rules;
    }
}
