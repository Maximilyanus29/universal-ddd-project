<?php
declare(strict_types=1);
namespace Infrastructure;



class Config
{
    public function __construct()
    {

    }

    public function get($key)
    {
        if (isset($this->services[$key])) {
            return $this->services[$key];
        }
        return null;
    }

}