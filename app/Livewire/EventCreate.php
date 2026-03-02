<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Event;

use App\Models\Ticket;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Str;

class EventCreate extends Component
{
    public $title, $slug, $description, $starts_at, $ends_at;

    public function mount()
    {
        // dd('Hello from EventCreate Livewire component!');
    }

    public function render()
    {
        return view('livewire.pages.event.create')->layout('layouts.public');
    }

    public function createEvent()
    {
        try {
            $event = [
                'title'       => $this->title,
                'slug'        => $this->slug,
                'description' => $this->description,
                'starts_at'   => $this->starts_at,
                'ends_at'     => $this->ends_at,
            ];

            Event::create($event);

            session()->flash('success', 'Event created successfully!');
        } catch (\Throwable $e) {

            report($e);

            session()->flash('error', 'Failed to create event : ' . $e->getMessage());
        }
    }
}
