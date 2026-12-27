<?php

namespace App\Validation;

class ExampleValidation
{
    /**
     * Validation rules for creating an example resource.
     *
     * @var array<string, string>
     */
    public const CREATE_RULES = [
        'name'        => 'required|string|not_blank|max_length[100]',
        'description' => 'permit_empty|string|max_length[500]',
    ];

    /**
     * Validation rules for updating an example resource.
     *
     * @var array<string, string>
     */
    public const UPDATE_RULES = [
        'name'        => 'required|string|not_blank|max_length[100]',
        'description' => 'permit_empty|string|max_length[500]',
    ];

    /**
     * Custom error messages for example validation rules.
     *
     * @var array<string, array<string, string>>
     */
    public const ERRORS = [
        'name' => [
            'required'   => 'Field name is required.',
            'not_blank'  => 'Field name cannot be blank.',
            'max_length' => 'Field name must be at most 100 characters.',
        ],
        'description' => [
            'max_length' => 'Field description must be at most 500 characters.',
        ],
    ];

    /**
     * Custom rule: ensures a string is not empty or whitespace-only.
     */
    public function not_blank(?string $value): bool
    {
        return $value !== null && trim($value) !== '';
    }
}
