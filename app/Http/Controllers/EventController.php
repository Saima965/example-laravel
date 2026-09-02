<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function create()
    {
        return view( 'events.create' );
    }

    public function store( Request $request )
    {
        $validated = $request->validate( [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'event_date'  => ['required', 'date'],
            'event_time'  => ['required'],
            'capacity'    => ['nullable', 'integer', 'min:1'],
        ] );

        $validated['user_id'] = Auth::id();
        $validated['status']  = 'pending';

        Event::create( $validated );

        return redirect()
            ->route( 'events.create' )
            ->with( 'success', 'Event created successfully!' );
    }
}
