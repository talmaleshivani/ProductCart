@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Product Management</h3>
    </div>

    <!-- Search Only -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="search" class="form-control"
                   placeholder="Search product name...">
        </div>
    </div>

    <!-- Product Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table id="productTable" class="table table-bordered table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {

    const apiUrl = "{{ url('/api/v1/products') }}";
    const cartUrl = "{{ url('/api/v1/cart/add') }}";

    // Initialize DataTable with API Pagination
    let table = $('#productTable').DataTable({
        processing: true,
        serverSide: true, // Use API pagination
        paging: true,
        pageLength: 10, // Default per page = 10
        lengthChange: false, // Hide "show entries"
        searching: false, // Disable default search (using custom)
        ordering: false,
        info: true, // Show "Showing 1 to 10 of X entries"
        ajax: function (data, callback) {

            // Convert DataTables params to API params
            let page = Math.floor(data.start / data.length) + 1;
            let perPage = data.length;
            let search = $('#search').val();

            $.ajax({
                url: apiUrl,
                type: "GET",
                data: {
                    page: page,
                    per_page: perPage,
                    search: search
                },
                success: function (response) {

                    if (response.status) {
                        callback({
                            draw: data.draw,
                            recordsTotal: response.pagination.total,
                            recordsFiltered: response.pagination.total,
                            data: response.data
                        });
                    } else {
                        callback({
                            draw: data.draw,
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                    }
                },
                error: function (xhr) {
                    console.error("API Error:", xhr);
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: []
                    });
                }
            });
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'images',
                render: function (images) {
                    if (images && images.length > 0) {
                        return `<img src="${images[0]}" width="50" height="50" class="rounded">`;
                    }
                    return '<span class="text-muted">No Image</span>';
                }
            },
            { data: 'name' },
            {
                data: 'price',
                render: function (price) {
                    return '₹ ' + parseFloat(price).toFixed(2);
                }
            },
            {
                data: 'id',
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-primary add-to-cart-btn"
                                data-id="${id}">
                            Add to Cart
                        </button>
                    `;
                }
            }
        ],
        drawCallback: function () {
            bindAddToCart();
        }
    });

    // Live Search (Only search kept as requested)
    $('#search').on('keyup', function () {
        table.ajax.reload();
    });

    // Add to Cart Function
    function bindAddToCart() {
        $('.add-to-cart-btn').off('click').on('click', function () {

            let productId = $(this).data('id');
            let btn = $(this);

            btn.prop('disabled', true).text('Adding...');

            $.ajax({
                url: cartUrl,
                type: "POST",
                contentType: "application/json",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content'),
                    "Accept": "application/json"
                },
                data: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                }),
                success: function (res) {
                    if (res.status) {
                        alert('Product added to cart successfully');
                    } else {
                        alert(res.message || 'Failed to add to cart');
                    }
                },
                error: function () {
                    alert('API Error: Unable to add to cart');
                },
                complete: function () {
                    btn.prop('disabled', false).text('Add to Cart');
                }
            });
        });
    }

});
</script>
@endpush