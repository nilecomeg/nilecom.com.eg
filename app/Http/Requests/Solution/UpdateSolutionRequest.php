<?php

namespace App\Http\Requests\Solution;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateSolutionRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'image' => 'sometimes|mimes:jpeg,jpg,webp,png',
            'status' => 'required',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3|max:255',
            'description' => 'required|min:3',
        ]));
    }
}
