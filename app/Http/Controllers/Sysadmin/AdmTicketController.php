<?php

namespace App\Http\Controllers\Sysadmin;

use Illuminate\Http\Request;
use App\Models\Audience\Ticket;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AdmTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tickets    = Ticket::get();
        return view('sysadmin.ticket.index', [
            'tickets'   => $tickets,
        ]);
    }

    public function verifikasiPembayaran()
    {
        $tickets = Ticket::whereNull('payment_status')->get();
        return view('sysadmin.ticket.verifikasi_pembayaran', [
            'tickets'    => $tickets,
        ]);
    }

    public function accVerifikasiPembayaran(Ticket $ticket)
    {
        $ticket = Ticket::findOrFail($ticket->id);
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $character1 = 'abcdefghijklmnopqrstuvwxyz';
        $pin = mt_rand(2999, 9999)
            . mt_rand(100, 999)
            . $characters[rand(0, strlen($characters) - 1)]
            . $characters[rand(0, strlen($characters) - 1)]
            . $character1[rand(0, strlen($character1) - 1)];

        $ticket_number = str_shuffle($pin);

        try {
            $ticket->update([
                'ticket_number'     => $ticket_number,
                'payment_status'    => 1,
                'user_id'           => Auth::user()->id,
            ]);

            Alert::toast('Pembayaran Berhasil di Verifikasi.', 'success')->width('25rem')->padding('5px');
        } catch (ModelNotFoundException $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return back();
    }




    public function validasi(Request $request, Ticket $ticket)
    {
        $ticket = Ticket::findOrFail($ticket->id);

        try {
            $ticket->update([
                'payment_status'    => true,
            ]);

            Alert::toast('Tiket Berhasil Divalidasi.', 'success')->width('25rem')->padding('5px');
        } catch (ModelNotFoundException $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('home');
    }

    public function checkin()
    {
        $ticket = Ticket::where('ticket_number', 'LIKE', "%{$search}%")->get();
        dd($ticket);
        return view('user.checkin', [
            'ticket'    => $ticket,
        ]);
    }
    public function checkinValid(Request $request, Ticket $ticket)
    {
        $ticket = Ticket::findOrFail($ticket->id);

        try {
            $ticket->update([
                'payment_status'    => true,
            ]);

            Alert::toast('Tiket Berhasil Divalidasi.', 'success')->width('25rem')->padding('5px');
        } catch (ModelNotFoundException $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('home');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
