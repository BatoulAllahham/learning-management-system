<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

<<<<<<<< HEAD:app/Http/Resources/SearchHistoryResource.php
class SearchHistoryResource extends JsonResource
========
class UserResource extends JsonResource
>>>>>>>> development:app/Http/Resources/UserResource.php
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
<<<<<<<< HEAD:app/Http/Resources/SearchHistoryResource.php
            'id' => $this->id,
            'search_key' => $this->search_key
========
            'id'=>$this->id,
            'username' => $this->username,
            'email' => $this->email,
>>>>>>>> development:app/Http/Resources/UserResource.php
        ];
    }
}
