<?php
require_once '../includes/auth.php';
if (!isCashier() && !isAdmin()) {
    header("Location: /dashboard.php");
    exit();
}
require_once '../includes/db.php';
require_once '../includes/header.php';

$products = $conn->query("SELECT * FROM products WHERE is_available = 1 AND stock > 0 ORDER BY category, name")->fetchAll();
?>

<div class="pos-container">
    <div class="products-panel">
        <h3><i class="fas fa-boxes"></i> Products</h3>
        <div class="products-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card" data-id="<?= $p['id'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= $p['price'] ?>" data-stock="<?= $p['stock'] ?>">
                    <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="product-price">₱<?= number_format($p['price'], 2) ?></div>
                    <div class="product-stock">Stock: <?= $p['stock'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="cart-panel">
        <div class="cart-header">
            <h3><i class="fas fa-shopping-cart"></i> Current Order</h3>
            <span class="cart-badge" id="cart-count">0 items</span>
        </div>

        <div class="cart-items">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="cart-body">
                    <tr>
                        <td colspan="5" class="empty-cart">No items added. Click products to add.</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="subtotal-row">
                        <td colspan="3" class="text-right">Subtotal:
                        <td colspan="2" class="amount-cell" id="cart-subtotal">₱0.00</td>
                    </tr>
                    <tr id="discount-row" style="display: none;">
                        <td colspan="3" class="text-right">Discount:
                        <td colspan="2" class="discount-cell" id="discount-amount">-₱0.00</td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="3" class="text-right">Total:
                        <td colspan="2" class="total-cell" id="cart-total">₱0.00</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="cart-actions">
            <div class="customer-section">
                <div class="section-title">Customer Information</div>
                <input type="text" id="customer_name" placeholder="Full Name" class="customer-input">
                <input type="tel" id="contact_number" placeholder="Contact Number" class="customer-input">
            </div>

            <div class="discount-section">
                <div class="section-title">Discount</div>
                <select id="discount_type" class="discount-select">
                    <option value="none">No Discount</option>
                    <option value="percentage">Percentage (%)</option>
                    <option value="fixed">Fixed Amount (₱)</option>
                </select>
                <div id="discount_value_div" style="display: none;">
                    <input type="number" id="discount_value" step="0.01" placeholder="Enter discount value" class="discount-input">
                </div>
            </div>

            <div class="payment-section">
                <div class="section-title">Payment</div>
                <div class="payment-row">
                    <span class="payment-label">Amount Tendered:</span>
                    <input type="number" id="amount_tendered" placeholder="0.00" step="0.01" class="payment-input">
                </div>
                <div class="change-row">
                    <span class="change-label">Change:</span>
                    <strong class="change-amount" id="change_due">₱0.00</strong>
                </div>
            </div>

            <button id="checkoutBtn" class="checkout-btn">
                Complete Order
            </button>
        </div>
    </div>
</div>

<script>
    let cart = [];
    let currentSubtotal = 0;
    let currentDiscount = 0;
    let currentTotal = 0;

    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', () => {
            const id = card.dataset.id;
            const name = card.dataset.name;
            const price = parseFloat(card.dataset.price);
            const stock = parseInt(card.dataset.stock);

            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty < stock) {
                    existing.qty++;
                } else {
                    alert('Not enough stock!');
                }
            } else {
                cart.push({
                    id,
                    name,
                    price,
                    qty: 1,
                    stock
                });
            }
            updateCart();
        });
    });

    const discountType = document.getElementById('discount_type');
    const discountValueDiv = document.getElementById('discount_value_div');
    const discountValue = document.getElementById('discount_value');

    discountType.addEventListener('change', function() {
        if (this.value !== 'none') {
            discountValueDiv.style.display = 'block';
        } else {
            discountValueDiv.style.display = 'none';
            discountValue.value = '';
        }
        calculateDiscount();
    });

    discountValue.addEventListener('input', calculateDiscount);

    function calculateDiscount() {
        const subtotal = currentSubtotal;
        const type = discountType.value;
        const value = parseFloat(discountValue.value) || 0;

        if (type === 'percentage') {
            currentDiscount = subtotal * (value / 100);
        } else if (type === 'fixed') {
            currentDiscount = value;
        } else {
            currentDiscount = 0;
        }

        if (currentDiscount > subtotal) currentDiscount = subtotal;
        currentTotal = subtotal - currentDiscount;

        if (currentDiscount > 0) {
            document.getElementById('discount-row').style.display = 'table-row';
            document.getElementById('discount-amount').textContent = `-₱${currentDiscount.toFixed(2)}`;
        } else {
            document.getElementById('discount-row').style.display = 'none';
        }
        document.getElementById('cart-total').textContent = `₱${currentTotal.toFixed(2)}`;
        calculateChange();
    }

    function updateCart() {
        const cartBody = document.getElementById('cart-body');
        currentSubtotal = 0;

        if (cart.length === 0) {
            cartBody.innerHTML = '<tr><td colspan="5" class="empty-cart">No items added. Click products to add.</td></tr>';
            document.getElementById('cart-subtotal').textContent = '₱0.00';
            document.getElementById('cart-total').textContent = '₱0.00';
            document.getElementById('discount-row').style.display = 'none';
            document.getElementById('cart-count').textContent = '0 items';
            currentSubtotal = 0;
            currentTotal = 0;
            calculateChange();
            return;
        }

        cartBody.innerHTML = '';
        cart.forEach((item, index) => {
            const subtotal = item.price * item.qty;
            currentSubtotal += subtotal;
            cartBody.innerHTML += `
                <tr>
                    <td>${item.name}</td>
                    <td>₱${item.price.toFixed(2)}</td>
                    <td>
                        <div class="qty-control">
                            <button class="qty-btn" onclick="changeQty(${index}, -1)">−</button>
                            <span class="qty-value">${item.qty}</span>
                            <button class="qty-btn" onclick="changeQty(${index}, 1)">+</button>
                        </div>
                    </td>
                    <td>₱${subtotal.toFixed(2)}</td>
                    <td><button class="remove-btn" onclick="removeItem(${index})">✖</button></td>
                </tr>
            `;
        });
        document.getElementById('cart-subtotal').textContent = `₱${currentSubtotal.toFixed(2)}`;
        document.getElementById('cart-count').textContent = `${cart.length} items`;
        calculateDiscount();
    }

    function changeQty(index, delta) {
        const newQty = cart[index].qty + delta;
        if (newQty < 1) {
            cart.splice(index, 1);
        } else if (newQty <= cart[index].stock) {
            cart[index].qty = newQty;
        } else {
            alert('Not enough stock!');
        }
        updateCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        updateCart();
    }

    function calculateChange() {
        const tendered = parseFloat(document.getElementById('amount_tendered').value) || 0;
        const change = tendered - currentTotal;
        document.getElementById('change_due').textContent = `₱${change >= 0 ? change.toFixed(2) : '0.00'}`;
    }

    document.getElementById('amount_tendered').addEventListener('input', calculateChange);

    document.getElementById('checkoutBtn').addEventListener('click', async () => {
        const customer = document.getElementById('customer_name').value.trim();
        const contact = document.getElementById('contact_number').value.trim();
        const tendered = parseFloat(document.getElementById('amount_tendered').value) || 0;

        if (!customer) {
            alert('Please enter customer name');
            document.getElementById('customer_name').focus();
            return;
        }
        if (cart.length === 0) {
            alert('Cart is empty');
            return;
        }
        if (tendered < currentTotal) {
            alert('Insufficient payment');
            return;
        }

        const btn = document.getElementById('checkoutBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        try {
            const res = await fetch('/lizas-bakeshop/actions/pos/place-order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    customer_name: customer,
                    contact_number: contact,
                    items: cart,
                    total: currentTotal,
                    tendered: tendered,
                    change: tendered - currentTotal
                })
            });

            const data = await res.json();

            if (data.success) {
                alert('Order placed successfully!');
                cart = [];
                updateCart();
                document.getElementById('customer_name').value = '';
                document.getElementById('contact_number').value = '';
                document.getElementById('amount_tendered').value = '';
                document.getElementById('discount_type').value = 'none';
                document.getElementById('discount_value').value = '';
                document.getElementById('discount_value_div').style.display = 'none';
                location.reload();
            } else {
                alert('Error: ' + data.error);
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> Complete Order';
            }
        } catch (error) {
            alert('Network error. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check"></i> Complete Order';
        }
    });
</script>

<style>
    .pos-container {
        display: flex;
        gap: 20px;
        min-height: 70vh;
    }

    .products-panel {
        flex: 2;
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }

    .products-panel h3 {
        color: #1e293b;
        font-size: 1.1rem;
        margin-bottom: 15px;
    }

    .products-panel h3 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 15px;
        margin-top: 15px;
        max-height: 500px;
        overflow-y: auto;
    }

    .product-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .product-card:hover {
        background: #d4a373;
        color: white;
        transform: translateY(-2px);
        border-color: #d4a373;
    }

    .product-card:hover .product-name,
    .product-card:hover .product-price,
    .product-card:hover .product-stock {
        color: white;
    }

    .product-card:hover .product-stock {
        color: rgba(255, 255, 255, 0.8);
    }

    .product-name {
        font-weight: 600;
        font-size: 0.9rem;
        color: #1e293b;
    }

    .product-price {
        font-size: 1rem;
        font-weight: bold;
        margin-top: 5px;
        color: #10b981;
    }

    .product-stock {
        font-size: 0.7rem;
        color: #64748b;
        margin-top: 5px;
    }

    .cart-panel {
        flex: 1.5;
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e2e8f0;
    }

    .cart-panel h3 {
        color: #1e293b;
        font-size: 1.1rem;
        margin-bottom: 15px;
    }

    .cart-panel h3 i {
        color: #d4a373;
        margin-right: 8px;
    }

    .cart-table {
        width: 100%;
        font-size: 0.85rem;
        border-collapse: collapse;
    }

    .cart-table th,
    .cart-table td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .cart-table th {
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
    }

    .qty-btn {
        background: transparent;
        border: none;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        padding: 4px 8px;
        margin: 0 4px;
        color: #d4a373;
        transition: all 0.2s;
    }

    .qty-btn:hover {
        color: #b88b5a;
    }

    .remove-btn {
        background: none;
        border: none;
        color: #ef4444;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .remove-btn:hover {
        color: #dc2626;
    }

    .total-row {
        background: #f8fafc;
        font-weight: bold;
    }

    .total-row td {
        color: #1e293b;
    }

    .text-right {
        text-align: right;
    }

    .cart-total-amount {
        font-size: 1.1rem;
        font-weight: 700;
        color: #10b981;
    }

    .customer-input {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .customer-input:focus {
        outline: none;
        border-color: #d4a373;
        box-shadow: 0 0 0 3px rgba(212, 163, 115, 0.1);
    }

    .discount-section {
        margin: 15px 0;
        padding: 12px;
        background: #f8fafc;
        border-radius: 10px;
    }

    .discount-section .section-title {
        font-size: 0.8rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .discount-select,
    .discount-input {
        width: 100%;
        padding: 8px 12px;
        margin-top: 5px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
    }

    .discount-select:focus,
    .discount-input:focus {
        outline: none;
        border-color: #d4a373;
    }

    .payment-section .section-title {
        font-size: 0.8rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .payment-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.9rem;
    }

    .payment-input:focus {
        outline: none;
        border-color: #d4a373;
    }

    .checkout-btn {
        width: 100%;
        background: #d4a373;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        margin-top: 15px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .checkout-btn:hover {
        background: #b88b5a;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 163, 115, 0.3);
    }

    .empty-cart {
        text-align: center;
        padding: 30px;
        color: #94a3b8;
    }

    .empty-cart i {
        font-size: 40px;
        margin-bottom: 10px;
        opacity: 0.5;
    }

    .change-amount {
        color: #10b981;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .pos-container {
            flex-direction: column;
        }
    }
</style>
<?php require_once '../includes/footer.php'; ?>