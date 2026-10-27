<?php

namespace App\Services;

use HTMLPurifier;
use HTMLPurifier_Config;

class HtmlSanitizer
{
    protected HTMLPurifier $purifier;

    public function __construct()
    {
        $config = HTMLPurifier_Config::createDefault();

        // Security & basic configuration
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('HTML.Doctype', 'HTML 4.01 Transitional');

        $config->set('HTML.DefinitionID', 'chitravidya-html5-v2');
        $config->set('HTML.DefinitionRev', 2);

        // Allowlist tags and attributes (including HTML5 figure and figcaption, width, height, text-align styles)
        $config->set('HTML.Allowed', 'p[style|class],div[style|class],b,strong,i,em,u,s,strike,h2[style|class],h3[style|class],h4[style|class],h5,h6,ul,ol,li,blockquote[style|class],hr,br,a[href|title|target|rel],figure[class|style],figcaption[class|style],img[src|alt|title|width|height|class|style],table[class],thead,tbody,tr,th[colspan|rowspan],td[colspan|rowspan],code,pre');
        $config->set('CSS.AllowedProperties', ['width' => true, 'height' => true, 'text-align' => true, 'margin' => true, 'margin-left' => true, 'margin-right' => true, 'float' => true]);

        // URL schemes & attributes
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('HTML.TargetBlank', true);
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('AutoFormat.RemoveEmpty', false);

        // Cache configuration
        $cachePath = storage_path('framework/cache/htmlpurifier');
        if (! is_dir($cachePath)) {
            @mkdir($cachePath, 0755, true);
        }
        $config->set('Cache.SerializerPath', $cachePath);

        // Custom HTML5 elements (figure & figcaption) - must be called after all $config->set()
        if ($def = $config->maybeGetRawHTMLDefinition()) {
            $def->addElement('figure', 'Block', 'Flow', 'Common');
            $def->addElement('figcaption', 'Inline', 'Flow', 'Common');
        }

        $this->purifier = new HTMLPurifier($config);
    }

    /**
     * Clean and sanitize untrusted HTML string.
     */
    public function clean(?string $dirtyHtml): string
    {
        if (empty($dirtyHtml)) {
            return '';
        }

        // Normalize local storage URLs to root-relative paths (/storage/...) so they work reliably across ports and domains
        $dirtyHtml = preg_replace('#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?/storage/#i', '/storage/', $dirtyHtml);

        return $this->purifier->purify($dirtyHtml);
    }
}
