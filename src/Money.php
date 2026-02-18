<?php

declare(strict_types=1);

namespace Haeckel\Money;

use Haeckel\BasicDecArithm\{CalculatorInterface, DecimalNumInterface};
use Haeckel\TypeWrapper\PositiveInt;

class Money implements MoneyInterface
{
    public function __construct(
        private DecimalNumInterface $amount,
        private CurrencyInterface $currency,
        private string $locale,
        private CalculatorInterface $calculator,
    ) {
    }

    public function __toString(): string
    {
        return $this->format();
    }

    public function getAmount(): DecimalNumInterface
    {
        return $this->amount;
    }

    public function toAmountInMinorUnit(): int
    {
        return (int) \round($this->amount->toFloat() * (10 ** $this->currency->getMinorUnit()));
    }

    public function getCurrency(): CurrencyInterface
    {
        return $this->currency;
    }

    public function format(): string
    {
        return \MessageFormatter::formatMessage(
            $this->locale,
            "{0, number :: currency/{$this->currency->getAlphaCode()}",
            [$this->amount->val()],
        );
    }

    public function add(Money ...$addend): self
    {
        $amounts = [];
        foreach ($addend as $money) {
            $amounts[] = $money->getAmount();
        }
        $calculatedAmount = $this->calculator->sum($this->amount, ...$amounts);

        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    public function sub(Money ...$addend): self
    {
        $amounts = [];
        foreach ($addend as $money) {
            $amounts[] = $money->getAmount();
        }
        $calculatedAmount = $this->calculator->diff($this->amount, ...$amounts);

        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    public function mul(DecimalNumInterface $multiplicand): self
    {
        $calculatedAmount = $this->calculator->mul($this->amount, $multiplicand);
        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    public function div(DecimalNumInterface $divisor): self
    {
        $calculatedAmount = $this->calculator->div($this->amount, $divisor);
        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    public function mod(DecimalNumInterface $divisor): self
    {
        $calculatedAmount = $this->calculator->mod($this->amount, $divisor);
        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    public function pow(DecimalNumInterface $exponent): self
    {
        $calculatedAmount = $this->calculator->pow($this->amount, $exponent);
        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    public function root(PositiveInt $degree): self
    {
        $calculatedAmount = $this->calculator->root($this->amount, $degree);
        return new self($calculatedAmount, $this->currency, $this->locale, $this->calculator);
    }

    /**
     * round to a specific minor unit amount,
     * e.g. CHF is rounded to 0.05 steps in Switzerland (in the last step).
     */
    public function roundToMinorUnitAmount(int $minorUnitAmount): self
    {
        $factor = (int) \round((10 ** $this->currency->getMinorUnit()) / $minorUnitAmount);
        return new Money(
            new DecimalNumInterface(
                \round(
                    \round($this->amount->toFloat() * $factor) / $factor,
                    $this->currency->getMinorUnit(),
                ),
            ),
            $this->currency,
            $this->locale,
            $this->calculator,
        );
    }
}
