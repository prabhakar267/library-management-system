<?php

namespace Tests\Unit\Exceptions;

use App\Exceptions\BusinessRuleException;
use App\Exceptions\DomainHttpException;
use App\Exceptions\DomainNotFoundException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class DomainHttpExceptionTest extends TestCase
{
    public static function exceptions(): array
    {
        return [
            'registro inexistente' => [DomainNotFoundException::class, 404],
            'regra de negócio' => [BusinessRuleException::class, 422],
        ];
    }

    #[DataProvider('exceptions')]
    public function test_exception_carries_message_and_client_error_status(string $class, int $status): void
    {
        $exception = new $class('Invalid Student ID');

        $this->assertInstanceOf(DomainHttpException::class, $exception);
        $this->assertSame('Invalid Student ID', $exception->getMessage());
        $this->assertSame($status, $exception->getStatusCode());
    }

    public function test_keeps_the_previous_exception(): void
    {
        $previous = new RuntimeException('falha original');

        $exception = new BusinessRuleException('Book not available for issue', $previous);

        $this->assertSame($previous, $exception->getPrevious());
    }

    public function test_module_can_define_a_more_specific_exception(): void
    {
        $exception = new class('Student cannot issue any more books') extends BusinessRuleException {};

        $this->assertInstanceOf(BusinessRuleException::class, $exception);
        $this->assertSame(422, $exception->getStatusCode());
    }
}
