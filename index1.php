<?php

class Disk implements Figure
{
    private $r;

    public function __construct($r)
    {
        $this->r = $r;
    }

    public function getSquare()
    {
        return pi() * $this->r * $this->r;
    }

    public function getPerimeter()
    {
        return 2 * pi() * $this->r;
    }
}