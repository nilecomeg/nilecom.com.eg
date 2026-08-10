<?php

namespace App\Http\Requests\Sub2;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateSub2Request extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		$rules = [
            'sub1_id' => 'required',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3|max:255',
        ]));
    }
}
