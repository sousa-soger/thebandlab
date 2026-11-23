<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Lab;
use Livewire\Attributes\Url;
use Livewire\Component;

class EventExplorer extends Component
{
    #[Url]
    public string $lab = 'all';

    #[Url]
    public string $period = 'upcoming';

    public function render()
    {
        $query = Event::query()->published()->with('lab');

        if ($this->lab !== 'all') {
            $query->whereHas('lab', fn ($builder) => $builder->where('slug', $this->lab));
        }

        if ($this->period === 'past') {
            $query->where('starts_at', '<', now())->orderByDesc('starts_at');
        } else {
            $query->where('starts_at', '>=', now())->orderBy('starts_at');
        }

        return view('livewire.event-explorer', [
            'events' => $query->get(),
            'labs' => Lab::query()->where('is_active', true)->orderBy('display_order')->get(),
        ]);
    }
}
