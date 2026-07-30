<?php

namespace App\Http\Controllers;

use App\Ai\Agents\SupportAgent;
use App\Ai\Tools\SearchKnowledgeBase;
use App\Support\GuestParticipant;
use App\Support\OllamaWarmup;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Laravel\Ai\Streaming\Events\TextDelta;
use Laravel\Ai\Tools\Request as ToolRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SupportChatController extends Controller
{
    /**
     * Trigger Ollama to load the chat model into memory ahead of time.
     *
     * Called when the chat widget opens, so the ~30-100s cold model load on this constrained box
     * has already happened (or is in progress) by the time the customer actually sends a message,
     * instead of leaving the send request silent for that whole window.
     */
    public function warm(): Response
    {
        OllamaWarmup::dispatch();

        return response()->noContent();
    }

    /**
     * Stream the assistant's reply as Server-Sent Events.
     *
     * Streaming (rather than waiting for the full reply) starts bytes flowing to the browser
     * within seconds instead of after the full ~30-180s local-model turnaround, which matters on
     * this constrained box where a fully silent connection that long risks being dropped by an
     * intermediate proxy before the response ever arrives.
     */
    public function send(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $conversationId = $request->session()->get('support_chat_conversation_id');

        $agent = (new SupportAgent($this->retrieveContext($validated['message'])))
            ->forParticipant($this->guest($request));

        if ($conversationId) {
            $agent->continue($conversationId);
        }

        return response()->stream(function () use ($agent, $validated, $request) {
            $emit = function (array $payload) {
                echo 'data: '.json_encode($payload)."\n\n";

                if (ob_get_level() > 0) {
                    ob_flush();
                }

                flush();
            };

            // Flush immediately so the connection is established and actively sending before the
            // (potentially slow) model call begins.
            $emit(['connected' => true]);

            try {
                $stream = $agent->stream($validated['message'], timeout: 180);

                foreach ($stream as $event) {
                    if ($event instanceof TextDelta) {
                        $emit(['delta' => $event->delta]);
                    }
                }

                $request->session()->put('support_chat_conversation_id', $stream->conversationId);
            } catch (Throwable $e) {
                report($e);

                $emit(['error' => "Sorry, I'm having trouble responding right now. Please try again in a moment."]);
            }

            echo "data: [DONE]\n\n";

            if (ob_get_level() > 0) {
                ob_flush();
            }

            flush();
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * Get a stable per-session participant identity for anonymous conversation memory.
     */
    protected function guest(Request $request): GuestParticipant
    {
        return new GuestParticipant($request->session()->getId());
    }

    /**
     * Semantically search the knowledge base for context relevant to the customer's message.
     */
    protected function retrieveContext(string $message): string
    {
        return (string) (new SearchKnowledgeBase)->handle(new ToolRequest(['query' => $message]));
    }
}
