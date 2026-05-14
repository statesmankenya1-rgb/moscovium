<template>
  <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition cursor-pointer">
    <div class="flex items-start justify-between mb-3">
      <div>
        <h3 class="font-bold text-lg">{{ seller.shop_name }}</h3>
        <p class="text-sm text-gray-600">{{ seller.user?.country }}</p>
      </div>
      <div class="text-right">
        <div class="flex text-yellow-400 justify-end">
          <span v-for="i in 5" :key="i">★</span>
        </div>
        <p class="text-sm font-semibold">{{ seller.rating }}</p>
      </div>
    </div>

    <p class="text-sm text-gray-700 mb-3 line-clamp-2">{{ seller.shop_description }}</p>

    <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
      <div>
        <p class="text-gray-600">Products</p>
        <p class="font-bold">{{ seller.products_count || 0 }}</p>
      </div>
      <div>
        <p class="text-gray-600">Sales</p>
        <p class="font-bold">{{ seller.total_sales || 0 }}</p>
      </div>
    </div>

    <button @click="visitShop" class="w-full bg-primary text-white py-2 rounded hover:bg-primary-dark font-semibold">
      Visit Shop
    </button>
  </div>
</template>

<script>
export default {
  name: 'SellerCard',
  props: {
    seller: {
      type: Object,
      required: true,
    },
  },
  methods: {
    visitShop() {
      this.$router.push(`/shop/${this.seller.shop_slug}`);
    },
  },
};
</script>
