// Load Dashboard Statistics
async function loadStats() {
    const result = await API.getStats();
    
    if (result.success) {
        const stats = result.stats;
        document.getElementById('total-products').textContent = stats.total_products;
        document.getElementById('low-stock').textContent = stats.low_stock;
        document.getElementById('total-sales').textContent = `₹${stats.total_sales_today.toFixed(2)}`;
        document.getElementById('total-orders').textContent = stats.total_orders_today;
    }
}

// Load Products
async function loadProducts() {
    const result = await API.getProducts();
    
    if (result.success) {
        const tbody = document.getElementById('products-table-body');
        if (tbody) {
            tbody.innerHTML = '';
            const isAdmin = localStorage.getItem('userRole') === 'admin';
            
            result.products.forEach(product => {
                const stockClass = product.stock < 20 ? 'badge-warning' : 'badge-success';
                const row = `
                    <tr>
                        <td>${product.id}</td>
                        <td><strong>${escapeHtml(product.name)}</strong></td>
                        <td>${escapeHtml(product.category || '-')}</td>
                        <td>₹${parseFloat(product.price).toFixed(2)}</td>
                        <td><span class="badge ${stockClass}">${product.stock}</span></td>
                        <td>${escapeHtml(product.description || '-').substring(0, 50)}</td>
                        ${isAdmin ? `
                        <td>
                            <button onclick="deleteProduct(${product.id})" class="btn-sm btn-danger">Delete</button>
                        </td>
                        ` : ''}
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }
    }
}

// Load Orders
async function loadOrders() {
    const result = await API.getOrders();
    
    if (result.success) {
        const tbody = document.getElementById('orders-table-body');
        if (tbody) {
            tbody.innerHTML = '';
            
            result.orders.forEach(order => {
                const row = `
                    <tr>
                        <td>${order.id}</td>
                        <td>${escapeHtml(order.product_name)}</td>
                        <td>${order.quantity}</td>
                        <td>₹${parseFloat(order.total_price).toFixed(2)}</td>
                        <td>${escapeHtml(order.sold_by)}</td>
                        <td>${new Date(order.sale_date).toLocaleString()}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }
    }
}

// Load Products for Sale Dropdown
async function loadSaleProducts() {
    const result = await API.getProducts();
    if (result.success) {
        const select = document.getElementById('sale-product');
        if (select) {
            select.innerHTML = '<option value="">Select Product</option>';
            result.products.forEach(product => {
                if (product.stock > 0) {
                    select.innerHTML += `<option value="${product.id}" data-price="${product.price}" data-stock="${product.stock}">
                        ${escapeHtml(product.name)} - ₹${product.price} (Stock: ${product.stock})
                    </option>`;
                }
            });
        }
    }
}

// Add Product (Admin Only)
async function addProduct() {
    const product = {
        name: document.getElementById('product-name').value,
        category: document.getElementById('product-category').value,
        price: parseFloat(document.getElementById('product-price').value),
        stock: parseInt(document.getElementById('product-stock').value),
        description: document.getElementById('product-desc').value
    };
    
    if (!product.name || !product.price || !product.stock) {
        showMessage('Please fill all required fields', 'error');
        return;
    }
    
    const result = await API.addProduct(product);
    
    if (result.success) {
        showMessage('Product added successfully!', 'success');
        closeModal('add-product-modal');
        loadProducts();
        loadStats();
        document.getElementById('add-product-form')?.reset();
    } else {
        showMessage(result.message, 'error');
    }
}

// Delete Product (Admin Only)
async function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        const result = await API.deleteProduct(id);
        
        if (result.success) {
            showMessage('Product deleted successfully', 'success');
            loadProducts();
            loadStats();
        } else {
            showMessage(result.message, 'error');
        }
    }
}

// Sell Product
async function sellProduct() {
    const productSelect = document.getElementById('sale-product');
    const productId = productSelect.value;
    const quantity = parseInt(document.getElementById('sale-quantity')?.value);
    
    if (!productId || !quantity || quantity < 1) {
        showMessage('Please select a product and enter valid quantity', 'error');
        return;
    }
    
    const sale = {
        product_id: productId,
        quantity: quantity,
        customer_name: document.getElementById('customer-name')?.value || '',
        customer_phone: document.getElementById('customer-phone')?.value || ''
    };
    
    const result = await API.createSale(sale);
    
    if (result.success) {
        showMessage(`Sale recorded! Total: ₹${result.total.toFixed(2)}`, 'success');
        document.getElementById('sale-form')?.reset();
        loadProducts();
        loadOrders();
        loadStats();
        loadSaleProducts();
    } else {
        showMessage(result.message, 'error');
    }
}

// Utility Functions
function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    if (messageDiv) {
        messageDiv.textContent = message;
        messageDiv.className = `alert alert-${type}`;
        messageDiv.style.display = 'block';
        setTimeout(() => {
            messageDiv.style.display = 'none';
        }, 3000);
    } else {
        alert(message);
    }
}

function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Initialize Dashboard
if (window.location.pathname.includes('dashboard.html')) {
    document.addEventListener('DOMContentLoaded', () => {
        loadStats();
        loadProducts();
        loadOrders();
        loadSaleProducts();
    });
}