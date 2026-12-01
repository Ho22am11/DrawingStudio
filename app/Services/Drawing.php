<?php

namespace App\Services;

abstract class Drawing
{

    public function drawShape()
    {
        $shape= $this->createShape();

        $shape->draw();
    }

    abstract function createShape();
}
