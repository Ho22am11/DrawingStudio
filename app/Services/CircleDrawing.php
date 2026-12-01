<?php

namespace App\Services;

use App\Models\Circle;

class CircleDrawing extends Drawing
{
    public function createShape()
    {
        return new Circle();
    }
}
