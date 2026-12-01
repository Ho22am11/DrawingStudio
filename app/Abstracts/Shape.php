<?php

namespace App\Abstracts;

use Illuminate\Database\Eloquent\Model;

abstract class Shape extends Model
{

    abstract public function draw();

    public function copy()
    {
        return $this->replicate();
    }
}
