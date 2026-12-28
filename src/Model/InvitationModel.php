<?php

declare(strict_types=1);

namespace App\Model;

class InvitationModel extends BaseModel
{
    protected string $table = 'couple_invitations';

    public function findbyId(string $id): ?array
    {
        return $this->findBy('inviter_user_id', $id);
    }

        public function findbyToken(string $token): ?array
    {
        return $this->findBy('invite_token_hash', $token);
    }
}
