<?php

namespace App\Services;

use App\Models\Square;

class SquareDrawing extends Drawing
{
    public function createShape()
    {
        return new Square();
    }
}
