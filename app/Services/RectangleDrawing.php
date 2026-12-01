<?php

namespace App\Services;

use App\Models\Retangle;
class RectangleDrawing extends Drawing
{
    public function createShape()
    {
        return new Retangle();
    }
}
