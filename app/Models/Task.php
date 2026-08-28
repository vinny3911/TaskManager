<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\PriorityEnum;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'completed',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
            'priority' => PriorityEnum::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
