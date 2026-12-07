<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Team extends Model
{
    public function notes()
    {
        return $this->hasMany(Thinking::class,"editor")->orderBy("created_at")->where("type",1);
    }

    public function presentations()
    {
        return $this->hasMany(Thinking::class,"editor")->orderBy("created_at")->where("type",2);
    }

    public function talks()
    {
        return $this->hasMany(Thinking::class,"editor")->orderBy("created_at")->where("type",3);
    }
}
