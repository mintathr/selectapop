@extends('desk-layout.audience_main')

@section('title', 'verifikasi')





@section('content')

<div class="css-1u483wv"></div>



<div class="container mt-4 mb-5">

    <h1>QRCode Tiket</h1>

    <div class="alert alert-warning" role="alert">

        <h5>Tunjukkan QRCode ini di Venue</h5>



    </div>



    <div class="card mx-auto" style="width: 18rem;">

        <!-- <img src="{{ url('assets-audience/qra.png') }}" class="card-img-top" alt="..."> -->



        <!-- <div class="card-body">

            <p class="card-text">Some quick example text to build on the card title and make up the bulk of

                the

                card's content.</p>

        </div> -->

        <!-- <div class="card card-outline" style="width: 18rem;"> -->

        {!! $qrcode !!}

        <div class="card-body card-text font-monospace">

            <!-- <p class="card-text font-monospace" style="text-align: justify;">Tunjukan QR code ini kepada petugas,

                            untuk mendapatkan no kursi. Berlaku s.d tanggal 2022-03-22.</p> -->

            <!-- No. Kursi : -->

            <h1 class="text-center"><span class="badge rounded-pill bg-secondary">{{ $show_ticket->ticket_number }}</span> </h1>

            <h6 class="text-center">
                Sunday Pop Sunday
                <br>
                {{ \Carbon\Carbon::parse($show_ticket->show_date)->isoFormat('D MMM Y') }}
            </h6>

            @if(is_null($show_ticket->checkin_status))

            <div class="d-grid gap-2 col-md-5 col-5 mx-auto mt-3">

                @if($tgl_sekarang == $show_ticket->show_date)

                <form method="post" action="{{ route('tiket.presale.checkin', $show_ticket->id) }}">

                    @method('patch')

                    @csrf

                    <button class="btn btn-primary" type="submit">Check In <span class="badge badge-light">{{ $show_ticket->qty }}</span></button>

                </form>

                @else



                @endif

            </div>

            @else

            <div class="alert alert-success alert-dismissible fade show" role="alert">

                <i class="bi bi-check-circle"></i>

                Check-In Berhasil!

                <button onclick="window.location.href='/'" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            </div>

            @endif

        </div>

    </div>



    <!-- <div class="d-grid gap-2 col-md-2 col-8 mx-auto mt-3">

        <button type="button" class="btn btn-primary">Verifikasi</button>

    </div> -->

</div>

@endsection