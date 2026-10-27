<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PublicLayout extends Component
{
    public function __construct(
        public ?string $title = null,
        public ?string $description = null,
        public ?string $ogImage = null,
        public ?string $ogType = 'website',
        public ?string $ogTitle = null,
        public ?string $ogDescription = null,
        public ?string $canonicalUrl = null,
        public ?string $twitterCard = 'summary_large_image'
    ) {}

    public function render(): View
    {
        return view('public.layouts.app');
    }
}
