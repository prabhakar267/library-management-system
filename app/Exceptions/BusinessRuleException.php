<?php

namespace App\Exceptions;

class BusinessRuleException extends DomainHttpException
{
    protected const STATUS = 422;
}
