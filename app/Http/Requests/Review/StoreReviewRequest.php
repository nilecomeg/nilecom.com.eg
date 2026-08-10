<?php

namespace App\Http\Requests\Review;

use App\Http\Requests\BaseRequest;
use Illuminate\Http\Request;

class StoreReviewRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $rules = [
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|min:3|max:255',
            'review'=>'required|min:3|max:512',
        ];
        return $rules;
    }
}
