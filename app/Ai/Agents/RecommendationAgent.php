<?php

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasProviderOptions;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('ollama')]
class RecommendationAgent implements Agent, HasProviderOptions
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     *
     * This deliberately asks for plain, line-based text rather than using structured JSON-schema
     * output: grammar-constrained decoding is dramatically slower on this small local model (a
     * direct request to Ollama with a JSON schema took minutes and never returned, versus a few
     * seconds for equivalent unconstrained text), so the response is parsed by hand instead.
     */
    public function instructions(): Stringable|string
    {
        return <<<'TEXT'
        You are a product recommendation engine for an ecommerce store.

        You will be given the products a customer has recently viewed, and a list of candidate
        products available in the catalog. Recommend up to 4 candidate products that best
        complement or pair with what the customer viewed (e.g. accessories, refills, matching
        items, or logical upgrades).

        You must only recommend products from the candidate list, referencing them by their exact
        slug. Never invent a product or slug that isn't in the candidate list.

        Respond with exactly one recommendation per line, and nothing else — no headings, no
        numbering, no extra commentary. Each line must use this exact format:

        slug :: short concrete reason tied to the viewed products
        TEXT;
    }

    /**
     * Get the provider-specific options to be passed to the provider.
     *
     * Keeps the model resident in Ollama for a while after each response, so repeated
     * recommendation requests in the same session don't keep paying the cold-load cost.
     */
    public function providerOptions(Lab|string $provider): array
    {
        return ['keep_alive' => '15m'];
    }
}
