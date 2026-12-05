<?php

namespace App\Services;

use App\Jobs\SendWelcomeEmail;
use App\Repositories\UserRepository;

class RegistrationService
{
    public function __construct(
        private UserRepository $repo
    ) {}

    public function register(array $data)
    {
        $user = $this->repo->create($data);

        SendWelcomeEmail::dispatch($user->email)
            ->onQueue('emails')
            ->delay(now()->addSeconds(3));

        return $user;
    }
}
