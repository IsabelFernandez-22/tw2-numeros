<?php
declare(strict_types=1);

class Request
{
    private $get;
    private $post;
    private $data = [];
    private $errors = [];

    public function __construct(array $get, array $post)
    {
        $this->get = $get;
        $this->post = $post;
    }

    public function getInt(string $key, int $default = null): ?int
    {
        if (isset($this->post[$key])) {
            $value = filter_var($this->post[$key], FILTER_VALIDATE_INT);
            return $value === false ? $default : $value;
        }
        if (isset($this->get[$key])) {
            $value = filter_var($this->get[$key], FILTER_VALIDATE_INT);
            return $value === false ? $default : $value;
        }
        return $default;
    }

    public function validate(): array
    {
        $this->errors = [];
        $this->data = [];

        $n = $this->getInt('n');
        if ($n === null) {
            $this->errors['n'] = 'El campo n es requerido';
        } elseif ($n < 1 || $n > 1000) {
            $this->errors['n'] = 'El valor de n debe estar entre 1 y 1000';
        } else {
            $this->data['n'] = $n;
        }

        $min = $this->getInt('min');
        $max = $this->getInt('max');

        if ($min !== null && $max !== null) {
            if ($min >= $max) {
                $this->errors['range'] = 'El valor mínimo debe ser menor que el máximo';
            } else {
                $this->data['min'] = $min;
                $this->data['max'] = $max;
            }
        } else {
            $this->data['min'] = 1;
            $this->data['max'] = 10000;
        }

        if ($min !== null && $max === null) {
            $this->data['min'] = $min;
            $this->data['max'] = 10000;
        }

        if ($max !== null && $min === null) {
            $this->data['min'] = 1;
            $this->data['max'] = $max;
        }

        return ['errors' => $this->errors, 'data' => $this->data];
    }

    public function all(): array
    {
        return $this->data;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
