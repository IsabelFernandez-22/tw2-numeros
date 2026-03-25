<?php
declare(strict_types=1);

class RandomGenerator
{
    private $n;
    private $min;
    private $max;
    private $numbers = [];
    private $generated = false;

    public function __construct(int $n, int $min = 1, int $max = 10000)
    {
        $this->n = $n;
        $this->min = $min;
        $this->max = $max;
    }

    public function generate(): array
    {
        if ($this->generated) {
            return $this->numbers;
        }

        $this->numbers = [];
        for ($i = 0; $i < $this->n; $i++) {
            $this->numbers[] = random_int($this->min, $this->max);
        }
        $this->generated = true;

        return $this->numbers;
    }

    public function getSum(): int
    {
        if (!$this->generated) {
            $this->generate();
        }

        $sum = 0;
        foreach ($this->numbers as $num) {
            $sum += $num;
        }

        return $sum;
    }

    public function getAverage(): float
    {
        if (!$this->generated) {
            $this->generate();
        }

        if ($this->n === 0) {
            return 0.0;
        }

        return $this->getSum() / $this->n;
    }

    public function getMin(): int
    {
        if (!$this->generated) {
            $this->generate();
        }

        $min = $this->numbers[0];
        foreach ($this->numbers as $num) {
            if ($num < $min) {
                $min = $num;
            }
        }

        return $min;
    }

    public function getMax(): int
    {
        if (!$this->generated) {
            $this->generate();
        }

        $max = $this->numbers[0];
        foreach ($this->numbers as $num) {
            if ($num > $max) {
                $max = $num;
            }
        }

        return $max;
    }
}
