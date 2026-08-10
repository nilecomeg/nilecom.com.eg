<?php

namespace App\Http\Requests\Article;

use App\Http\Requests\BaseRequest;
use App\Helpers\Request as RequestHelper;

class StoreArticleReportRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		$rules = [
            'article_id' => 'required|exists:articles,id',
            'user_id' => 'sometimes|exists:users,id',
            'report'=>'required|min:3',
        ];
        return $rules;
    }
}
