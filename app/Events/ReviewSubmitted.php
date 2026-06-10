<?php

namespace App\Events;

use App\Models\Review;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Paksa kirim instan
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReviewSubmitted implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $review;
    public $articleTitle;
    public $reviewerName;
    public $recommendation;

    public function __construct(Review $review)
    {
        $this->review = $review;
        $this->articleTitle = $review->article->title;
        $this->reviewerName = $review->reviewer->name;
        $this->recommendation = $review->recommendation;
    }

    public function broadcastOn(): array
    {
        // Kita kirim ke 'editor-channel' karena semua Editor sudah standby mendengarkan channel ini
        return [
            new Channel('editor-channel'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ReviewSubmitted';
    }
}