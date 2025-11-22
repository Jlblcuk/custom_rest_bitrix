<?php

namespace Custom\Rest\Exceptions;

use \Exception;

class ExampleException extends Exception
{
    public function __construct()
    {
        parent::__construct('Не найдены элементы инфоблока', 400);
    }
}