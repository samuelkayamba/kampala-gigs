<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ListingResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'company' => $this->company,
            'location' => $this->location,
            'district' => $this->district,
            'job_type' => $this->job_type,
            'salary_ugx' => $this->salary_ugx,
            'whatsapp_number' => $this->whatsapp_number,
            'email' => $this->email,
            'website' => $this->website,
            'tags' => $this->tags,
            'description' => $this->description,
            'logo' => $this->logo,
            'featured' => $this->isFeatured(),
        ];
    }
}