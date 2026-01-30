<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class NavBar extends Component
{
    public User|null $user = null;
    public const COMPANIES = ["internal", "google"];
    /**
     * Create a new component instance.
     */
    public function __construct(public $title = "Todos list")
    {
        $this->user = Auth::user();
    }

    public function canEditProfile()
    {
        return $this->user->company === self::COMPANIES[0] && request()->route()->getName() !== "user.profile";
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.nav-bar');
    }
}
