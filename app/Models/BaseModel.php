<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    public function getTable()
    {
        $prefix = env('DB_TABLE_PREFIX', '');
        return $prefix . parent::getTable();
    }
}
