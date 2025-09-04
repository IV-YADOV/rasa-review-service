<?php
namespace App\Validation;

final class Validator
{
    public function validateClientId(mixed $id): int
    {
        if ($id === null || $id === '') {
            throw new \InvalidArgumentException('client_id is required');
        }
        if (!ctype_digit((string)$id)) {
            throw new \InvalidArgumentException('client_id must be an integer');
        }
        return (int)$id;
    }

    public function validateRating(mixed $rating): int
    {
        if (!isset($rating)) {
            throw new \InvalidArgumentException('rating is required');
        }
        if (!ctype_digit((string)$rating)) {
            throw new \InvalidArgumentException('rating must be an integer');
        }
        $r = (int)$rating;
        if ($r < 1 || $r > 5) {
            throw new \InvalidArgumentException('rating must be between 1 and 5');
        }
        return $r;
    }

    public function sanitizeComment(mixed $comment): ?string
    {
        if ($comment === null || $comment === '') {
            return null;
        }
        $c = trim((string)$comment);
        return mb_substr($c, 0, 2000);
    }
}
