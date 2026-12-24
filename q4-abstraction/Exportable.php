<?php
declare(strict_types=1);

/*
 * Name: Stacy Loglo Elikem
 * Student ID: 22456999
 * Question 4: Abstraction (Report Exporters)
 */
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
