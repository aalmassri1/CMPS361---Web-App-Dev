<?php declare(strict_types = 1);

class Greeter
{
    public function greet(string $name): string
    {
        return 'Hello, ' . $name;
    }
}

class LoudGreeter extends Greeter
{
    #[\Override]
    public function greet(string $name): string
    {
        return strtoupper(parent::greet($name)) . '!';
    }

    public function wave(): string
    {
        return 'o/';
    }
}

$greeter = new LoudGreeter();
echo $greeter->greet('world');
echo $greeter->greet('42');