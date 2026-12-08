<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OptionGroup extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = ['required' => 'boolean'];

    public function options(): HasMany
    {
        return $this->hasMany(Option::class, 'group_id')->orderBy('sort')->orderBy('id');
    }
}