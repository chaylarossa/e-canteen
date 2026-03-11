@extends('siswa.layouts.app')

@section('content')
<h5 class="mb-3">{{ $stand->name }} - Menu</h5>
<form action="{{ route('pembeli.orders.store') }}" method="POST">
    @csrf
    <input type="hidden" name="stand_id" value="{{ $stand->id }}">
    <div class="mb-3">
        <label class="form-label">Sesi Pengambilan</label>
        <select name="pickup_session" class="form-select">
            <option value="istirahat_1">Istirahat 1</option>
            <option value="istirahat_2">Istirahat 2</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Metode Pembayaran</label>
        <select name="payment_method" class="form-select">
            <option value="saldo">Saldo</option>
            <option value="cash">Cash</option>
        </select>
    </div>

    <div class="row g-3">
        @foreach($menus as $index => $menu)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6>{{ $menu->name }}</h6>
                    <p class="mb-1">Rp {{ number_format($menu->price,0,',','.') }}</p>
                    <div class="mb-2">
                        <label class="form-label">Qty</label>
                        <input type="number" min="0" class="form-control" name="items[{{ $index }}][quantity]" value="0">
                        <input type="hidden" name="items[{{ $index }}][menu_id]" value="{{ $menu->id }}">
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-3 text-end">
        <button class="btn btn-success">Checkout</button>
    </div>
</form>
@endsection
