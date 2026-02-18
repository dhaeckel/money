<?php

declare(strict_types=1);

namespace Haeckel\Money;

interface CurrencyInterface
{
    public function getAlphaCode(): string;

    public function getNumCode(): string;

    public function getMinorUnit(): ?int;
}
