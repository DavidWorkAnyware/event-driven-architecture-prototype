<?php

namespace App\EventHandlers;

class EventDispatchHandler
{
    public static function handle(string $type, array $data): void
    {
        $handlers = self::resolveHandlersFor($type);

        foreach ($handlers as $handler) {
            try {
                $handler->process($data);
            } catch (\Throwable $e) {
                \Log::error("Handler failed: " . get_class($handler), ['error' => $e->getMessage()]);
            }
        }
    }

    // we love a static
    protected static function resolveHandlersFor(string $type): array
    {
        $allHandlers = self::getAllHandlers();

        return array_filter($allHandlers, function ($handler) use ($type) {
            return $handler::listensFor() === $type;
        });
    }

    protected static function getAllHandlers(): array
    {
        // Hard coded for now
        return [
            new ParseDocument(),
            new Reindex(),
        ];
    }

}
