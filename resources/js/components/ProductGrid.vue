<template>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <product-card
      v-for="product in products"
      :key="product.id"
      :product="product"
      @add-to-cart="handleAddToCart"
    />
  </div>
  <div v-if="loading" class="text-center py-8">
    <p>Loading...</p>
  </div>
  <div v-if="!loading && products.length === 0" class="text-center py-8">
    <p class="text-gray-600">No products found</p>
  </div>
</template>

<script>
export default {
  name: 'ProductGrid',
  data() {
    return {
      products: [],
      loading: true,
    };
  },
  methods: {
    async fetchProducts() {
      try {
        this.loading = true;
        const response = await this.$axios.get('/products');
        this.products = response.data.data;
      } catch (error) {
        console.error('Failed to fetch products:', error);
      } finally {
        this.loading = false;
      }
    },
    handleAddToCart(product) {
      const cart = JSON.parse(localStorage.getItem('cart') || '[]');
      const existing = cart.find(item => item.id === product.id);
      
      if (existing) {
        existing.quantity += 1;
      } else {
        cart.push({ ...product, quantity: 1 });
      }
      
      localStorage.setItem('cart', JSON.stringify(cart));
      this.$emit('cart-updated');
    },
  },
  mounted() {
    this.fetchProducts();
  },
};
</script>
