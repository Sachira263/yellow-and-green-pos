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
                                <h4 class="mb-sm-0 font-size-18">Point of Sale</h4>
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sales</a></li>
                                    <li class="breadcrumb-item active">Point of Sale</li>
                                </ol>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-8">
                                <div class="card mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Shopping Cart</h5>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCart()">
                                            <i class="bx bx-trash"></i> Clear Cart
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-4">
                                            <div class="input-group input-group-merge">
                                                <span class="input-group-text"><i class="bx bx-barcode"></i></span>
                                                <input type="text" class="form-control form-control-lg" id="barcodeInput"
                                                    placeholder="Scan Barcode or Enter Manual Code..." autofocus>
                                                <button class="btn btn-dark" type="button" onclick="searchBarcode()">
                                                    <i class="bx bx-search"></i> Search
                                                </button>
                                            </div>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="5%">#</th>
                                                        <th>Code</th>
                                                        <th>Category</th>
                                                        <th width="20%">Price (Edit)</th>
                                                        <th width="15%">Qty</th>
                                                        <th width="15%">Subtotal</th>
                                                        <th width="10%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="cartItems">
                                                    <tr id="emptyCart">
                                                        <td colspan="7" class="text-center text-muted py-5">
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
                                        <hr>
                                        <div class="d-flex justify-content-between mb-4">
                                            <h4 class="mb-0">Grand Total:</h4>
                                            <h4 class="text-dark mb-0" id="totalAmount">Rs. 0.00</h4>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Payment Method</label>
                                            <div class="btn-group w-100" role="group">
                                                <input type="radio" class="btn-check" name="paymentType" id="paymentCash"
                                                    value="cash" checked>
                                                <label class="btn btn-outline-dark" for="paymentCash">Cash</label>
                                                <input type="radio" class="btn-check" name="paymentType" id="paymentCard"
                                                    value="card">
                                                <label class="btn btn-outline-dark" for="paymentCard">Card</label>
                                            </div>
                                        </div>

                                        <div id="cashInputSection">
                                            <div class="mb-3">
                                                <label class="form-label">Amount Paid</label>
                                                <input type="number" class="form-control form-control-lg" id="paidAmount"
                                                    placeholder="0.00" step="0.01">
                                            </div>
                                            <div class="alert alert-info py-2" id="changeSection" style="display: none;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span>Change:</span>
                                                    <h5 class="mb-0" id="changeAmount">Rs. 0.00</h5>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="alert alert-info py-2" id="changeSection" style="display: none;">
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
                                            <input type="hidden" name="payment_method" id="hiddenPaymentMethod">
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

        <div class="modal fade" id="searchResultModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Select Item Variant</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Code</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="modalSearchResultBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* #barcodeInput {
                                    border: 2px solid #233446;
                                } */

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

            document.addEventListener('DOMContentLoaded', function() {
                const barcodeInput = document.getElementById('barcodeInput');
                const paidInput = document.getElementById('paidAmount');
                const paymentCash = document.getElementById('paymentCash');
                const paymentCard = document.getElementById('paymentCard');

                barcodeInput.focus();
                barcodeInput.addEventListener('keypress', e => {
                    if (e.key === 'Enter') searchBarcode();
                });
                paidInput.addEventListener('input', calculateChange);

                paymentCash.addEventListener('change', handlePaymentMethod);
                paymentCard.addEventListener('change', handlePaymentMethod);
            });

            function handlePaymentMethod() {
                const paidInput = document.getElementById('paidAmount');
                const totalAmount = parseFloat(document.getElementById('totalAmount').textContent.replace('Rs. ', '')) || 0;

                if (document.getElementById('paymentCard').checked) {

                    paidInput.value = totalAmount.toFixed(2);
                    paidInput.readOnly = true;
                } else {

                    paidInput.value = '';
                    paidInput.readOnly = false;
                }

                calculateChange();
            }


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
                            <td>${item.productCode}</td>
                            <td>${item.category}</td>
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
                const sell = parseFloat(item.sell);
                const buy = parseFloat(item.buy);

                const existing = cart.find(i => i.id === item.productId && i.price === price);

                if (existing) {
                    existing.quantity++;
                } else {
                    cart.push({
                        id: item.productId,
                        name: item.productCode,
                        category: item.category,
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
                            <td>${item.category}</td>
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
                const totalAmount = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                document.getElementById('totalItems').textContent = cart.length;
                document.getElementById('totalQty').textContent = cart.reduce((sum, i) => sum + i.quantity, 0);
                document.getElementById('totalAmount').textContent = `Rs. ${totalAmount.toFixed(2)}`;

                handlePaymentMethod();
            }

            function calculateChange() {
                const total = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
                const change = paid - total;

                if (paid > 0 && change >= 0) {
                    document.getElementById('changeAmount').textContent = `Rs. ${change.toFixed(2)}`;
                    document.getElementById('changeSection').style.display = 'block';
                } else {
                    document.getElementById('changeSection').style.display = 'none';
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
                    // Sufficient Payment
                    changeLabel.textContent = "Change:";
                    changeAmount.textContent = `Rs. ${change.toFixed(2)}`;
                    changeSection.className = "alert alert-success py-2";
                    changeSection.style.display = 'block';
                    completeBtn.style.display = 'block'; // SHOW BUTTON
                } else {
                    // Insufficient Payment
                    const remaining = total - paid;
                    changeLabel.textContent = "Balance Due:";
                    changeAmount.textContent = `Rs. ${remaining.toFixed(2)}`;
                    changeSection.className = "alert alert-warning py-2";
                    changeSection.style.display = 'block';
                    completeBtn.style.display = 'none'; // HIDE BUTTON
                }
            }

            function processPayment() {
                if (cart.length === 0) {
                    alert("Cart is empty!");
                    return;
                }

                const total = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
                const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
                const paymentMethod = document.querySelector('input[name="paymentType"]:checked').value;

                if (confirm("Are you sure you want to complete this sale?")) {

                    document.getElementById('hiddenCartData').value = JSON.stringify(cart);
                    document.getElementById('hiddenPaymentMethod').value = paymentMethod;
                    document.getElementById('hiddenTotal').value = total;
                    document.getElementById('hiddenPaid').value = paid;
                    document.getElementById('hiddenFinalForm').submit();
                }
            }
        </script>
    @endsection
@else
    @include('access')
@endif
