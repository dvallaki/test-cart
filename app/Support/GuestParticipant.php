<?php

namespace App\Support;

class GuestParticipant
{
    public readonly int $id;

    /**
     * The participant_id column is an unsigned bigint, so the session ID is hashed down to a
     * stable integer rather than stored verbatim.
     */
    public function __construct(string $sessionId)
    {
        $this->id = crc32($sessionId);
    }
}
