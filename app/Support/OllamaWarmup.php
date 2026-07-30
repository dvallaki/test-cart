<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;

class OllamaWarmup
{
    /**
     * Queue a job that loads the given Ollama model into memory ahead of time.
     *
     * This must run as a queued job rather than an inline HTTP call: Ollama aborts a model load
     * the moment the requesting connection closes, so a fire-and-forget call with a short timeout
     * only ever cancels itself. A queued job runs in its own worker process, entirely decoupled
     * from the browser's connection, and is free to wait out the full load.
     */
    public static function dispatch(?string $model = null): void
    {
        $model ??= config('ai.providers.ollama.models.text.default');

        dispatch(function () use ($model) {
            Http::timeout(120)->post(
                rtrim(config('ai.providers.ollama.url'), '/').'/api/generate',
                [
                    'model' => $model,
                    'prompt' => '',
                    'keep_alive' => '15m',
                ]
            );
        });
    }
}
