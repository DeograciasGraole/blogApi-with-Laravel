<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Post;
class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'image_url'=>$this->image_url,
            'title'=>$this->title,
            'description'=>$this->description,
            'date_created'=>$this->created_at,
            'owner'=>new UserResource($this->whenLoaded('user'))
        ];
    }
}
