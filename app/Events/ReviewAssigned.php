<?php

namespace App\Events;

use App\Models\Review;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReviewAssigned implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $review;
    public $articleTitle;

    public function __construct(Review $review)
    {
        $this->review = $review;
        // Kita ambil sekalian judul artikelnya untuk ditampilkan di Toast
        $this->articleTitle = $review->article->title; 
    }

    public function broadcastOn(): array
    {
        // Kita buat saluran khusus menggunakan ID Reviewer agar tidak bocor ke reviewer lain
        return [
            new Channel('reviewer-channel.' . $this->review->reviewer_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ReviewAssigned';
    }
}