<?php
namespace Stilmark\Base\Test\Controllers;

final class FailController
{
    public function explode(): array
    {
        throw new \RuntimeException('synthetic controller failure');
    }
}
