<?php

namespace App\Http\Requests\Event;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class UpdateEventRequest extends BaseRequest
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
            'categ_id'=>'required',
        ];
        return $rules;
    }
}
