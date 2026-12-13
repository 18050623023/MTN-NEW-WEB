<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmalanLine extends Model
{
    protected $fillable = ['amalan_id', 'sort_order', 'heading', 'arabic', 'latin', 'translation', 'repeat', 'note'];

    protected function casts(): array
    {
        return ['repeat' => 'integer', 'sort_order' => 'integer'];
    }

    public function amalan(): BelongsTo
    {
        return $this->belongsTo(Amalan::class);
    }
}
