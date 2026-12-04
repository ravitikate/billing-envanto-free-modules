<?php

namespace App\Exceptions;

use Illuminate\Contracts\Support\Jsonable;
use JsonSerializable;
use RuntimeException;

class ApiException extends RuntimeException implements JsonSerializable, Jsonable
{
    protected int $statusCode;
    protected int $errorCode;
    protected ?int $innerError;
    protected array $details;

    public function __construct(
        ?string $message = null,
        ?\Throwable $previous = null,
        ?int $code = null,
        ?int $statusCode = null,
        ?int $innerError = null,
        array $details = []
    ) {
        $this->statusCode = $statusCode ?? 400;
        $this->errorCode = $code ?? 1;
        $this->innerError = $innerError;
        $this->details = $details;

        parent::__construct($message ?? 'An unknown error occurred', $this->errorCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function toJson($options = 0): string
    {
        return json_encode($this->jsonSerialize(), $options) ?: '{}';
    }

    public function jsonSerialize(): array
    {
        $error = [
            'message' => $this->getMessage(),
            'code' => $this->getCode(),
        ];

        if ($this->details !== []) {
            $error['details'] = $this->details;
        }

        if ($this->innerError !== null) {
            $error['innererror'] = ['code' => $this->innerError];
        }

        return [
            'message' => $this->getMessage(),
            'error' => $error,
        ];
    }
}
