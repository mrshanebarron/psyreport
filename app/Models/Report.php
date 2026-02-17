<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'diagnoses' => 'array',
            'signed_at' => 'datetime',
        ];
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }
}
