<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

abstract class AbstractApiController extends AbstractController
{
    /** @return array<string, mixed> */
    protected function decodeJson(Request $request): array
    {
        $data = json_decode($request->getContent() ?: '{}', true);
        if (!\is_array($data)) {
            throw new \InvalidArgumentException('Invalid JSON payload.');
        }
        return $data;
    }

    protected function jsonOk(mixed $data, int $status = 200): JsonResponse
    {
        return $this->json(['success' => true, 'data' => $data], $status);
    }

    protected function jsonError(string $message, int $status = 400): JsonResponse
    {
        return $this->json(['success' => false, 'error' => $message], $status);
    }
}
