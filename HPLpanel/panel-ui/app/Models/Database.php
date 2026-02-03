<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Database extends Model
{
    protected $fillable = ['tenant_id', 'name', 'username', 'host'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
