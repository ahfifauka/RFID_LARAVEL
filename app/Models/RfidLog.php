<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfidLog extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'rfid_tag', 'tag_uid');
    }
}
