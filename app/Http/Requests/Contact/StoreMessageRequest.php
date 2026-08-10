<?php

namespace App\Http\Requests\Contact;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class StoreMessageRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'subject' => 'required|min:3|max:255',
            'message'=>'required|min:3|max:512',
        ];
        return $rules;
    }
}
