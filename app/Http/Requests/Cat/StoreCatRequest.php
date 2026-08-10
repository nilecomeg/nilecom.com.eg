<?php

namespace App\Http\Requests\Cat;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class StoreCatRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		$rules = [
            'status' => 'sometimes',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3|max:255',
        ]));
    }
}
