<?php

namespace Tests\Unit;

use App\Exceptions\ApiException;
use PHPUnit\Framework\TestCase;

class ApiExceptionTest extends TestCase
{
    public function test_it_serializes_the_api_error_shape_and_status(): void
    {
        $exception = new ApiException('Invalid upload', null, 422, 422, 2023, ['field' => 'file']);

        $this->assertSame(422, $exception->getStatusCode());
        $this->assertSame([
            'message' => 'Invalid upload',
            'error' => [
                'message' => 'Invalid upload',
                'code' => 422,
                'details' => ['field' => 'file'],
                'innererror' => ['code' => 2023],
            ],
        ], $exception->jsonSerialize());
    }
}
