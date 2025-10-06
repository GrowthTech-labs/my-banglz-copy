@extends('components.layouts.admin-default')

@section('content')
@include('components.includes.admin.navbar')

<main class="content-wrapper">
    <div class="container-fluid py-3">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="mb-0">Order Details - {{ $order->order_id }}</h3>
            <a href="{{ route('admin.customer.orders', $order->user_id) }}" class="btn btn-secondary btn-sm">← Back</a>
        </div>

        <!-- Order Info -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <p><strong>Customer:</strong> {{ $order->user_meta_data['name'] ?? '' }} {{ $order->user_meta_data['last_name'] ?? '' }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                <p><strong>Subtotal:</strong> ${{ number_format($order->sub_total, 2) }}</p>
                <p><strong>Tax:</strong> ${{ number_format($order->tax, 2) }}</p>
                <p><strong>Shipping Fee:</strong>
                    @if($order->shipping_fee == 0)
                        Free
                    @else
                        ${{ number_format($order->shipping_fee, 2) }}
                    @endif
                </p>

                @if($order->us_import_duties > 0)
                    <p><strong>U.S Import Duties & Fees:</strong> ${{ number_format($order->us_import_duties, 2) }}</p>
                @endif

                @if($order->applied_points > 0)
                    <p><strong>Used Points:</strong> {{ number_format($order->applied_points, 2) }}</p>
                @endif

                @if($order->rewards_discount > 0)
                    <p><strong>Reward Discount:</strong> ${{ number_format($order->rewards_discount, 2) }}</p>
                @endif
                 {{-- ✅ Gift Card Applied --}}
    @if(!empty($order->appliedgiftcard) && $order->appliedgiftcard > 0)
        <p><strong>Gift Card Applied:</strong> -${{ number_format($order->appliedgiftcard, 2) }}</p>
    @endif
                <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>

                <!-- Status Update -->
                <form id="updateStatusForm" class="d-flex align-items-center gap-2">
                    @csrf
                    <label for="status" class="me-2 fw-bold">Status:</label>
                    <select name="status" id="status" class="form-select form-select-sm w-auto">
                        @foreach([
                            'pending' => 'Pending',
                            'processing' => 'Processing',
                            'on_the_way' => 'On the Way',
                            'delivered' => 'Delivered',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                            'returned' => 'Returned',
                        ] as $value => $label)
                            <option value="{{ $value }}" {{ $order->status === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </form>
            </div>
        </div>

        <!-- Delivery Details -->
        @if(!empty($deliverMetaData))
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light fw-bold">Delivery Details</div>
                <div class="card-body">
                    <p><strong>Address:</strong> {{ $deliverMetaData['address'] ?? '' }}</p>
                    <p><strong>Country:</strong> {{ $deliverMetaData['country'] ?? '' }} ({{ $deliverMetaData['country_iso'] ?? '' }})</p>
                    <p><strong>State/Province:</strong> {{ $deliverMetaData['state_province'] ?? '' }}</p>
                    <p><strong>City:</strong> {{ $deliverMetaData['city'] ?? '' }}</p>
                    <p><strong>Street:</strong> {{ $deliverMetaData['street'] ?? '' }}</p>
                    <p><strong>Postcode:</strong> {{ $deliverMetaData['postcode'] ?? '' }}</p>

                    @if(!empty($deliverMetaData['latitude']) && !empty($deliverMetaData['longitude']))
                        <p>
                            <strong>Location:</strong>
                            <a href="https://www.google.com/maps?q={{ $deliverMetaData['latitude'] }},{{ $deliverMetaData['longitude'] }}" target="_blank" class="text-primary">
                                View on Map
                            </a>
                        </p>
                    @endif
                </div>
            </div>
        @endif


        <!-- Products Section -->
        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold">Products</div>
            <div class="card-body">

                {{-- Single Products --}}
                @if(!empty($productsMetaData['Products']))
                    <h6 class="fw-bold mb-3">Single Products</h6>
                    <div class="row">
                        @foreach($productsMetaData['Products'] as $item)
                            @php
                                $product = $item['product'] ?? [];
                                $imageFile = $product['images'][0] ?? 'default.jpg';
                                $image = asset('assets/images/products/' . $imageFile);
                                $isPre = isset($product['is_pre_order']) && (int)$product['is_pre_order'] === 1;
                            @endphp

                            <div class="col-md-4 mb-3">
                                <div class="card h-100 shadow-sm">
                                    <div class="card-body text-center">
                                        <img src="{{ $image }}" alt="product" class="img-fluid mb-2" style="max-height:120px; object-fit:contain;">
                                        <div class="d-flex justify-content-center align-items-center mb-2">
                                            <h6 class="fw-bold mb-0 me-2">{{ $product['name'] ?? '' }}</h6>
                                            @if($isPre)
                                                <span class="badge bg-warning text-dark">Pre-order</span>
                                            @endif
                                        </div>

                                        <p class="mb-1"><strong>Qty:</strong> {{ $item['qty'] }}</p>
                                        <p class="mb-1"><strong>Price:</strong> ${{ number_format($item['final_price'], 2) }}</p>
                                        <p class="mb-0"><strong>Total:</strong> ${{ number_format($item['line_total'], 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Bundles --}}
                @if(!empty($productsMetaData['Bundle']))
                    <h6 class="fw-bold mt-4 mb-3">Bundles</h6>
                    @foreach($productsMetaData['Bundle'] as $bundle)
                        @php
                            $firstBundleProduct = $bundle['bundle']['products'][0] ?? null;
                            $firstProduct = $firstBundleProduct['product'] ?? [];
                            $firstImageFile = $firstProduct['images'][0] ?? 'default.jpg';
                            $firstImage = asset('assets/images/products/' . $firstImageFile);
                            $firstIsPre = isset($firstProduct['is_pre_order']) && (int)$firstProduct['is_pre_order'] === 1;
                        @endphp

                        <div class="card mb-4 shadow-sm">
                            <div class="card-body">
                                <p><strong>Bundle Total:</strong> ${{ number_format($bundle['line_total'], 2) }}</p>
                                <div class="d-flex align-items-center">
                                    <!-- Image -->
                                    <div class="me-3">
                                        <img id="bundleImage{{ $loop->index }}" src="{{ $firstImage }}" alt="bundle-product" class="img-fluid" style="max-width:120px; object-fit:contain;">
                                    </div>

                                    <!-- Details -->
                                    <div>
                                        <div class="d-flex align-items-center mb-2">
                                            <select class="form-select form-select-sm me-2 bundleProductSelect" data-index="{{ $loop->index }}">
                                                @foreach($bundle['bundle']['products'] as $i => $bundleProduct)
                                                    <option value="{{ $i }}"
                                                            data-image="{{ asset('assets/images/products/' . ($bundleProduct['product']['images'][0] ?? 'default.jpg')) }}"
                                                            data-qty="{{ $bundleProduct['qty'] ?? '' }}"
                                                            data-price="{{ $bundleProduct['price'] ?? '' }}"
                                                            data-pre="{{ isset($bundleProduct['product']['is_pre_order']) ? (int)$bundleProduct['product']['is_pre_order'] : 0 }}">
                                                        {{ $bundleProduct['product']['name'] ?? '' }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- Badge container for selected product -->
                                            <div id="bundlePrebadge{{ $loop->index }}">
                                                @if($firstIsPre)
                                                    <span class="badge bg-warning text-dark">Pre-order</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div id="bundleDetails{{ $loop->index }}">
                                            <p class="mb-1"><strong>Qty:</strong> {{ $bundle['bundle']['products'][0]['qty'] ?? '' }}</p>
                                            <p class="mb-0"><strong>Price:</strong> ${{ number_format($bundle['bundle']['products'][0]['price'] ?? 0, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>

    </div>
</main>
@endsection

@section('admininsertjavascript')
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Status update
        $('#updateStatusForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let url = "{{ route('admin.orders.updateStatus', $order->id) }}";
            let formData = form.serialize();

            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to update the order status?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, update',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Updating...',
                        text: 'Please wait while we update the status.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: url,
                        method: "POST",
                        data: formData,
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message || 'Order status updated successfully',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: xhr.responseJSON?.message || 'Something went wrong!',
                            });
                        }
                    });
                }
            });
        });

        // Bundle product dropdown change
        $('.bundleProductSelect').on('change', function() {
            let index = $(this).data('index');
            const opt = $(this).find('option:selected');

            const image = opt.data('image') || "{{ asset('assets/images/products/default.jpg') }}";
            const qty = opt.data('qty') || '';
            const price = opt.data('price') || 0;
            const isPre = parseInt(opt.data('pre') || 0, 10);

            // Update image
            $('#bundleImage' + index).attr('src', image);

            // Update details
            $('#bundleDetails' + index).html(`
                <p class="mb-1"><strong>Qty:</strong> ${qty}</p>
                <p class="mb-0"><strong>Price:</strong> $${parseFloat(price).toFixed(2)}</p>
            `);

            // Toggle badge
            if (isPre === 1) {
                $('#bundlePrebadge' + index).html('<span class="badge bg-warning text-dark">Pre-order</span>');
            } else {
                $('#bundlePrebadge' + index).html('');
            }
        });

        // trigger change on page load to initialize bundle badges/details
        $('.bundleProductSelect').each(function() {
            $(this).trigger('change');
        });
    });
</script>
@endsection
