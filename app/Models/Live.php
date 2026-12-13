<?php

namespace App\Models;

use App\Support\Youtube;
use Illuminate\Database\Eloquent\Model;

/** Siaran langsung YouTube: pengurus cukup mengisi judul dan linknya. */
class Live extends Model
{
    protected $fillable = ['title', 'youtube_url'];

    public function youtubeId(): ?string
    {
        return Youtube::id($this->youtube_url);
    }
}
