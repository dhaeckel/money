<?php

declare(strict_types=1);

namespace Haeckel\Money;

use Haeckel\BasicDecArithm\DecimalNumInterface;

interface MoneyInterface extends \Stringable
{
    public function getAmount(): DecimalNumInterface;

    public function toAmountInMinorUnit(): int;

    public function getCurrency(): CurrencyInterface;

    public function format(): string;

    public function add(Money ...$addend): self;

    public function sub(Money ...$addend): self;

    public function mul(DecimalNumInterface $multiplicand): self;

    public function div(DecimalNumInterface $divisor): self;

    public function mod(DecimalNumInterface $divisor): self;

    /**
     * this is used if the final price of a currency needs to be rounded differently,
     * e.g. CHF is rounded to 0.05 steps in Switzerland. This has to be used on the final price,
     * otherwise it will lead to wrong amounts.
     */
    public function roundToMinorUnitAmount(int $minorUnitAmount): self;
}
