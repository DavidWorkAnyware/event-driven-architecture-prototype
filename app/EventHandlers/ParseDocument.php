<?php

namespace App\EventHandlers;

use Illuminate\Support\Facades\Log;

class ParseDocument implements EventHandlerInterface
{

    public static function listensFor(): string
    {
        return "document.upload";
    }

    public function process(array $data): void
    {
        Log::debug("Processing ParseDocument");
    }
}
