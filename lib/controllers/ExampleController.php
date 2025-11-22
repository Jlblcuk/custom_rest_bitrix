<?php

namespace Custom\Rest\Controllers;

use Custom\Rest\Exceptions\ExampleException;
use Psr\Http\Message\ResponseInterface;
use Bitrix\Main\Loader;
use Bitrix\Iblock\ElementTable;

class ExampleController extends BaseController
{
    public function getElements(ResponseInterface $response): ResponseInterface
    {
        return $this->handle(function () {
            Loader::includeModule('iblock');

            $elements = ElementTable::getList([
                'select' => ['ID', 'NAME'],
                'limit' => 10
            ])->fetchAll();

            if (empty($elements)) {
                throw new ExampleException();
            }

            return $elements;
        }, $response);
    }
}
