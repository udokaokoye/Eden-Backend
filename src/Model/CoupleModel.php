<?php
declare(strict_types=1);
namespace App\Model;

class CoupleModel extends BaseModel
{
    protected string $table = 'couples';

    public function findbyId(string $id): ?array
    {
        return $this->findBy('user_id', $id);
    }


}
