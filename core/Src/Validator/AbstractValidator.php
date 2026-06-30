<?php

namespace Src\Validator;

abstract class AbstractValidator
{
    protected $value;
    protected $field;
    protected $error;

    public function __construct($value, $field)
    {
        $this->value = $value;
        $this->field = $field;
    }

    abstract public function validate(): bool;

    public function getError(): string
    {
        return $this->error;
    }
}