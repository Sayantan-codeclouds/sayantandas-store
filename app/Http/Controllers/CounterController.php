<?php

namespace App\Http\Controllers;

use App\Models\Counter;

class CounterController extends Controller
{
    private string $page = 'counter';

    // 🔥 Increment counter
    public function hit()
    {
        $counter = Counter::firstOrCreate(
            ['page' => $this->page],
            ['count' => 0]
        );

        $counter->increment('count');

        return response()->json([
            'status' => 'ok'
        ]);
    }

    // 👀 Show counter only
    public function show()
    {
        $count = Counter::where('page', $this->page)->value('count') ?? 0;

        return view('counter.index', compact('count'));
    }
}
