<?php

namespace App\View\Components\Story;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Tray extends Component
{
    public Collection $people;

    public function __construct()
    {
        $this->people = $this->peopleWithLiveStories(auth()->user());
    }

    public function render(): View
    {
        return view('components.story.tray');
    }

    private function peopleWithLiveStories(User $viewer): Collection
    {
        return User::query()
            ->whereIn('id', $viewer->following()->select('users.id'))
            ->orWhere('id', $viewer->id)
            ->with(['stories' => fn ($stories) => $stories->live()->oldest()->oldest('id')])
            ->get()
            ->filter(fn (User $person) => $person->stories->isNotEmpty())
            ->sortByDesc(fn (User $person) => [$person->is($viewer), $person->stories->last()->created_at])
            ->values();
    }
}
