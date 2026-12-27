<?php

namespace App\Controllers;

use App\Services\ExampleService;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Throwable;

class ExampleController extends BaseApiController
{
    private ExampleService $exampleService;

    public function __construct(?ExampleService $exampleService = null)
    {
        $this->exampleService = $exampleService ?? Services::exampleService();
    }

    public function index(): ResponseInterface
    {
        try {
            $name = $this->request->getGet('name');
            $page = (int) ($this->request->getGet('page') ?? 1);
            $size = (int) ($this->request->getGet('size') ?? 10);

            $result = $this->exampleService->list(
                $name !== null ? (string) $name : null,
                $page,
                $size
            );

            return $this->respondSuccess($result['data'], 200, $result['paging']);
        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }

    public function show(string $id): ResponseInterface
    {
        try {
            return $this->respondSuccess($this->exampleService->get($id));
        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }

    public function create(): ResponseInterface
    {
        try {
            $payload = (array) ($this->request->getJSON(true) ?? $this->request->getPost() ?? []);

            if (! $this->validateData($payload, 'exampleCreate')) {
                return $this->respondError('Validation failed', 400, $this->validator->getErrors());
            }

            $item = $this->exampleService->create($payload);

            return $this->respondSuccess($item, 201);
        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }

    public function update(string $id): ResponseInterface
    {
        try {
            $payload = (array) ($this->request->getJSON(true) ?? $this->request->getRawInput() ?? []);

            if (! $this->validateData($payload, 'exampleUpdate')) {
                return $this->respondError('Validation failed', 400, $this->validator->getErrors());
            }

            $item = $this->exampleService->update($id, $payload);

            return $this->respondSuccess($item);
        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }

    public function delete(string $id): ResponseInterface
    {
        try {
            return $this->respondSuccess($this->exampleService->delete($id));
        } catch (Throwable $e) {
            return $this->handleException($e);
        }
    }
}
