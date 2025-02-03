<?php

namespace app\twig\filters;

use app\lib\TwigFilter;
use Twig\Markup;

class StringYouss extends TwigFilter
{

    public function __construct(
        public $content
    ) {
    }

    public static function name(): string
    {
        return  "stringYouss";
    }

    public function execute()
    {
        if ($this->content === null) {
            return new Markup('', 'UTF-8');
        }
    
        $html = '"' . $this->content . '"';
    
        return new Markup($html, 'UTF-8');
    }
}