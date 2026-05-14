import './bootstrap';
import { createApp } from 'vue';
import axios from 'axios';

// Set up API base URL
axios.defaults.baseURL = '/api';
axios.defaults.headers.common['Accept'] = 'application/json';

// Add token to requests if available
const token = localStorage.getItem('auth_token');
if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
}

// Global error handler
axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            localStorage.removeItem('auth_token');
            window.location.href = '/login';
        }
        return Promise.reject(error);
    }
);

// Global properties
const app = createApp({});
app.config.globalProperties.$axios = axios;
app.config.globalProperties.$apiUrl = '/api';

// Register components
app.component('ProductCard', () => import('./components/ProductCard.vue'));
app.component('ProductGrid', () => import('./components/ProductGrid.vue'));
app.component('OrderCard', () => import('./components/OrderCard.vue'));
app.component('ReviewForm', () => import('./components/ReviewForm.vue'));
app.component('SellerCard', () => import('./components/SellerCard.vue'));
app.component('ShoppingCart', () => import('./components/ShoppingCart.vue'));

app.mount('#app');
