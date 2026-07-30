<?php

namespace Database\Seeders;

use App\Models\KnowledgeDocument;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Laravel\Ai\Embeddings;

class KnowledgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $documents = [
            ...$this->faqs(),
            ...$this->policies(),
            ...$this->productData(),
        ];

        $embeddings = Embeddings::for(array_column($documents, 'content'))
            ->generate('ollama')
            ->embeddings;

        foreach ($documents as $index => $document) {
            KnowledgeDocument::updateOrCreate(
                ['type' => $document['type'], 'title' => $document['title']],
                ['content' => $document['content'], 'embedding' => $embeddings[$index]]
            );
        }
    }

    /**
     * @return array<int, array{type: string, title: string, content: string}>
     */
    protected function faqs(): array
    {
        return [
            [
                'type' => 'faq',
                'title' => 'What payment methods do you accept?',
                'content' => 'We accept all major credit and debit cards (Visa, Mastercard, American Express), as well as PayPal and Apple Pay at checkout.',
            ],
            [
                'type' => 'faq',
                'title' => 'How do I track my order?',
                'content' => 'Once your order ships, you will receive an email with a tracking number. You can also check the latest delivery status anytime from the "Track Order" page using your order number and email, or from your account page.',
            ],
            [
                'type' => 'faq',
                'title' => 'Do you ship internationally?',
                'content' => 'Currently we only ship within the United States. We are exploring international shipping and will announce it on the site when it becomes available.',
            ],
            [
                'type' => 'faq',
                'title' => 'How can I contact customer support?',
                'content' => 'You can reach us by email at support@example.com, by phone at +1 (555) 010-2938 (Mon-Fri, 9am-6pm PT), or by chatting with our support assistant on the Support Chat page.',
            ],
            [
                'type' => 'faq',
                'title' => 'Can I change or cancel my order?',
                'content' => 'Orders can be changed or canceled within 1 hour of placing them by contacting support. After that, the order may have already entered fulfillment and cannot be modified, but it can still be returned once delivered.',
            ],
            [
                'type' => 'faq',
                'title' => 'How do I sell products on this store?',
                'content' => 'Independent brands and makers can apply to sell on the platform from the "Sell With Us" page. Our team reviews applications and follows up with onboarding details.',
            ],
        ];
    }

    /**
     * @return array<int, array{type: string, title: string, content: string}>
     */
    protected function policies(): array
    {
        return [
            [
                'type' => 'policy',
                'title' => 'Shipping Policy',
                'content' => 'Free shipping on every order over $50. Orders ship within 1-2 business days. Standard delivery takes 3-5 business days; expedited options are available at checkout. A tracking number is emailed as soon as the order ships.',
            ],
            [
                'type' => 'policy',
                'title' => 'Returns Policy',
                'content' => 'Items in original condition can be returned within 30 days of delivery for a full refund to the original payment method. Start a return from the account page and a prepaid shipping label will be emailed.',
            ],
            [
                'type' => 'policy',
                'title' => 'Privacy Policy',
                'content' => 'We collect only the information needed to process orders and improve the shopping experience, and we never sell personal data to third parties.',
            ],
            [
                'type' => 'policy',
                'title' => 'Terms of Service',
                'content' => 'By placing an order or using this site, customers agree to standard terms of sale, including the pricing, availability, and return policies described throughout the site.',
            ],
            [
                'type' => 'policy',
                'title' => 'Sustainability Practices',
                'content' => 'The store favors durable materials, low-impact packaging, and manufacturing partners who share the same environmental standards. Progress updates are published periodically.',
            ],
        ];
    }

    /**
     * @return array<int, array{type: string, title: string, content: string}>
     */
    protected function productData(): array
    {
        return Product::query()
            ->get(['name', 'description', 'category', 'price', 'rating', 'reviews_count'])
            ->map(fn (Product $product) => [
                'type' => 'product',
                'title' => $product->name,
                'content' => sprintf(
                    '%s is a %s product priced at $%s, rated %s from %d reviews. %s',
                    $product->name,
                    $product->category,
                    $product->price,
                    $product->rating,
                    $product->reviews_count,
                    $product->description,
                ),
            ])
            ->all();
    }
}
