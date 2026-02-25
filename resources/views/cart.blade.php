@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>My Cart</h3>
        <h5>Total Items: <span id="totalItems">0</span></h5>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table id="cartTable" class="table table-bordered table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th width="10%">Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
            </table>

            <!-- Cart Total -->
            <div class="text-end mt-3">
                <h4 class="fw-bold">
                    Cart Total: ₹ <span id="cartTotal">0.00</span>
                </h4>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    const apiUrl = "{{ url('/api/v1/cart') }}";

    let cartTable = $('#cartTable').DataTable({
        processing: true,
        serverSide: false,
        paging: false,
        searching: false,
        ordering: false,
        info: false,
        ajax: function (data, callback, settings) {

            $.ajax({
                url: apiUrl,
                type: "GET",
                headers: {
                    'Accept': 'application/json'
                },
                success: function (response) {

                    if (response.status && response.data) {

                        // Set Total Items
                        $('#totalItems').text(response.data.total_items ?? 0);

                        // Set Cart Total
                        $('#cartTotal').text(
                            parseFloat(response.data.cart_total ?? 0).toFixed(2)
                        );

                        // VERY IMPORTANT: items array
                        callback({
                            data: response.data.items ?? []
                        });

                    } else {
                        $('#totalItems').text(0);
                        $('#cartTotal').text('0.00');
                        callback({ data: [] });
                    }
                },
                error: function (xhr) {
                    console.error("Cart API Error:", xhr);
                    $('#totalItems').text(0);
                    $('#cartTotal').text('0.00');
                    callback({ data: [] });
                }
            });
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'product_name',
                render: function (name) {
                    return name ?? 'N/A';
                }
            },
            {
                data: 'price',
                render: function (price) {
                    return '₹ ' + parseFloat(price).toFixed(2);
                }
            },
            {
                data: 'quantity',
                render: function (qty) {
                    return `<span class="badge bg-primary">${qty}</span>`;
                }
            },
            {
                data: 'subtotal',
                render: function (subtotal) {
                    return '<strong>₹ ' + parseFloat(subtotal).toFixed(2) + '</strong>';
                }
            }
        ]
    });

});
</script>
@endpush