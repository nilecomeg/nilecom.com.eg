<?php

namespace App\Http\Requests\Categ;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateCategRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		$rules = [
            'image' => 'sometimes|mimes:jpeg,jpg,png|max:20000',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3|max:255',
        ]));
    }
}
