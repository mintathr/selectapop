@extends('desk-layout.main')
@section('title', 'Tiket')
@section('subtitle', 'Tiket')

@section('content')
<div class="row">
    <div class="col-lg-12 col-sm-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Data Table Pembelian Tiket</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove" data-toggle="tooltip" title="Remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- <table class="table projects"> -->
                <!-- <div class="card-body table-responsive p-0" style="height: 300px;">
                <table class="table table-head-fixed text-nowrap"> -->
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 1%">No</th>
                                <th>No Tiket</th>
                                <th>No HP</th>
                                <th>Nama Penonton</th>
                                <th>Status Pembayaran</th>
                                <th>Validasi Oleh</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Tanggal Validasi</th>
                                <th>Status Checkin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ticket->ticket_number }}</td>
                                <td>{{ $ticket->phone_number }}</td>
                                <td>{{ $ticket->audience_name }}</td>
                                <td>
                                    @if($ticket->payment_status == true)
                                    <h5><span class="badge badge-success">sudah divalidasi</span></h5>
                                    @else
                                    <h5><span class="badge badge-danger">belum divalidasi</span></h5>
                                    @endforelse
                                </td>
                                <td>{{ $ticket->user->name }}</td>
                                <td>{{ $ticket->created_at }}</td>
                                <td>{{ $ticket->updated_at }}</td>
                                <td>
                                    @if($ticket->checkin_status == true)
                                    <h5><span class="badge badge-primary">Y</span></h5>
                                    @else
                                    <h5><span class="badge badge-secondary">N</span></h5>
                                    @endforelse
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection