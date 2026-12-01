<?php

namespace App\Models;

use App\Abstracts\Shape;

class Square extends Shape
{
    protected $fillable = [
        'color',
        'borderWidth',
        'position',
    ];

    public function draw(){

        $this->fill([
            'color' => 'white',
            'borderWidth' => '4px',
            'position' => '150px, 150px',
        ])->save();
    }


}
