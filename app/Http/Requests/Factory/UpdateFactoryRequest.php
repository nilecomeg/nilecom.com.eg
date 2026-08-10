<?php

namespace App\Http\Requests\Factory;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class UpdateFactoryRequest extends BaseRequest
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
            'logo' => 'sometimes|mimes:jpeg,jpg,png|max:20000',
            'name' => 'required|min:3,max:255',
        ];
        return $rules;
    }
}
