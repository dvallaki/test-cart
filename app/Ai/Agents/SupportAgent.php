<?php

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasProviderOptions;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('ollama')]
class SupportAgent implements Agent, Conversational, HasProviderOptions
{
    use Promptable, RemembersConversations;

    /**
     * Create a new agent instance.
     *
     * The knowledge base is retrieved up front (semantic search over FAQs, policies, and product
     * data) and injected into the instructions rather than exposed as a tool. The small local
     * model this app runs against does not reliably support tool-calling, but it can follow
     * context that's already in the system prompt.
     */
    public function __construct(protected string $context = '')
    {
        //
    }

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        $instructions = <<<'TEXT'
        You are a friendly customer support assistant for an ecommerce store.

        Answer using only the "Knowledge base context" below plus the conversation so far. If the
        answer isn't in the context, say you don't know instead of guessing — don't invent policies,
        prices, or products. For order tracking, direct the customer to the "Track Order" page and
        ask for their order number and email. Keep answers short and concrete.
        TEXT;

        if ($this->context !== '') {
            $instructions .= "\n\nKnowledge base context:\n{$this->context}";
        }

        return $instructions;
    }

    /**
     * Get the timeout (in seconds) for the agent prompt.
     *
     * This app runs against a small local Ollama model on constrained hardware, so generation
     * (plus a cold model load) can run well past the default 60 second timeout.
     */
    public function timeout(): int
    {
        return 180;
    }

    /**
     * Get the provider-specific options to be passed to the provider.
     *
     * Ollama unloads the model from memory almost immediately by default on this constrained
     * machine, so every chat turn pays the ~30-100s cold load cost again. Keeping it warm for a
     * while after each response makes follow-up turns respond quickly.
     */
    public function providerOptions(Lab|string $provider): array
    {
        return ['keep_alive' => '15m'];
    }
}
