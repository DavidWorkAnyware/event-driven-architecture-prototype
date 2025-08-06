<?php

namespace App\EventHandlers;

interface EventHandlerInterface
{
    public static function listensFor(): string;
    public function process(array $data): void;
}
