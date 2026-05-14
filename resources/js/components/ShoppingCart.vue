<template>
  <div class="bg-white rounded-lg shadow p-4">
    <h3 class="text-lg font-bold mb-4">Shopping Cart ({{ items.length }})</h3>
    
    <div v-if="items.length === 0" class="text-center py-8 text-gray-600">
      Your cart is empty
    </div>

    <div v-else>
      <div v-for="item in items" :key="item.id" class="border-b pb-4 mb-4 flex justify-between items-center">
        <div class="flex-1">
          <p class="font-semibold">{{ item.name }}</p>
          <p class="text-sm text-gray-600">${{ item.price }} x {{ item.quantity }}</p>
        </div>
        <div class="flex items-center gap-2">
          <button @click="decreaseQty(item.id)" class="px-2 py-1 bg-gray-200 rounded">-</button>
          <span>{{ item.quantity }}</span>
          <button @click="increaseQty(item.id)" class="px-2 py-1 bg-gray-200 rounded">+</button>
          <button @click="removeItem(item.id)" class="ml-2 text-red-500 hover:text-red-700">×</button>
        </div>
      </div>

      <div class="border-t pt-4">
        <p class="text-lg font-bold text-right mb-4">
          Total: ${{ total.toFixed(2) }}
        </p>
        <button @click="checkout" class="w-full bg-primary text-white py-3 rounded font-bold hover:bg-primary-dark">
          Proceed to Checkout
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ShoppingCart',
  data() {
    return {
      items: [],
    };
  },
  computed: {
    total() {
      return this.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    },
  },
  methods: {
    loadCart() {
      this.items = JSON.parse(localStorage.getItem('cart') || '[]');
    },
    saveCart() {
      localStorage.setItem('cart', JSON.stringify(this.items));
    },
    increaseQty(itemId) {
      const item = this.items.find(i => i.id === itemId);
      if (item) item.quantity += 1;
      this.saveCart();
    },
    decreaseQty(itemId) {
      const item = this.items.find(i => i.id === itemId);
      if (item && item.quantity > 1) item.quantity -= 1;
      this.saveCart();
    },
    removeItem(itemId) {
      this.items = this.items.filter(i => i.id !== itemId);
      this.saveCart();
    },
    checkout() {
      this.$router.push('/checkout');
    },
  },
  mounted() {
    this.loadCart();
  },
};
</script>
