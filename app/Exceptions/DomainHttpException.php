<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

// Estende HttpException para o Laravel não registrar no log como erro do servidor.
abstract class DomainHttpException extends HttpException
{
    protected const STATUS = 422;

    public function __construct(string $message, ?Throwable $previous = null)
    {
        parent::__construct(static::STATUS, $message, $previous);
    }
}
