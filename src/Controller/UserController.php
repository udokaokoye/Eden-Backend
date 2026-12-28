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

        public function store(Request $request): void
    {
        $supabaseId = $request->getUser()['sub'];
        $data = $request->getBody() ?? [];

        $errors = [];
        if (empty($data['firstName'])) $errors['firstName'] = 'Display name is required';
        if (empty($data['email']))     $errors['email']     = 'Email is required';
        if (empty($data['dateOfBirth']))     $errors['dateOfBirth']     = 'date Of Birth is required';
        if ($errors) throw new ValidationException($errors);

        $existing = $this->repo->findBySupabaseId($supabaseId);
        if ($existing) {
            throw new ValidationException(['supabase_id' => 'Profile already exists']);
        }

        $id = $this->repo->create([
            'supabase_id' => $supabaseId,
            'first_name'  => $data['firstName'],
            'email'       => $data['email'],
            'date_of_birth'       => $data['dateOfBirth'],
            'avatar_url'  => $data['avatar_url'] ?? null,
        ]);

        $user = $this->repo->find($id);
        Response::success($user, 'Profile created', 201);
    }

        /** GET /users/me — get own profile */
    public function me(Request $request): void
    {
        $supabaseId = $request->getUser()['sub'];
        $user = $this->repo->findBySupabaseId($supabaseId);
        if (!$user) throw new NotFoundException('User profile not found');
        Response::success($user);
    }

        public function testToken(Request $request): void
    {
        $supabaseId = $request->getUser()['sub'];

        Response::success([
            'supabaseId' => $supabaseId,
        ]);
    }

}
