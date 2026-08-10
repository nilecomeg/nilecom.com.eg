<?php

namespace App\Http\Requests\Order;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class SiteOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		$rules = [
            'pick_up' => 'required|exists:stations,id',
            'drop_off' => 'required|exists:stations,id',
        ];
        return $rules;
    }
}
