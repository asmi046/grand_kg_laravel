<?php

namespace App\View\Components;

use App\Models\LegalCase;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Cases extends Component
{
    public $cases;

    public function __construct(int $limit = 3)
    {
        $this->cases = LegalCase::published()->ordered()->limit($limit)->get();
    }

    public function render(): View|Closure|string
    {
        return view('components.cases');
    }
}
