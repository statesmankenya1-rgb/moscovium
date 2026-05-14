<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
    <div class="aspect-square bg-gray-200 overflow-hidden">
      <img :src="product.images?.[0] || '/placeholder.png'" :alt="product.name" class="w-full h-full object-cover">
    </div>
    <div class="p-4">
      <p class="text-sm text-gray-600">{{ product.category?.name }}</p>
      <h3 class="text-lg font-semibold text-gray-800 truncate">{{ product.name }}</h3>
      
      <div class="flex items-center gap-2 my-2">
        <div class="flex text-yellow-400">
          <span v-for="i in 5" :key="i" class="text-sm">★</span>
        </div>
        <span class="text-sm text-gray-600">({{ product.total_reviews }})</span>
      </div>

      <div class="flex justify-between items-center mb-3">
        <div>
          <p class="text-lg font-bold text-primary">${{ product.price }}</p>
          <p v-if="product.original_price" class="text-sm text-gray-500 line-through">${{ product.original_price }}</p>
        </div>
        <span v-if="product.discount_percentage" class="bg-red-500 text-white px-2 py-1 rounded text-xs">
          -{{ product.discount_percentage }}%
        </span>
      </div>

      <div class="flex gap-2">
        <router-link :to="`/product/${product.slug}`" class="flex-1 bg-primary text-white py-2 rounded text-center hover:bg-primary-dark">
          View
        </router-link>
        <button @click="addToCart" class="flex-1 bg-gray-200 text-gray-800 py-2 rounded hover:bg-gray-300">
          Cart
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProductCard',
  props: {
    product: {
      type: Object,
      required: true,
    },
  },
  methods: {
    addToCart() {
      this.$emit('add-to-cart', this.product);
      alert('Added to cart!');
    },
  },
};
</script>

<style scoped>
.primary {
  @apply bg-indigo-600 hover:bg-indigo-700;
}
</style>
