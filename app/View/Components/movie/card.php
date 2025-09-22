<?php

namespace App\View\Components\movie;

use Closure;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;

class card extends Component
{

    public $index;
    public $title;
    public $image;
    public $releasedate;

    /**
     * Create a new component instance.
     */
    public function __construct($index, $title, $image, $releasedate)
    {
        $this->index = $index;
        $this->title = $title;
        $this->image = $image;
        $this->releasedate = $releasedate;

        if ($this->isValid()) {
            $this->title = Str::upper($title);
            $this->releasedate = Carbon::parse($releasedate)->format('d M Y');
        }
    }

    private function isValid(): bool
    {
        return $this->title && $this->releasedate;
    }

    public function getImage(): string
    {
        if ($this->image) {
            return $this->image;
        }
        // return "https://via.placeholder.com/300x450";
        return 'https://dummyimage.com/300x450/ced4da/6c757d.jpg&text=No+Image';
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        if (!$this->isValid()) {
            return '';
        }
        return view('components.movie.card');
    }
}
