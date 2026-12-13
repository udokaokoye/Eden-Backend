<?php

declare(strict_types=1);

namespace App\Model;

class UserModel extends BaseModel
{
    protected string $table = 'users';

    public function findBySupabaseId(string $supabaseId): ?array
    {
        return $this->findBy('supabase_id', $supabaseId);
    }
}
