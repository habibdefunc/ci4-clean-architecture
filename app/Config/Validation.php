<?php

namespace Config;

use App\Validation\ExampleValidation;
use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\StrictRules\CreditCardRules;
use CodeIgniter\Validation\StrictRules\FileRules;
use CodeIgniter\Validation\StrictRules\FormatRules;
use CodeIgniter\Validation\StrictRules\Rules;

class Validation extends BaseConfig
{
    // --------------------------------------------------------------------
    // Setup
    // --------------------------------------------------------------------

    /**
     * Stores the classes that contain the
     * rules that are available.
     *
     * @var list<string>
     */
    public array $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        ExampleValidation::class,
    ];

    /**
     * Specifies the views that are used to display the
     * errors.
     *
     * @var array<string, string>
     */
    public array $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    // --------------------------------------------------------------------
    // Rules
    // --------------------------------------------------------------------

    /**
     * @var array<string, string>
     */
    public array $exampleCreate = ExampleValidation::CREATE_RULES;

    /**
     * @var array<string, array<string, string>>
     */
    public array $exampleCreate_errors = ExampleValidation::ERRORS;

    /**
     * @var array<string, string>
     */
    public array $exampleUpdate = ExampleValidation::UPDATE_RULES;

    /**
     * @var array<string, array<string, string>>
     */
    public array $exampleUpdate_errors = ExampleValidation::ERRORS;
}
