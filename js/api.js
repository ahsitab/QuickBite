// API Utility Functions for QuickBite
const API_BASE_URL = 'http://localhost/Quickbite/backend/';

class QuickBiteAPI {
    constructor() {
        this.baseURL = API_BASE_URL;
        this.authToken = localStorage.getItem('authToken');
    }

    // Generic API request method
    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        const config = {
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        };

        // Add auth token if available
        if (this.authToken) {
            config.headers['Authorization'] = `Bearer ${this.authToken}`;
        }

        try {
            const response = await fetch(url, config);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            
            if (!data.success) {
                throw new Error(data.message || 'API request failed');
            }

            return data;
        } catch (error) {
            console.error('API Request failed:', error);
            throw error;
        }
    }

    // Auth endpoints
    async login(username, password, userType) {
        const response = await this.request('auth', {
            method: 'POST',
            body: JSON.stringify({
                action: 'login',
                username,
                password,
                user_type: userType
            })
        });
        
        if (response.success && response.data.user) {
            this.authToken = response.data.token || Date.now().toString();
            localStorage.setItem('authToken', this.authToken);
            localStorage.setItem('currentUser', JSON.stringify(response.data.user));
        }
        
        return response;
    }

    async register(userData) {
        const response = await this.request('auth', {
            method: 'POST',
            body: JSON.stringify({
                action: 'register',
                ...userData
            })
        });
        return response;
    }

    async logout() {
        const response = await this.request('auth', {
            method: 'POST',
            body: JSON.stringify({ action: 'logout' })
        });
        
        this.authToken = null;
        localStorage.removeItem('authToken');
        localStorage.removeItem('currentUser');
        
        return response;
    }

    async getCurrentUser() {
        const response = await this.request('auth', {
            method: 'GET',
            params: { action: 'current' }
        });
        return response;
    }

    // User endpoints
    async getUsers() {
        return await this.request('users');
    }

    async getUserById(id) {
        return await this.request('users', {
            params: { id }
        });
    }

    async updateUser(id, userData) {
        return await this.request('users', {
            method: 'PUT',
            body: JSON.stringify({ id, ...userData })
        });
    }

    // Restaurant endpoints
    async getRestaurants() {
        return await this.request('restaurants');
    }

    async getRestaurantById(id) {
        return await this.request('restaurants', {
            params: { id }
        });
    }

    async createRestaurant(restaurantData) {
        return await this.request('restaurants', {
            method: 'POST',
            body: JSON.stringify(restaurantData)
        });
    }

    async getRestaurantsByOwner(ownerId) {
        return await this.request('restaurants', {
            params: { owner_id: ownerId }
        });
    }

    // Menu endpoints
    async getMenuItems(restaurantId = null) {
        const params = restaurantId ? { restaurant_id: restaurantId } : {};
        return await this.request('menu', {
            params
        });
    }

    async getMenuItemById(id) {
        return await this.request('menu', {
            params: { id }
        });
    }

    async createMenuItem(menuItemData) {
        return await this.request('menu', {
            method: 'POST',
            body: JSON.stringify(menuItemData)
        });
    }

    async updateMenuItem(id, menuItemData) {
        return await this.request('menu', {
            method: 'PUT',
            body: JSON.stringify({ id, ...menuItemData })
        });
    }

    async deleteMenuItem(id) {
        return await this.request('menu', {
            method: 'DELETE',
            body: JSON.stringify({ id })
        });
    }

    // Order endpoints
    async getOrders() {
        return await this.request('orders');
    }

    async getOrderById(id) {
        return await this.request('orders', {
            params: { id }
        });
    }

    async createOrder(orderData) {
        return await this.request('orders', {
            method: 'POST',
            body: JSON.stringify(orderData)
        });
    }

    async updateOrderStatus(id, status) {
        return await this.request('orders', {
            method: 'PUT',
            body: JSON.stringify({ id, status })
        });
    }

    async getOrdersByUser(userId) {
        return await this.request('orders', {
            params: { user_id: userId }
        });
    }

    async getOrdersByRestaurant(restaurantId) {
        return await this.request('orders', {
            params: { restaurant_id: restaurantId }
        });
    }

    async getOrdersByStatus(status) {
        return await this.request('orders', {
            params: { status }
        });
    }

    // Review endpoints
    async getReviews(restaurantId = null) {
        const params = restaurantId ? { restaurant_id: restaurantId } : {};
        return await this.request('reviews', {
            params
        });
    }

    async createReview(reviewData) {
        return await this.request('reviews', {
            method: 'POST',
            body: JSON.stringify(reviewData)
        });
    }

    // Notification endpoints
    async getNotifications(userId = null) {
        const params = userId ? { user_id: userId } : {};
        return await this.request('notifications', {
            params
        });
    }

    async markNotificationAsRead(id) {
        return await this.request('notifications', {
            method: 'PUT',
            body: JSON.stringify({ id, is_read: true })
        });
    }

    // Utility methods
    setAuthToken(token) {
        this.authToken = token;
        localStorage.setItem('authToken', token);
    }

    getAuthToken() {
        return this.authToken;
    }

    isAuthenticated() {
        return !!this.authToken;
    }
}

// Global API instance
const api = new QuickBiteAPI();

// Helper function for form data conversion
function formDataToObject(formData) {
    const object = {};
    formData.forEach((value, key) => {
        object[key] = value;
    });
    return object;
}

// Error handling utility
function handleApiError(error, defaultMessage = 'An error occurred') {
    console.error('API Error:', error);
    const message = error.message || defaultMessage;
    showToast(message, 'error');
    return { success: false, message };
}

// Loading state management
function setLoading(element, isLoading) {
    if (isLoading) {
        element.disabled = true;
        element.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    } else {
        element.disabled = false;
        element.innerHTML = element.getAttribute('data-original-text') || element.textContent;
    }
}
