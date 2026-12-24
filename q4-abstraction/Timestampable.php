<?php
declare(strict_types=1);

/*
 * Name: Stacy Loglo Elikem
 * Student ID: 22456999
 * Question 4: Abstraction (Report Exporters)
 */
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
