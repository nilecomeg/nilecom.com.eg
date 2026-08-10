<?php

namespace App\Http\Requests\Children;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateChildrenRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'image' => 'sometimes|mimes:jpeg,jpg,png|max:20000',
            'grade' => 'required|max:255',
            'name' => 'required|max:255',
            'email' => 'required|email',
            'class_id'=>'required',
            'phone' => 'required',
        ];
        return $rules;
    }
}
