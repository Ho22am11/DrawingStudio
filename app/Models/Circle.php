<?php

namespace App\Models;

use App\Abstracts\Shape;

class Circle extends Shape
{
   protected $fillable = [
        'color',
        'borderWidth',
        'postion',
    ];

    public function draw(){

        $this->fill([
            'color' => 'white',
            'borderWidth' => '1px',
            'position' => '100px, 100px',
        ])->save();
    }

}
