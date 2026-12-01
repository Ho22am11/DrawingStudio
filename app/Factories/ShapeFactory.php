<?php

namespace App\Factories;

use App\Services\RectangleDrawing;
use App\Services\CircleDrawing;
use App\Services\SquareDrawing;

class ShapeFactory
{
    public static function createShape($shapeType)
    {

        return match ($shapeType){
            'rectangle' => new RectangleDrawing(),
            'circle' => new CircleDrawing(),
            'square' => new SquareDrawing(),
            default => throw new \Exception("Invalid shape type: $shapeType"),
        };
    }
}
