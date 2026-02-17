<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class InfoCard extends Component
{
    public function __construct(
        public string $title,
        public ?string $value = null,
    ) {
    }

    public function render(): View|Closure|string
    {
        return view('components.info-card');
    }
}
