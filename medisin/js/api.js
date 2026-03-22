// API Service
const API = {
    baseUrl: './',
    
    async request(endpoint, method = 'GET', data = null) {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            }
        };
        
        if (data && (method === 'POST' || method === 'PUT')) {
            options.body = JSON.stringify(data);
        }
        
        try {
            const response = await fetch(`${this.baseUrl}${endpoint}`, options);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return await response.json();
        } catch (error) {
            console.error('API Error:', error);
            return { success: false, message: 'Network error. Please check your connection.' };
        }
    },
    
    // Authentication
    login(username, password, role) {
        return this.request('auth.php?action=login', 'POST', { username, password, role });
    },
    
    logout() {
        return this.request('auth.php?action=logout', 'GET');
    },
    
    checkAuth() {
        return this.request('auth.php?action=check', 'GET');
    },
    
    // Products
    getProducts() {
        return this.request('products.php', 'GET');
    },
    
    getProduct(id) {
        return this.request(`products.php?id=${id}`, 'GET');
    },
    
    addProduct(product) {
        return this.request('products.php', 'POST', product);
    },
    
    updateProduct(product) {
        return this.request('products.php', 'PUT', product);
    },
    
    deleteProduct(id) {
        return this.request(`products.php?id=${id}`, 'DELETE');
    },
    
    // Orders
    getOrders() {
        return this.request('orders.php', 'GET');
    },
    
    createSale(sale) {
        return this.request('orders.php', 'POST', sale);
    },
    
    // Dashboard Stats
    getStats() {
        return this.request('dashboard-data.php', 'GET');
    }
};