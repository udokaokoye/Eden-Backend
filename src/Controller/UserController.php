<?php

declare(strict_types=1);

namespace App\Controller;

use App\Request;
use App\Response;
use App\Model\UserModel;
use App\Exception\ValidationException;
use App\Exception\NotFoundException;

class UserController
{
    private UserModel $repo;

    public function __construct()
    {
        $this->repo = new UserModel();
    }

    public function checkProfile(Request $request): void
    {
        $email = $request->getQuery('email');
        if (!$email) throw new ValidationException(['email' => 'Email is required']);

        $user = $this->repo->findBy('email', $email);

        Response::success([
            'exists' => !empty($user),
        ]);
    }

        public function testToken(Request $request): void
    {
        $supabaseId = $request->getUser()['sub'];

        Response::success([
            'supabaseId' => $supabaseId,
        ]);
    }

}
