<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehillaNight extends Model
{
    protected $table = 'kehilla_nights';

    protected $fillable = ['gathering_name', 'host_name', 'meets_on', 'topic_name', 'open_new', 'seats', 'note'];

    protected $casts = ['meets_on' => 'date', 'open_new' => 'boolean'];
}
