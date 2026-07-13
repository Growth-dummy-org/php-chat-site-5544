<?php

namespace App;

/** Extra service layer (build variant 4). */
class ChatService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
