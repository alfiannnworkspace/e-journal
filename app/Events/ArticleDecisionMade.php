<?php

namespace App\Events;

use App\Models\Article;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Wajib ada
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ArticleDecisionMade implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $articleTitle;
    public $status;
    public $authorId;

    public function __construct(Article $article)
    {
        $this->articleTitle = $article->title;
        // Status baru (misal: 'accepted' atau 'rejected')
        $this->status = $article->status; 
        $this->authorId = $article->author_id;
    }

    public function broadcastOn(): array
    {
        // Saluran spesifik hanya untuk Author pembuat naskah tersebut
        return [
            new Channel('author-channel.' . $this->authorId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ArticleDecisionMade';
    }
}