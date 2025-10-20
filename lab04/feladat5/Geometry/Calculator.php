<?php

namespace Geometry;

class Calculator {
    public static function totalArea(array $shapes): float {
        $total = 0;
        foreach ($shapes as $shape) {
            $total += $shape->getArea();
        }
        return $total;
    }

    public static function totalPerimeter(array $shapes): float {
        $total = 0;
        foreach ($shapes as $shape) {
            $total += $shape->getPerimeter();
        }
        return $total;
    }
}
