<?php

namespace Validators;

use Src\Validator\AbstractValidator;

class RequireValidator extends AbstractValidator
{
    public function validate(): bool
    {
        if (empty($this->value) && $this->value !== '0') {
            $this->error = "Поле {$this->field} обязательно для заполнения";
            return false;
        }
        return true;
    }
}