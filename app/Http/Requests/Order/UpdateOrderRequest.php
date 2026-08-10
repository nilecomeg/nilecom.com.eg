<?php

namespace App\Http\Requests\Order;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateOrderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'status' => 'required',
            'total' => 'required',
            'station1_id' => 'required|exists:stations,id',
            'station2_id' => 'required|exists:stations,id',
            'user_id' => 'required|exists:users,id',
            'trip_id' => 'required|exists:trips,id',
        ];
        return $rules;
    }
}
