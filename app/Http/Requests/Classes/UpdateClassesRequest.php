<?php

namespace App\Http\Requests\Classes;

use App\Helpers\Request as RequestHelper;
use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateClassesRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'name' => 'required|min:3',
        ];
        return $rules;
    }
}
