<?php

namespace App\Http\Controllers\Audience;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Audience\Ticket;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TicketController extends Controller
{
    public function create()
    {
        return view('audience.book_ticket');
    }

    public function store(Request $request)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $character1 = 'abcdefghijklmnopqrstuvwxyz';
        $pin = mt_rand(8, 99)
            . mt_rand(100, 999)
            . $characters[rand(0, strlen($characters) - 1)]
            . $characters[rand(0, strlen($characters) - 1)]
            . $character1[rand(0, strlen($character1) - 1)];

        $booked_code = str_shuffle($pin);

        $phone = explode('0', $request->phone_number, 2);

        $messages = [
            'phone_number.required'     => 'Nomor Handphone Harus Diisi',
            'phone_number.unique'       => 'Nomor Handphone Sudah Terdaftar',
            'audience_name.required'    => 'Nama Harus Diisi',
            'qty.required'              => 'Qty Harus Diisi',
            'qty.min'                   => 'Qty min 1',
        ];

        $request->validate([
            'phone_number'      => 'required|unique:tickets',
            'audience_name'     => 'required',
            'qty'               => 'required|min:1',
        ], $messages);

        try {
            Ticket::create([
                'phone_number'      => $phone[1],
                'audience_name'     => $request->audience_name,
                'qty'               => $request->qty,
                'performance_name'  => 'The Milo',
                'ticket_price'      => 125000,
                'show_date'         => '2022-07-03',
                'show_time'         => '18:00:00',
                'booked_code'       => $booked_code,
            ]);
            Alert::toast('Pemesanan Tiket Berhasil Disubmit. Silahkan Lakukan Pembayaran.', 'success')->width('25rem')->padding('5px');
        } catch (ModelNotFoundException $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('tiket.presale.codebook', $booked_code)->with('success', 'Pemesanan Berhasil!. Silahkan Melakukan Pembayaran dengan menyertakan kode booking.');
    }

    public function codeBook(Ticket $ticket)
    {
        //$total_bayar = $ticket->qty * 125000;
        return view('audience.book_ticket_success', [
            'booked_code'   => $ticket->booked_code,
            'total_bayar'   => $ticket->qty * 125000,
        ]);
    }

    public function showTicket(Request $request)
    {
        $a = substr($request->code_number, 0, 1);
        if ($a == 0) {
            $no_hp  = explode('0', $request->code_number, 2);
            $number = $no_hp[1];
        } else {
            $number = $request->code_number;
        }

        if (DB::table('tickets')
            ->whereNotNull('payment_status')
            ->where(function ($query) use ($number) {
                $query->where('phone_number', '=', $number)
                    ->orWhere('booked_code', '=', $number);
            })
            ->exists()
        ) {
            $show_ticket = Ticket::where('phone_number', $number)
                ->orWhere('booked_code', $request->code_number)
                ->first();
            $tgl_sekarang = Carbon::now()->format('Y-m-d');

            $qrcode = QrCode::size(285)->generate($show_ticket->ticket_number);
            return view('audience.show_ticket', [
                'show_ticket'   => $show_ticket,
                'qrcode'        => $qrcode,
                'tgl_sekarang'  => $tgl_sekarang,
            ]);
        } else {
            return back()->with('gagal', 'Verifikasi Failed!. Silahkan Melakukan Pembayaran atau Pastikan Nomor Sudah Sesuai.');
        }
    }

    public function checkinTicket(Ticket $ticket)
    {
        $ticket = Ticket::findOrFail($ticket->id);
        $show_ticket = Ticket::where('id', $ticket->id)
            ->first();

        try {
            $ticket->update([
                'checkin_status'    => 1,
                'tgl_checkin'       => Carbon::now(),

            ]);

            Alert::toast('Anda Behasil Checkin.', 'success')->width('25rem')->padding('5px');
        } catch (ModelNotFoundException $exception) {
            return back()->withError($exception->getMessage())->withInput();
        }
        return redirect()->route('tiket.presale.verifikasi', $show_ticket->booked_code); //kembalikan ke show ticket
    }
}
