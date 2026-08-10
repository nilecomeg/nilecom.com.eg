<?php

namespace App\Http\Requests\Advertising;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class UpdateAdvertisingRequest extends BaseRequest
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
            'page' => 'required|min:3,max:255',
            'url' => 'required|min:3,max:512',
            'size' => 'required|min:3,max:255',
        ];
        return $rules;
    }
}
