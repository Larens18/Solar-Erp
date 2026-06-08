<?php

namespace App\Models;

use App\Traits\HasDynamicDependencies;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Phase extends Model
{
    use SoftDeletes, HasDynamicDependencies;

    protected $table = 'phases';

    protected $fillable = [
        'name',
        'phase_type',
        'sequence_order',
        'is_mandatory',
        'description',
    ];
    public function taskMasters()
    {
        return $this->hasMany(TaskMaster::class, 'phase_id');
    }
}
