<?php

namespace App\Http\Requests\Sub1;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateSub1Request extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		$rules = [
            'category_id' => 'required',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3|max:255',
        ]));
    }
}
