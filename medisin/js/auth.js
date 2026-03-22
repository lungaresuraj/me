// Authentication Manager
class AuthManager {
    static async login() {
        const username = document.getElementById('username')?.value;
        const password = document.getElementById('password')?.value;
        const role = document.getElementById('role')?.value;
        
        if (!username || !password) {
            this.showMessage('Please enter username and password', 'error');
            return;
        }
        
        const result = await API.login(username, password, role);
        
        if (result.success) {
            localStorage.setItem('userRole', result.role);
            localStorage.setItem('userName', result.name);
            
            if (result.role === 'admin') {
                window.location.href = 'admin-dashboard.html';
            } else {
                window.location.href = 'staff-dashboard.html';
            }
        } else {
            this.showMessage(result.message, 'error');
        }
    }
    
    static async logout() {
        await API.logout();
        localStorage.clear();
        window.location.href = 'login.html';
    }
    
    static async checkAuth() {
        const result = await API.checkAuth();
        
        if (!result.logged_in) {
            window.location.href = 'login.html';
            return false;
        }
        
        // Update UI with user info
        document.querySelectorAll('.user-name').forEach(el => {
            el.textContent = result.name;
        });
        
        return true;
    }
    
    static showMessage(message, type) {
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
}

// Auto-check auth on protected pages
if (window.location.pathname.includes('dashboard.html') || window.location.pathname.includes('about.html')) {
    AuthManager.checkAuth();
}