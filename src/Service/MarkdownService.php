<?php

namespace App\Service;

use League\CommonMark\CommonMarkConverter;

class MarkdownService
{
    private CommonMarkConverter $converter;

    public function __construct()
    {
        $this->converter = new CommonMarkConverter([
            'html_input' => 'strip',          // empêche HTML brut
            'allow_unsafe_links' => false,    // sécurité liens
        ]);
    }

    public function toHtml(string $markdown): string
    {
        return $this->converter->convert($markdown)->getContent();
    }
}
