<?php

namespace App\Services;

use App\Interfaces\UserRepositoryInterface;
use App\Models\User;
use Psr\SimpleCache\CacheInterface;

class TariffService
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository, CacheInterface $cache)
    {
        $this->userRepository = $userRepository;
        $this->cache = $cache;
    }

    public function getTariffStatus(User $user)
    {
        $cacheKey = "{user_{$user->id}_tariff_status}";
        $cachedStatus = cache()->get($cacheKey);

        if ($cachedStatus !== null) {
            return $cachedStatus;
        }

        $tariffStatus = $this->userRepository->getTariffStatus($user);

        $this->cache->put($cacheKey, $tariffStatus, now()->addMinutes(10));

        return $tariffStatus;
    }

}
