<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    protected $table = 'clinical_sessions';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
        ];
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
