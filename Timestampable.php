<?php
// Name: Anefo Nash 
// Student ID: 22480962
// Question 4: Abstraction
declare(strict_types=1);

// A trait is code that PHP copies into any class that uses it
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}