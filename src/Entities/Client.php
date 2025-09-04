<?php
namespace App\Entities;

final class Client
{
    public function __construct(public int $id, public ?string $name = null) {}
}
