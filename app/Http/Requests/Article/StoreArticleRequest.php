<?php

namespace App\Http\Requests\Article;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;
use Illuminate\Http\Request;

class StoreArticleRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'image' => 'required|mimes:jpeg,jpg,png|max:20000',
            'type_id'=>'required',
        ];
        return $rules;
    }
}
