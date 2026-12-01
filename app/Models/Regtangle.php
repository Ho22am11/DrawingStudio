<?php

namespace App\Models;

use App\Abstracts\Shape;

class Regtangle extends Shape
{
    protected $fillable = [
        'color',
        'borderWidth',
        'position',
    ];

    public function draw(){

        $this->fill([
            'color' => 'white',
            'borderWidth' => '2px',
            'position' => '100px, 150px',
        ])->save();
    }


}
