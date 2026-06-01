@extends('desk-layout.audience_main')

@section('title', 'book ticket')





@section('content')



<div class="css-1u483wv"></div>



<div class="container mt-4 mb-5">

    <h1>Pemesanan Tiket Presale</h1>

    <div class="bd-callout bd-callout-warning">

        <h5 class="text-end" id="associating-form-text-with-form-controls">SUNDAY POP SUNDAY</h5>

        <p class="text-muted text-end">
            The Milo, Karnatra, Fuzzya,
            <br>Dillan Zamaita, Hagara
            <br>Hard Rock Cafe, Pacific Mall, SCBD Jakarta
            <br> 03 Juli 2022
            <br> Harga Tiket: Rp.125.000,-
            <br>Periode Pemesanan Hingga:
            <br> 01 Juli 2022 Pukul 23.59 wib


        </p>

    </div>
<!--
    <form method="post" action="#">

        @csrf

        <div class="mb-3">

            <label for="InputHp1" class="form-label">Nomor Handphone</label>

            <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" id="InputHp1" oninput="this.value=this.value.replace(/[^0-9]/g,'');" min="10" maxlength="13" placeholder="Masukkan Nomor Handphone mu" value="{{ old('phone_number') }}">

            @error('phone_number')

            <div class="invalid-feedback">

                {{ $message }}

            </div>

            @enderror

        </div>

        <div class="mb-3">

            <label for="InputName1" class="form-label">Nama</label>

            <input type="text" name="audience_name" class="form-control @error('audience_name') is-invalid @enderror" id="InputName1" placeholder="Masukkan Nama" value="{{ old('audience_name') }}">

            @error('audience_name')

            <div class="invalid-feedback">

                {{ $message }}

            </div>

            @enderror

        </div>

        <div class="mb-3">

            <label for="Inputqty1" class="form-label">Qty</label>

            <input type="number" name="qty" min="1" class="form-control @error('qty') is-invalid @enderror" id="InputQty1" placeholder="Jumlah Tiket" value="{{ old('qty') }}">

            @error('qty')

            <div class="invalid-feedback">

                {{ $message }}

            </div>

            @enderror

        </div>

-->

      <!--  <button type="submit" class="btn btn-danger">Booking</button>-->

   <!-- </form>-->

</div>

@endsection