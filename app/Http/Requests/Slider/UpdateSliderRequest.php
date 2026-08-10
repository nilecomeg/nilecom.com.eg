<?php

namespace App\Http\Requests\Slider;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateSliderRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		return [
            'image' => 'required|mimes:jpeg,jpg,png|max:20000',
            'status' =>'sometimes'
        ];
    }
}
