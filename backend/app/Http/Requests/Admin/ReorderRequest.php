<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\ApiRequest;

/**
 * New order of the projects: the list of project ids, first = first.
 */
class ReorderRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'max:200'],
            'ids.*' => ['string', 'size:26', 'exists:projects,id'],
        ];
    }
}
