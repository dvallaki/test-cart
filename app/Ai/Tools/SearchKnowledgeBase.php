<?php

namespace App\Ai\Tools;

use App\Models\KnowledgeDocument;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchKnowledgeBase implements Tool
{
    /**
     * Get the description of the tool's purpose.
     */
    public function description(): Stringable|string
    {
        return 'Search the store knowledge base (FAQs, shipping/returns policies, and product info) using semantic search to answer customer questions.';
    }

    /**
     * Execute the tool.
     */
    public function handle(Request $request): Stringable|string
    {
        $query = (string) $request['query'];

        $embedding = Embeddings::for([$query])->generate('ollama')->first();

        $documents = KnowledgeDocument::query()
            ->similarTo($embedding)
            ->limit(3)
            ->get(['title', 'content']);

        if ($documents->isEmpty()) {
            return 'No relevant information was found in the knowledge base.';
        }

        return $documents
            ->map(fn (KnowledgeDocument $document) => "## {$document->title}\n{$document->content}")
            ->implode("\n\n");
    }

    /**
     * Get the tool's schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->required()->description('The customer question or topic to search the knowledge base for.'),
        ];
    }
}
