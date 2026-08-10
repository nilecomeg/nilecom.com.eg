<?php

namespace App\Http\Requests\Category;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class UpdateCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(RequestHelper::transRules([
            'name' => 'required|min:3|max:255',
        ]));
    }
}
