@extends('desk-layout.audience_main')

@section('title', 'book ticket')





@section('content')

<div class="css-1u483wv"></div>



<div class="container mt-4 mb-5">

    @if (Session::has('success'))

    <div class="alert alert-success">

        {{ Session::get('success') }}

    </div>

    @endif



    <!-- <h1>Kode Booking</h1> -->

    <div class="alert alert-warning" role="alert">

        <h5>Langkah Transfer & Cetak Tiket</h5>

        <ol>

            <li>Harap memasukkan kode booking pada saat transfer.

            </li>

            <li>Transfer melalui rekening <br><b>BCA 0350 69 6059 A.Yugo.K.Kuncoro</b></li>

            <li>Setelah melakukan transfer pembayaran, kami akan segera melakukan proses validasi pembayaran.</li>

            <li>Setelah pengecekan proses validasi, anda dapat mencetak tiket melalui menu <b>Cetak Tiket</b>, dengan memasukkan no handphone atau kode booking.
            </li>
            <li>
                Bila QRCode belum tercetak, mohon lakukan cek secara berkala.
            </li>
            <li>
                Atau bisa menghubungi kami di nomor wa <b>087819995021</b>.
            </li>

        </ol>

    </div>



    <div class="row">

        <div class="col-md-5 col-12">

            <label class="form-label mt-3">Total yang harus di Transfer: Rp. {{ number_format($total_bayar,2) }}</label>

            <br>

            <label for="InputPassword1" class="form-label mt-2">Kode Booking</label>

            <div class="input-group">

                <input type="text" class="form-control" id="myCode" value="{{ $booked_code }}" readonly>

                <button class="btn btn-outline-secondary" onclick="Hello()"><i class="far fa-clipboard"></i></button>

            </div>

            <div id="emailHelp" class="form-text mb-3">copy kode booking ini pada saat tranfer.</div>

        </div>

    </div>

</div>



<script>
    function Hello() {

        var copyText = document.getElementById('myCode')

        copyText.select();

        copyText.setSelectionRange(0, 99999); /* For mobile devices */

        document.execCommand('copy')

        console.log('Copied Text')

    }
</script>

@endsection