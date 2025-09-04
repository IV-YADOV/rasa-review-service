<?php
namespace App\Services;

use App\Repositories\{ClientRepository, ReviewRepository};
use App\Validation\Validator;

final class ReviewService
{
    public function __construct(
        private ClientRepository $clients,
        private ReviewRepository $reviews,
        private Validator $validator
    ) {}

    public function ensureClientExists(int $clientId): bool
    {
        return $this->clients->findById($clientId) !== null;
    }

    public function submit(int $clientId, int $rating, ?string $comment, string $ip, ?string $userAgent): void
    {
        $this->reviews->insert($clientId, $rating, $comment, $ip, $userAgent);
    }
}
