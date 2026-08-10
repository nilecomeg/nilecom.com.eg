<?php

namespace App\Http\Requests\About;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class UpdateAboutRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'about' => 'required|min:3,max:255',
        ];
        return $rules;
    }
}
