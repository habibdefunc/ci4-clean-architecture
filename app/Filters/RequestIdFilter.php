<?php

declare(strict_types=1);

namespace App\Filters;

use App\Log\LogContext;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Propagates or generates X-Request-Id for every HTTP request
 * so all logs within the same request share a single correlation ID.
 */
class RequestIdFilter implements FilterInterface
{
    private const HEADER_NAME = 'X-Request-Id';

    /**
     * @param list<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        LogContext::reset();

        $incomingId = $request->getHeaderLine(self::HEADER_NAME);
        LogContext::setRequestId($incomingId !== '' ? $incomingId : null);

        return null;
    }

    /**
     * @param list<string>|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response->setHeader(self::HEADER_NAME, LogContext::getRequestId());
    }
}
