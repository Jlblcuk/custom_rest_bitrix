<?php

namespace Custom\Rest\Controllers;

use Psr\Http\Message\ResponseInterface;

class BaseController
{
    /**
     * @param callable $action
     * @param ResponseInterface $response
     * @return ResponseInterface
     */
    protected function handle(callable $action, ResponseInterface $response): ResponseInterface
    {
        try {
            $result = $action();
            return $this->buildResponse($response, [
                'data' => $result,
                'message' => $result['message'] ?? null
            ]);
        } catch (\Exception $e) {
            return $this->buildResponse($response, [
                'message' => $e->getMessage(),
                'errors' => [$e->getMessage()]
            ], 500);
        }
    }

    /**
     * @param ResponseInterface $response
     * @param array $data
     * @param int $statusCode
     * @return ResponseInterface
     */
    protected function buildResponse(
        ResponseInterface $response,
        array             $data,
        int               $statusCode = 200
    ): ResponseInterface
    {
        $standardResponse = [
            'message' => $data['message'] ?? null,
            'data' => $data['data'] ?? null,
            'errors' => $data['errors'] ?? null
        ];

        $response->getBody()->write(json_encode($standardResponse, JSON_UNESCAPED_UNICODE));

        return $response->withHeader('Content-Type', 'application/json')->withStatus($statusCode);
    }
}