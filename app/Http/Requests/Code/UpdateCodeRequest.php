<?php

namespace App\Http\Requests\Code;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateCodeRequest extends BaseRequest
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
            'amount' => 'sometimes',
            'percentage' => 'sometimes',
            'usage'=>'required',
            'status'=>'sometimes',
        ];
        return $rules;
    }
}
