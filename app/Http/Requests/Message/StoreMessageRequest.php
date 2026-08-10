<?php

namespace App\Http\Requests\Message;

use App\Helpers\Request as RequestHelper;
use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class StoreMessageRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        return array_merge(RequestHelper::transRules([
            'message' => 'required|max:1024',
        ]));
    }
}
