@extends('desk-layout.main')
@section('title', 'List Order')
@section('subtitle', 'List Order')

@section('content')

<div class="row">
    <div class="col-lg-3 col-12">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $count_status }}</h3>
                <p> Jumlah Order</p>
            </div>
            <div class="icon">
                <i class="ion ion-android-checkbox-outline"></i>
            </div>
            <a href="#" class="small-box-footer"><i>Performance {{ $data->performance_name }}</i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 col-12">
        <form action="/home">
            <div class="input-group mb-3">
                <input type="text" name="search" class="typeahead form-control" placeholder="Search..." value="{{ request('search') }}">
                <button class="btn btn-danger" type="submit">Search</button>
            </div>
        </form>
    </div>
</div>

@if($tickets->count())
<div class="row">
    @foreach ($tickets as $ticket)
    <div class="col-md-3 col-sm-6 col-12">
        <div class="info-box">
            <span class="info-box-icon bg-danger"><i class="fa fa-ticket-alt"></i></span>
            <form method="POST" action="{{ route('ticket.validasi', $ticket->ticket_number) }}">
                @csrf
                @method('patch')
                <div class=" info-box-content">
                    <span class="info-box-text">{{ $ticket->audience_name }}</span>
                    <span class="info-box-text">{{ $ticket->phone_number }}</span>
                    <span class="info-box-number">{{ $ticket->ticket_number }} </span>
                    @if($ticket->payment_status == false)
                    <button type="submit" class="button btn-sm btn-primary">Validasi</button>
                    @endif
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>
@else
<p class="fs-4">No Ticket Number</p>
@endif



@endsection