<?php

namespace App;

use Eloquent;

class MatchChallenge extends Eloquent
{
    protected $table = 'matchchallenges';

    public function referCodes()
    {
        return $this->hasMany(JoinInfo::class, 'matchkey', 'matchkey');
    }

    public function referCode()
    {
        return $this->referCodes()
            ->where('userid','64039');
    }
}
