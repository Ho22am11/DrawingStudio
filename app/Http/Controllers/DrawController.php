<?php

namespace App\Http\Controllers;

use App\Factories\ShapeFactory;
use Illuminate\Http\Request;

class DrawController extends Controller
{
    public function Logic(Request $request)
    {
        $shape_type = $request->shape;

        $shape = App(ShapeFactory::class)->createShape($shape_type);

        $shape->drawShape($shape);

        $copy = $shape->copy();

        $copy->color = 'black';

        $copy->save();


    }

    public function copy(Request $request)
    {

    }
}
