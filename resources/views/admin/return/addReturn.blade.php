@php
    $id = session('id');
    $name = session('name');
    $role = session('role');
@endphp

@if ($role == 'Admin')
    @extends('layouts.adminMaster')

    @section('content')
        <div class="layout-wrapper layout-content-navbar">
            <div class="layout-container">
                @include('layouts.sideBar')

                <div class="layout-page">
                    @include('layouts.header')

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex justify-content-between py-3 mb-4">
                            <div>
                                <h4 class="mb-sm-0 font-size-18">Add Return / Exchange</h4>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Return & Exchange</li>
                                </ol>
                            </div>
                        </div>

                        @if (session()->has('message'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ session()->get('message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="card">
                            <div class="card-body">
                                <div class="mb-4 row align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label">Invoice Number</label>
                                        <input type="text" id="searchInvoiceId" class="form-control" placeholder="INV-"
                                            value="INV-">
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-primary w-100" id="btnSearchInvoice">
                                            <i class="bx bx-search"></i> Search
                                        </button>
                                    </div>
                                </div>

                                <div id="invoiceItemsSection" style="display:none;" class="mb-4">
                                    <h5 class="card-title text-danger">Select Items to Return</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Select</th>
                                                    <th>Product Name</th>
                                                    <th>Qty Purchased</th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody id="invoiceItemsBody"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="mb-4" id="returnTypeSection" style="display:none;">
                                    <label class="form-label fw-bold">Action Type</label>
                                    <select id="returnType" class="form-select border-primary" style="width: 200px;">
                                        <option value="Return">Refund / Return Only</option>
                                        <option value="Exchange">Exchange for New Items</option>
                                    </select>
                                </div>

                                <div id="barcodeSection" style="display:none;" class="mb-4">

                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="card mb-4">
                                                <div class="card-header d-flex justify-content-between align-items-center">
                                                    <h5 class="mb-0">Shopping Cart</h5>
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        onclick="clearCart()">
                                                        <i class="bx bx-trash"></i> Clear Cart
                                                    </button>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-4">
                                                        <div class="input-group input-group-merge">
                                                            <span class="input-group-text"><i
                                                                    class="bx bx-barcode"></i></span>
                                                            <input type="text" class="form-control form-control-lg"
                                                                id="barcodeInput"
                                                                placeholder="Scan Barcode or Enter Manual Code..."
                                                                autofocus>
                                                            <button class="btn btn-dark" type="button"
                                                                onclick="searchBarcode()">
                                                                <i class="bx bx-search"></i> Search
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="table-responsive">
                                                        <table class="table table-bordered align-middle">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th width="5%">#</th>
                                                                    <th>Item Name</th>
                                                                    <th width="20%">Price (Edit)</th>
                                                                    <th width="15%">Qty</th>
                                                                    <th width="15%">Subtotal</th>
                                                                    <th width="10%">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="cartItems">
                                                                <tr id="emptyCart">
                                                                    <td colspan="6" class="text-center text-muted py-5">
                                                                        <i class="bx bx-cart bx-lg"></i>
                                                                        <p class="mt-2">No items added yet.</p>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="card">
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Payment Summary</h5>
                                                </div>
                                                <div class="card-body pt-4">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Total Items:</span>
                                                        <strong id="totalItems">0</strong>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Total Quantity:</span>
                                                        <strong id="totalQty">0</strong>
                                                    </div>
                                                    <div class="alert alert-warning mt-3">
                                                        <strong>Return Value:</strong>
                                                        <span id="returnAmount">Rs. 0.00</span>
                                                    </div>
                                                    <hr>
                                                    <div class="d-flex justify-content-between mb-4">
                                                        <h4 class="mb-0">Grand Total:</h4>
                                                        <h4 class="text-dark mb-0" id="totalAmount">Rs. 0.00</h4>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Payment Method</label>
                                                        <div class="btn-group w-100" role="group">
                                                            <input type="radio" class="btn-check" name="paymentType"
                                                                id="paymentCash" value="cash" checked>
                                                            <label class="btn btn-outline-dark"
                                                                for="paymentCash">Cash</label>
                                                            <input type="radio" class="btn-check" name="paymentType"
                                                                id="paymentCard" value="card">
                                                            <label class="btn btn-outline-dark"
                                                                for="paymentCard">Card</label>
                                                        </div>
                                                    </div>

                                                    <div id="cashInputSection">
                                                        <div class="mb-3">
                                                            <label class="form-label">Amount Paid</label>
                                                            <input type="number" class="form-control form-control-lg"
                                                                id="paidAmount" placeholder="0.00" step="0.01">
                                                        </div>
                                                        <div class="alert alert-info py-2" id="changeSection"
                                                            style="display: none;">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span>Change:</span>
                                                                <h5 class="mb-0" id="changeAmount">Rs. 0.00</h5>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="alert alert-info py-2" id="changeSection"
                                                        style="display: none;">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span id="changeLabel">Change:</span>
                                                            <h5 class="mb-0" id="changeAmount">Rs. 0.00</h5>
                                                        </div>
                                                    </div>

                                                    <button class="btn btn-success btn-lg w-100" id="completeSaleBtn"
                                                        onclick="processPayment()" style="display: none;">
                                                        <i class="bx bx-check-double"></i> COMPLETE SALE
                                                    </button>
                                                    <form id="hiddenFinalForm" action="{{ url('/pos/complete-sale') }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        <input type="hidden" name="cart_data" id="hiddenCartData">
                                                        <input type="hidden" name="payment_method"
                                                            id="hiddenPaymentMethod">
                                                        <input type="hidden" name="total_amount" id="hiddenTotal">
                                                        <input type="hidden" name="paid_amount" id="hiddenPaid">
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>

        <script>
            $(document).ready(function() {
                let exchangeCart = [];

                // 1. Search Invoice
                $('#btnSearchInvoice').on('click', function() {
                    let invoiceId = $('#searchInvoiceId').val().trim();
                    if (!invoiceId) return alert('Enter Invoice ID');

                    $.ajax({
                        url: "{{ url('getProductDetails') }}",
                        method: "POST",
                        data: {
                            invoiceId: invoiceId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(res) {
                            if (res.success && res.items.length > 0) {
                                let html = '';
                                res.items.forEach(item => {
                                    html += `
                                        <tr>
                                            <td><input type="checkbox" class="returnItem" 
                                                data-id="${item.productId}" 
                                                data-name="${item.productName}" 
                                                data-price="${item.buyingPrice}"
                                                data-qty="${item.qty}"></td>
                                            <td>${item.productName}</td>
                                            <td>${item.qty}</td>
                                            <td>${item.buyingPrice}</td>
                                        </tr>`;
                                });
                                $('#invoiceItemsBody').html(html);
                                $('#invoiceItemsSection').show();
                                $('#returnTypeSection').show();
                            } else {
                                alert('No items found for this invoice');
                            }
                        }
                    });
                });

                $('#returnType').on('change', function() {
                    if ($(this).val() === 'Exchange') {
                        $('#barcodeSection').show();
                        $('#barcodeInput').focus();
                    } else {
                        $('#barcodeSection').hide();
                        exchangeCart = [];
                        updateCartDisplay();
                    }
                });

                $('#barcodeInput').on('keypress', function(e) {
                    if (e.which == 13) {
                        e.preventDefault();
                        let barcode = $(this).val().trim();
                        if (!barcode) return;

                        $.ajax({
                            url: "{{ url('/pos/search-item') }}",
                            method: "GET",
                            data: {
                                barcode: barcode
                            },
                            success: function(res) {
                                if (res.success && res.items.length > 0) {
                                    handleAddToCart(res.items[0]);
                                    $('#barcodeInput').val('').focus();
                                } else {
                                    alert('Product not found');
                                }
                            }
                        });
                    }
                });

                function handleAddToCart(item) {
                    const price = parseFloat(item.sellingPrice);
                    const existing = exchangeCart.find(i => i.productId === item.productId);

                    if (existing) {
                        existing.quantity++;
                    } else {
                        exchangeCart.push({
                            productId: item.productId,
                            name: item.productName,
                            price: price,
                            quantity: 1
                        });
                    }
                    updateCartDisplay();
                }

                function updateCartDisplay() {
                    let html = '';
                    let total = 0;

                    if (exchangeCart.length === 0) {
                        html =
                            '<tr><td colspan="5" class="text-center text-muted">No items scanned for exchange.</td></tr>';
                    } else {
                        exchangeCart.forEach((item, index) => {
                            let subtotal = item.price * item.quantity;
                            total += subtotal;
                            html += `
                                <tr>
                                    <td>${item.name}</td>
                                    <td>${item.price.toFixed(2)}</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <button class="btn btn-outline-secondary" onclick="updateQty(${index}, -1)">-</button>
                                            <input type="text" class="form-control text-center" value="${item.quantity}" readonly>
                                            <button class="btn btn-outline-secondary" onclick="updateQty(${index}, 1)">+</button>
                                        </div>
                                    </td>
                                    <td>${subtotal.toFixed(2)}</td>
                                    <td>
                                        <button class="btn btn-sm btn-danger" onclick="removeItem(${index})"><i class="bx bx-trash"></i></button>
                                    </td>
                                </tr>`;
                        });
                    }
                    $('#exchangeCartBody').html(html);
                    $('#exchangeTotal').text(total.toFixed(2));
                }

                // Window functions for global access from HTML
                window.updateQty = (index, delta) => {
                    exchangeCart[index].quantity += delta;
                    if (exchangeCart[index].quantity <= 0) exchangeCart.splice(index, 1);
                    updateCartDisplay();
                };

                window.removeItem = (index) => {
                    exchangeCart.splice(index, 1);
                    updateCartDisplay();
                };

                // 5. Final Submit
                $('#submitReturn').on('click', function() {
                    let selectedReturnItems = [];
                    $('.returnItem:checked').each(function() {
                        selectedReturnItems.push({
                            id: $(this).data('id'),
                            qty: $(this).data('qty'),
                            price: $(this).data('price')
                        });
                    });

                    if (selectedReturnItems.length === 0) {
                        return alert('Please select at least one item to return.');
                    }

                    let type = $('#returnType').val();
                    if (type === 'Exchange' && exchangeCart.length === 0) {
                        return alert('Please scan items to exchange.');
                    }

                    if (!confirm('Confirm processing this return/exchange?')) return;

                    $.ajax({
                        url: "{{ url('submitReturn') }}",
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}',
                            invoiceId: $('#searchInvoiceId').val(),
                            type: type,
                            returnItems: selectedReturnItems,
                            exchangeItems: exchangeCart
                        },
                        success: function(res) {
                            if (res.success) {
                                alert('Return/Exchange Processed Successfully!');
                                window.location.reload();
                            } else {
                                alert(res.message);
                            }
                        }
                    });
                });
            });
        </script>
        <style>
            .quantity-control {
                max-width: 120px;
            }

            .cart-price-input {
                max-width: 150px;
                font-weight: bold;
            }
        </style>

        <script>
            let cart = [];
            let returnTotal = 0;

            function calculateReturnTotal() {
                returnTotal = 0;

                $('.returnItem:checked').each(function() {
                    const qty = parseFloat($(this).data('qty'));
                    const price = parseFloat($(this).data('price'));
                    returnTotal += qty * price;
                });

                $('#returnAmount').text(`Rs. ${returnTotal.toFixed(2)}`);
            }
            $(document).on('change', '.returnItem', function() {
                calculateReturnTotal();
            });
            document.addEventListener('DOMContentLoaded', function() {
                const barcodeInput = document.getElementById('barcodeInput');
                const paidInput = document.getElementById('paidAmount');

                barcodeInput.focus();
                barcodeInput.addEventListener('keypress', e => {
                    if (e.key === 'Enter') searchBarcode();
                });
                paidInput.addEventListener('input', calculateChange);
            });

            function searchBarcode() {
                const barcode = document.getElementById('barcodeInput').value.trim();
                if (!barcode) return;

                fetch(`/pos/search-item?barcode=${barcode}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            if (data.items.length === 1) {
                                handleAddToCartLogic(data.items[0]);
                                document.getElementById('barcodeInput').value = '';
                            } else {
                                showSearchModal(data.items);
                            }
                        } else {
                            alert('Product not found');
                        }
                    });
            }

            function showSearchModal(items) {
                const body = document.getElementById('modalSearchResultBody');
                body.innerHTML = '';
                items.forEach(item => {
                    const strItem = encodeURIComponent(JSON.stringify(item));
                    body.innerHTML += `
                        <tr>
                            <td>${item.productName}</td>
                            <td>Rs. ${parseFloat(item.sellingPrice).toFixed(2)}</td>
                            <td>${item.qty}</td>
                            <td>
                                <button class="btn btn-dark btn-sm" onclick="selectItem('${strItem}')">Select</button>
                            </td>
                        </tr>`;
                });
                new bootstrap.Modal(document.getElementById('searchResultModal')).show();
            }

            function selectItem(encodedData) {
                const item = JSON.parse(decodeURIComponent(encodedData));
                handleAddToCartLogic(item);
                bootstrap.Modal.getInstance(document.getElementById('searchResultModal')).hide();
                document.getElementById('barcodeInput').value = '';
                document.getElementById('barcodeInput').focus();
            }

            function handleAddToCartLogic(item) {
                const price = parseFloat(item.sellingPrice);
                const sell = parseFloat(item.sell); // Selling Price (from backend)
                const buy = parseFloat(item.buy);
                // Check if same product AND same price exists
                const existing = cart.find(i => i.id === item.productId && i.price === price);

                if (existing) {
                    existing.quantity++;
                } else {
                    cart.push({
                        id: item.productId,
                        name: item.productName,
                        price: price,
                        sell: sell,
                        buy: buy,
                        quantity: 1
                    });
                }
                updateCartDisplay();
            }

            function manualPriceChange(index, newPrice) {
                const val = parseFloat(newPrice);
                if (!isNaN(val) && val >= 0) {
                    cart[index].price = val;
                    updateCartDisplay();
                }
            }

            function updateQuantity(index, delta) {
                cart[index].quantity += delta;
                if (cart[index].quantity <= 0) cart.splice(index, 1);
                updateCartDisplay();
            }

            function updateCartDisplay() {
                const container = document.getElementById('cartItems');
                if (cart.length === 0) {
                    container.innerHTML =
                        `<tr id="emptyCart"><td colspan="6" class="text-center text-muted py-5">Cart is empty.</td></tr>`;
                    updateSummary();
                    return;
                }

                let html = '';
                cart.forEach((item, index) => {
                    const subtotal = item.price * item.quantity;
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.name}</td>
                            <td>
                                <div class="input-group input-group-sm cart-price-input">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" class="form-control" value="${item.price.toFixed(2)}" 
                                        onchange="manualPriceChange(${index}, this.value)" onfocus="this.select()">
                                </div>
                            </td>
                            <td>
                                <div class="input-group input-group-sm quantity-control">
                                    <button class="btn btn-outline-secondary" onclick="updateQuantity(${index}, -1)">-</button>
                                    <input type="text" class="form-control text-center" value="${item.quantity}" readonly>
                                    <button class="btn btn-outline-secondary" onclick="updateQuantity(${index}, 1)">+</button>
                                </div>
                            </td>
                            <td>Rs. ${subtotal.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-danger" onclick="cart.splice(${index},1); updateCartDisplay();">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                });
                container.innerHTML = html;
                updateSummary();
            }

            function updateSummary() {
                const exchangeTotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                let finalPayable = exchangeTotal;

                if ($('#returnType').val() === 'Exchange') {
                    finalPayable = exchangeTotal - returnTotal;
                }

                document.getElementById('totalItems').textContent = cart.length;
                document.getElementById('totalQty').textContent =
                    cart.reduce((sum, i) => sum + i.quantity, 0);

                document.getElementById('totalAmount').textContent =
                    `Rs. ${Math.max(finalPayable, 0).toFixed(2)}`;

                calculateChange();
            }


            function calculateChange() {
                const exchangeTotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                let total = exchangeTotal;

                if ($('#returnType').val() === 'Exchange') {
                    total = exchangeTotal - returnTotal;
                }

                total = Math.max(total, 0);

                const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
                const change = paid - total;

                const changeSection = document.getElementById('changeSection');
                const completeBtn = document.getElementById('completeSaleBtn');

                if (paid >= total) {
                    $('#changeLabel').text('Change:');
                    $('#changeAmount').text(`Rs. ${change.toFixed(2)}`);
                    changeSection.style.display = 'block';
                    completeBtn.style.display = 'block';
                } else {
                    $('#changeLabel').text('Balance Due:');
                    $('#changeAmount').text(`Rs. ${(total - paid).toFixed(2)}`);
                    changeSection.style.display = 'block';
                    completeBtn.style.display = 'none';
                }
            }


            function clearCart() {
                if (confirm('Clear all items?')) {
                    cart = [];
                    updateCartDisplay();
                }
            }

            function calculateChange() {
                const total = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
                const change = paid - total;
                const completeBtn = document.getElementById('completeSaleBtn');
                const changeSection = document.getElementById('changeSection');
                const changeLabel = document.getElementById('changeLabel');
                const changeAmount = document.getElementById('changeAmount');

                if (total === 0) {
                    changeSection.style.display = 'none';
                    completeBtn.style.display = 'none';
                    return;
                }

                if (paid >= total) {
                    changeLabel.textContent = "Change:";
                    changeAmount.textContent = `Rs. ${change.toFixed(2)}`;
                    changeSection.className = "alert alert-success py-2";
                    changeSection.style.display = 'block';
                    completeBtn.style.display = 'block'; // SHOW BUTTON
                } else {
                 
                    const remaining = total - paid;
                    changeLabel.textContent = "Balance Due:";
                    changeAmount.textContent = `Rs. ${remaining.toFixed(2)}`;
                    changeSection.className = "alert alert-warning py-2";
                    changeSection.style.display = 'block';
                    completeBtn.style.display = 'none'; // HIDE BUTTON
                }
            }

            function processPayment() {
                const type = $('#returnType').val();

                if (type === 'Return') {
                    if (confirm("Confirm return only?")) {
                        $('#hiddenCartData').value = '[]';
                        $('#hiddenTotal').value = returnTotal;
                        $('#hiddenPaid').value = 0;
                        $('#hiddenFinalForm').submit();
                    }
                    return;
                }

                if (cart.length === 0) {
                    alert("No exchange items added!");
                    return;
                }

                const total = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0) - returnTotal;
                const paid = parseFloat($('#paidAmount').val()) || 0;

                if (confirm("Confirm exchange process?")) {
                    $('#hiddenCartData').val(JSON.stringify(cart));
                    $('#hiddenTotal').val(Math.max(total, 0));
                    $('#hiddenPaid').val(paid);
                    $('#hiddenFinalForm').submit();
                }
            }
        </script>
    @endsection
@else
    @include('access')
@endif
