<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audience\Ticket;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $tickets        = Ticket::latest()->filter(request(['search']))->get();
        $count_status   = Ticket::where('payment_status', true)->count();
        $data            = Ticket::get()->first();

        return view('user.index', [
            'count_status'  => $count_status,
            'tickets'       => $tickets,
            'data'          => $data,
        ]);
    }

    public function handleAdmin()
    {
        return view('sysadmin.index');
    }
}
