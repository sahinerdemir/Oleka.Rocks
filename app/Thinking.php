<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Thinking extends Model
{
    public function getEditor()
    {
        return $this->belongsTo(Team::class,"editor");
    }
}
