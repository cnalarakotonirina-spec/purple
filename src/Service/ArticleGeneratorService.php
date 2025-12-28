<?php

namespace App\Service;

use App\Entity\User;

class ArticleGeneratorService
{
    public function buildPrompt(User $user, string $subject, string $context, int $minLength, int $maxLength): string {
        return <<<PROMPT

Sujet : {$subject}, dans le secteur : {$user->getSector()}.

PROMPT;
    
    }
}