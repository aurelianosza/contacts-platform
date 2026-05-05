<?php

namespace App\Domain\Exceptions;

use DomainException;

class BaseDomainException extends DomainException
{
    public function __construct(
        string $message = "",
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function handle()
    {
        return response()->view('errors.500', [], 500);
    }

    public static function modelNotFound(string $model, int $id): self
    {
        return new ModelNotFoundException($model, $id);
    }
}
