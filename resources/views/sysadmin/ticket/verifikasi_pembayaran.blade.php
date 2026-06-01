@extends('desk-layout.main')
@section('title', 'Verifikasi Tiket')
@section('subtitle', 'Verifikasi Tiket')

@section('content')
<div class="row">
    <div class="col-lg-12 col-sm-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">List Tiket Cek Pembayaran</h3>
                <br>
                <small>Pastikan nominal tansfer harus sama!.</small>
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
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nominal</th>
                                <th>Kode Book</th>
                                <th>Tanggal</th>
                                <th>Verifikasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tickets as $ticket)
                            <tr>
                                <td style="text-align: right;">{{ number_format($ticket->qty  * 125000) }}</td>
                                <td>{{ $ticket->booked_code }}</td>
                                <td>{{ $ticket->created_at }}</td>
                                <td>
                                    <form method="POST" action="{{ route('adm.verifikasi.pembayaranAcc', $ticket->id) }}">
                                        @method('patch')
                                        @csrf
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#trace-modal{{ $ticket->booked_code }}"><i class="far fa-check-circle"></i>
                                        </button>

                                        <div class="modal fade" id="trace-modal{{ $ticket->booked_code }}" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-body text-center font-18">
                                                        <h4 class="padding-top-30 mb-30 weight-500">Anda yakin Verifikasi Tiket?</h4>
                                                        <div class="padding-bottom-30 row" style="max-width: 170px; margin: 0 auto;">
                                                            <div class="col-6">
                                                                <button type="button" class="btn btn-secondary border-radius-100 btn-block confirmation-btn" data-dismiss="modal"><i class="fa fa-times"></i></button>
                                                                Tidak
                                                            </div>
                                                            <div class="col-6">
                                                                <button type="submit" class="btn btn-primary border-radius-100 btn-block confirmation-btn"><i class="fa fa-check"></i></button>
                                                                Ya
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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