<?php

namespace app\twig\filters;

use app\lib\TwigFilter;
use Twig\Markup;

class TextStyling extends TwigFilter
{

    public function __construct(
        public $content
    ) {
    }

    public static function name(): string
    {
        return  "styletext";
    }

    public function execute()
    {
        if ($this->content === null) {
            return new Markup('', 'UTF-8');
        }
    
        $html = $this->content;
        $replacements = [
            '/\/nextline\//' => '<br>',

            '/\/bold\//' => '<b>',
            '/\/endbold\//' => '</b>',

            '/\/italic\//' => '<i>',
            '/\/enditalic\//' => '</i>',
            
            '/\/redpart\//' => '<span style=" color: #da291c; font-weight: bold;">',
            '/\/endredpart\//' => '</span>'
        ];
    
        foreach ($replacements as $pattern => $replacement) {
            $html = preg_replace($pattern, $replacement, $html);
        }
    
        return new Markup($html, 'UTF-8');
    }
}