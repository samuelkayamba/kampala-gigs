<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobApplicationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'listing_id' => $this->listing_id,
            'status' => $this->status,
            'cover_letter' => $this->cover_letter,
            'created_at' => $this->created_at,
            'listing' => $this->whenLoaded('listing', function () {
                return $this->listing ? [
                    'id' => $this->listing->id,
                    'title' => $this->listing->title,
                    'company' => $this->listing->company,
                    'location' => $this->listing->location,
                    'district' => $this->listing->district,
    ] : null;
}),
        ];
    }
}
