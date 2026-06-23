<?php

namespace App\Modules\ITjob\Resources;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Http\Request;

class ItJobCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */

    public $collects = ItJobResource::class;
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}