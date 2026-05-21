<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Schema::hasTable('categories') ? Category::all() : collect();
        $partners = Schema::hasTable('partners') ? Partner::orderBy('name')->limit(6)->get() : collect();

        if (! Schema::hasTable('events')) {
            $events = collect();

            return view('welcome', compact('categories', 'events', 'partners'));
        }

        $eventsQuery = Event::with('category')->latest();

        if ($request->filled('category')) {
            $slug = $request->query('category');
            $eventsQuery->whereHas('category', function ($query) use ($slug) {
                $query->where('slug', $slug);
            });
        }

        $events = $eventsQuery->get();

        return view('welcome', compact('categories', 'events', 'partners'));
    }

    public function show()
    {
        return view('event-detail');
    }

    public function checkout()
    {
        return view('checkout');
    }
}
