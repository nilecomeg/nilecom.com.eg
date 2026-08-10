<?php

namespace App\Http\Requests\Job;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class UpdateJobRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'image' => 'sometimes|mimes:jpeg,jpg,png|max:20000',
            'cate_id'=>'required',
        ];
        return array_merge($rules, RequestHelper::transRules([
            'name' => 'required|min:3,max:255',
            'header' => 'required|min:3,max:255',
            'description' => 'required|min:3',
        ]));
    }
}
