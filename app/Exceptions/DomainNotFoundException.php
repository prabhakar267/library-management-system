<?php

namespace App\Exceptions;

class DomainNotFoundException extends DomainHttpException
{
    protected const STATUS = 404;
}
