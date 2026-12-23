<?php
declare(strict_types=1);

/*
 * Name: Stacy Loglo Elikem
 * Student ID: 22456999
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
