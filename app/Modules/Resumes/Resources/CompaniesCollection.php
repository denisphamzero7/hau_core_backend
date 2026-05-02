<?php

namespace App\Modules\Resumes\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CompaniesCollection extends ResourceCollection
{
    public $collects = CompaniesResource::class;

    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
}
