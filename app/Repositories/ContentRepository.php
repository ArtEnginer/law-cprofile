<?php

declare(strict_types=1);

namespace App\Repositories;

/**
 * Repository layer — siap diganti implementasi database di masa depan.
 * Saat ini membaca dari file data statis di folder /data.
 */
class ContentRepository
{
    public function getServices(string $lang): array
    {
        $data = load_data('services');
        return $data[$lang] ?? $data['id'] ?? [];
    }

    public function getTeam(string $lang): array
    {
        $data = load_data('team');
        return $data[$lang] ?? $data['id'] ?? [];
    }

    public function getCompetencies(string $lang): array
    {
        $data = load_data('competencies');
        return $data[$lang] ?? $data['id'] ?? [];
    }

    public function getClients(): array
    {
        return load_data('clients');
    }

    public function getMarquee(string $lang): array
    {
        $data = load_data('marquee');
        return $data[$lang] ?? $data['id'] ?? [];
    }

    public function getTopics(string $lang): array
    {
        $data = load_data('topics');
        return $data[$lang] ?? $data['id'] ?? [];
    }
}
