<?php

class GeometryCalculator
{
    public function calculateCircleArea($radius)
    {
        if (!is_numeric($radius)) {
            throw new InvalidArgumentException("Radius must be numeric");
        }

        if ($radius < 0) {
            throw new InvalidArgumentException("Radius cannot be negative");
        }

        return pi() * $radius * $radius;
    }

    public function calculateRectangleArea($length, $width)
    {
        if (!is_numeric($length) || !is_numeric($width)) {
            throw new InvalidArgumentException("Length and width must be numeric");
        }

        if ($length < 0 || $width < 0) {
            throw new InvalidArgumentException("Rectangle sides cannot be negative");
        }

        return $length * $width;
    }
}
