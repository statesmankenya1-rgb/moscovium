<template>
  <div class="bg-white rounded-lg shadow p-4 mb-4">
    <div class="flex justify-between items-start mb-3">
      <div>
        <p class="font-semibold text-gray-800">Order #{{ order.order_number }}</p>
        <p class="text-sm text-gray-600">{{ formatDate(order.created_at) }}</p>
      </div>
      <span :class="statusBadge" class="px-3 py-1 rounded-full text-sm font-semibold">
        {{ order.status.toUpperCase() }}
      </span>
    </div>

    <div class="border-t pt-3">
      <p class="text-sm text-gray-700 mb-2">
        <strong>Items:</strong> {{ order.items?.length || 0 }} products
      </p>
      <p class="text-lg font-bold text-primary mb-3">
        Total: ${{ order.total_amount }}
      </p>
      <div class="flex gap-2">
        <button @click="viewDetails" class="flex-1 bg-primary text-white py-2 rounded hover:bg-primary-dark">
          View Details
        </button>
        <button v-if="canCancel" @click="cancelOrder" class="flex-1 bg-red-500 text-white py-2 rounded hover:bg-red-600">
          Cancel
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'OrderCard',
  props: {
    order: {
      type: Object,
      required: true,
    },
  },
  computed: {
    statusBadge() {
      const badges = {
        pending: 'bg-yellow-100 text-yellow-800',
        paid: 'bg-blue-100 text-blue-800',
        processing: 'bg-blue-100 text-blue-800',
        shipped: 'bg-purple-100 text-purple-800',
        delivered: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800',
      };
      return badges[this.order.status] || badges.pending;
    },
    canCancel() {
      return ['pending', 'processing'].includes(this.order.status);
    },
  },
  methods: {
    formatDate(date) {
      return new Date(date).toLocaleDateString();
    },
    viewDetails() {
      this.$router.push(`/order/${this.order.id}`);
    },
    async cancelOrder() {
      if (confirm('Are you sure you want to cancel this order?')) {
        try {
          await this.$axios.post(`/orders/${this.order.id}/cancel`);
          this.$emit('order-cancelled');
        } catch (error) {
          alert('Failed to cancel order');
        }
      }
    },
  },
};
</script>
