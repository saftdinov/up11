<?php

namespace Src\Validator;

class Validator
{
    private $data;
    private $rules;
    private $messages;
    private $errors = [];

    public function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data = $data;
        $this->rules = $rules;
        $this->messages = $messages;
    }

    public function validate(): bool
    {
        foreach ($this->rules as $field => $fieldRules) {
            foreach ($fieldRules as $rule) {
                $validatorClass = $this->getValidatorClass($rule);

                if ($validatorClass) {
                    $validator = new $validatorClass($this->data[$field] ?? null, $field);

                    if (!$validator->validate()) {
                        $this->errors[$field][] = $validator->getError();
                    }
                }
            }
        }

        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !$this->validate();
    }

    public function errors(): array
    {
        return $this->errors;
    }

    private function getValidatorClass($rule): ?string
    {
        $validators = config('app')['validators'] ?? [];
        return $validators[$rule] ?? null;
    }
}