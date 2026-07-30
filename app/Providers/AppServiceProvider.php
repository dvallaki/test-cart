<?php

namespace App\Providers;

use App\Ai\Agents\SupportAgent;
use App\Support\Catalog;
use App\Support\GuestParticipant;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.header', function ($view) {
            $view->with('categories', Catalog::categories());
        });

        View::composer('partials.support-chat-widget', function ($view) {
            $conversationId = session('support_chat_conversation_id');

            $messages = $conversationId
                ? (new SupportAgent)
                    ->forParticipant(new GuestParticipant(session()->getId()))
                    ->continue($conversationId)
                    ->messages()
                : [];

            $view->with('messages', $messages);
        });
    }
}
