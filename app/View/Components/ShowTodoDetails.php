<?php

namespace App\View\Components;

use App\Models\Todo;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\View\Component;

class ShowTodoDetails extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public Todo $todo) {}

    private function format(Carbon | null $date): string|null
    {
        return $date ? $date->format("d/m/Y, H:i") : $date;
    }
    public function details()
    {
        return [
            "title" => $this->todo->title,
            "content" => $this->todo->content,
            "expiredAt" =>  $this->format($this->todo->expired_at),
            "deletedAt" =>  $this->format($this->todo->deleted_at),
            "createdAt" => $this->format($this->todo->created_at),
            "updatedAt" => $this->format($this->todo->updated_at),
            "done" => $this->todo->done ? "yes" : "no",
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.show-todo-details');
    }
}
