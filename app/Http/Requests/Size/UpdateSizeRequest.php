<?php

namespace App\Http\Requests\Size;

use App\Helpers\Request as RequestHelper;
use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class UpdateSizeRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        return [
            'name' => 'required|max:255',
        ];
    }
}
