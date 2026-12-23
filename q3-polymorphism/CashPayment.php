<?php
declare(strict_types=1);

/*
 * Name: Stacy Loglo Elikem
 * Student ID: 22456999
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    // no fee for cash
    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
