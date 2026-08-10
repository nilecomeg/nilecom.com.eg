<?php

namespace App\Http\Requests\Research;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class UpdateResearchRequest extends BaseRequest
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
            'cat_id'=>'required',
        ];
        return $rules;
    }
}
