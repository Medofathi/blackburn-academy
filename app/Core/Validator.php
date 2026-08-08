<?php

namespace App\Core;

class Validator
{
    protected array $errors = [];

    protected array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * Required Field
     */
    public function required(string $field, string $message = null): self
    {
        $value = trim($this->data[$field] ?? '');

        if ($value === '') {

            $this->errors[$field][] =
                $message ?? ucfirst($field).' is required.';

        }

        return $this;
    }

    /**
     * Email Validation
     */
    public function email(string $field, string $message = null): self
    {
        $value = $this->data[$field] ?? '';

        if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {

            $this->errors[$field][] =
                $message ?? 'Invalid email address.';

        }

        return $this;
    }

    /**
     * Minimum Length
     */
    public function min(string $field, int $length): self
    {
        $value = trim($this->data[$field] ?? '');

        if (strlen($value) < $length) {

            $this->errors[$field][] =
                ucfirst($field)." must be at least {$length} characters.";

        }

        return $this;
    }

    /**
     * Maximum Length
     */
    public function max(string $field, int $length): self
    {
        $value = trim($this->data[$field] ?? '');

        if (strlen($value) > $length) {

            $this->errors[$field][] =
                ucfirst($field)." may not exceed {$length} characters.";

        }

        return $this;
    }

    /**
     * Numeric
     */
    public function numeric(string $field): self
    {
        $value = $this->data[$field] ?? '';

        if ($value !== '' && !is_numeric($value)) {

            $this->errors[$field][] =
                ucfirst($field).' must be numeric.';

        }

        return $this;
    }

    /**
     * Match Fields
     */
    public function same(string $field, string $other): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$other] ?? '')) {

            $this->errors[$field][] =
                ucfirst($field)." must match {$other}.";

        }

        return $this;
    }

    /**
     * In Array
     */
    public function in(string $field, array $values): self
    {
        $value = $this->data[$field] ?? '';

        if (!in_array($value, $values, true)) {

            $this->errors[$field][] =
                ucfirst($field).' contains an invalid value.';

        }

        return $this;
    }

    /**
     * Custom Error
     */
    public function addError(string $field, string $message): self
    {
        $this->errors[$field][] = $message;

        return $this;
    }

    /**
     * Get Errors
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * First Error
     */
    public function first(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /**
     * Validation Passed
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }

    /**
     * Validation Failed
     */
    public function fails(): bool
    {
        return !$this->passes();
    }
}