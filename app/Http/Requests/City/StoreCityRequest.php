<?php

namespace App\Http\Requests\City;

use App\Helpers\Request as RequestHelper;
use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class StoreCityRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'image' => 'required|mimes:jpeg,jpg,png|max:20000|dimensions:min_width=270,min_height=215',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3',
        ]));
    }
}
