<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LangarDay extends Model
{
    protected $table = 'langar_days';

    protected $fillable = ['service_label', 'served_on', 'menu_name', 'plates', 'seva_lead', 'ran_short', 'note'];

    protected $casts = ['served_on' => 'date', 'ran_short' => 'boolean'];
}
