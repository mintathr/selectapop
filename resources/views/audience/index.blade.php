@extends('desk-layout.audience_main')

@section('title', 'Ticket')





@section('content')

<!-- <div class="css-1u483wv"></div> -->

<div class="container mt-4 mb-5">

    @if (Session::has('gagal'))

    <div class="alert alert-danger">

        {{ Session::get('gagal') }}

    </div>

    @endif

    <figure class="figure">

        <img src="{{ url('assets-audience/20220703flyer.jpeg') }}" class="figure-img img-fluid rounded" alt="...">

        <!-- <figcaption class="figure-caption">The Milo.</figcaption>
        <figcaption class="figure-caption">Karnatra</figcaption> -->

    </figure>

    <div class="row">

        <div class="col-md-6 col-12">

            <div class="card mb-4">

                <div class="card-body">

                    <h5 class="card-title">Pemesanan Tiket Presale</h5>

                    <p class="card-text">Sunday Pop Sunday</p>

                </div>

                <a href="{{ route('tiket.presale') }}" class="stretched-link position: relative;"></a>

            </div>

        </div>

    </div>

    <div class="row">

        <div class="col-md-6 col-12">

            <div class="card mb-3">

                <div class="card-body">

                    <h5 class="card-title">Cetak Tiket</h5>

                    <p class="card-text">show QR Code.</p>

                </div>

                <a href="#exampleModal" class="stretched-link position: relative;" data-bs-toggle="modal"></a>

            </div>

        </div>

    </div>



    <form method="get" action="{{ route('tiket.presale.verifikasi') }}">

        @csrf

        <!-- MODAL -->

        <div class="modal" id="exampleModal" tabindex="-1">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-body">

                        <input type="text" class="form-control" name="code_number" placeholder="No handphone/ Kode Booking">

                        <button type="submit" class="btn btn-danger mt-2">Submit</button>

                    </div>

                </div>

            </div>

        </div>

    </form>



</div>

@endsection