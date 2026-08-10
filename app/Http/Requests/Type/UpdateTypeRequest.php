<?php

namespace App\Http\Requests\Type;

use App\Helpers\Request as RequestHelper;
use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateTypeRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        return array_merge(RequestHelper::transRules([
            'name' => 'required|min:3',
        ]));
    }
}
