<?php

namespace App\Services;

use App\Exceptions\NotFoundException;
use App\Models\ExampleModel;
use Config\Services;
use Psr\Log\LoggerInterface;

class ExampleService
{
    private ?ExampleModel $exampleModel;
    private ?LoggerInterface $logger;

    public function __construct(?ExampleModel $exampleModel = null, ?LoggerInterface $logger = null)
    {
        $this->exampleModel = $exampleModel;
        $this->logger       = $logger;
    }

    private function model(): ExampleModel
    {
        return $this->exampleModel ??= Services::exampleModel();
    }

    private function logger(): LoggerInterface
    {
        return $this->logger ??= Services::logger();
    }

    /**
     * @return array{data: list<array<string, mixed>>, paging: array<string, int>}
     */
    public function list(?string $name = null, int $page = 1, int $size = 10): array
    {
        $page = max(1, $page);
        $size = max(1, min(100, $size));

        $builder = $this->model();
        if ($name !== null && trim($name) !== '') {
            $builder = $builder->like('name', trim($name));
        }

        $totalItem = $builder->countAllResults(false);
        $items     = $builder->orderBy('created_at', 'DESC')
            ->findAll($size, ($page - 1) * $size);

        return [
            'data'   => $items,
            'paging' => [
                'page'       => $page,
                'size'       => $size,
                'total_item' => $totalItem,
                'total_page' => (int) ceil($totalItem / $size),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function get(string $id): array
    {
        $item = $this->model()->find($id);
        if ($item === null) {
            throw new NotFoundException('Example not found');
        }

        return $item;
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array<string, mixed>
     */
    public function create(array $input): array
    {
        $name        = trim((string) ($input['name'] ?? ''));
        $description = isset($input['description']) ? trim((string) $input['description']) : null;

        $id = $this->generateUuid();

        $this->model()->insert([
            'id'          => $id,
            'name'        => $name,
            'description' => $description,
        ]);

        $this->logger()->info('Example created', ['example_id' => $id]);

        return $this->get($id);
    }

    /**
     * @param array<string, mixed> $input
     *
     * @return array<string, mixed>
     */
    public function update(string $id, array $input): array
    {
        $this->get($id);

        $name        = trim((string) ($input['name'] ?? ''));
        $description = isset($input['description']) ? trim((string) $input['description']) : null;

        $this->model()->update($id, [
            'name'        => $name,
            'description' => $description,
        ]);

        $this->logger()->info('Example updated', ['example_id' => $id]);

        return $this->get($id);
    }

    public function delete(string $id): bool
    {
        $this->get($id);

        $deleted = (bool) $this->model()->delete($id);
        $this->logger()->info('Example deleted', ['example_id' => $id]);

        return $deleted;
    }

    private function generateUuid(): string
    {
        $bytes    = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
