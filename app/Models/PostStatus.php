<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostStatus extends Model
{
    public function Post() {
        return $this->hasMany(Post::class);
    }
}
