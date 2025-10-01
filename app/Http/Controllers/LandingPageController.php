<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class LandingPageController extends Controller
{
    //
    public function index()
    {
        $events = Event::all(); // ambil semua data dari tabel events
        return view('landing_page.index', compact('events'));
    }
}