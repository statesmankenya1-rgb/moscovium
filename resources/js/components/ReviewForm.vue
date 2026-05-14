<template>
  <div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Write a Review</h2>
    
    <form @submit.prevent="submitReview">
      <div class="mb-4">
        <label class="block text-sm font-semibold mb-2">Rating</label>
        <div class="flex gap-2">
          <button
            v-for="i in 5"
            :key="i"
            type="button"
            @click="form.rating = i"
            :class="i <= form.rating ? 'text-yellow-400' : 'text-gray-300'"
            class="text-3xl hover:text-yellow-400"
          >
            ★
          </button>
        </div>
      </div>

      <div class="mb-4">
        <label class="block text-sm font-semibold mb-2">Title</label>
        <input
          v-model="form.title"
          type="text"
          class="w-full border rounded px-3 py-2"
          placeholder="Summary of your review"
        />
      </div>

      <div class="mb-4">
        <label class="block text-sm font-semibold mb-2">Comment</label>
        <textarea
          v-model="form.comment"
          class="w-full border rounded px-3 py-2 h-32"
          placeholder="Share your experience..."
        ></textarea>
      </div>

      <button
        type="submit"
        :disabled="loading"
        class="w-full bg-primary text-white py-2 rounded font-semibold hover:bg-primary-dark disabled:opacity-50"
      >
        {{ loading ? 'Submitting...' : 'Submit Review' }}
      </button>
    </form>
  </div>
</template>

<script>
export default {
  name: 'ReviewForm',
  props: {
    productId: {
      type: Number,
      required: true,
    },
    orderId: {
      type: Number,
      required: true,
    },
  },
  data() {
    return {
      form: {
        rating: 5,
        title: '',
        comment: '',
      },
      loading: false,
    };
  },
  methods: {
    async submitReview() {
      try {
        this.loading = true;
        await this.$axios.post('/reviews', {
          product_id: this.productId,
          order_id: this.orderId,
          ...this.form,
        });
        this.$emit('review-submitted');
        this.form = { rating: 5, title: '', comment: '' };
      } catch (error) {
        alert('Failed to submit review');
      } finally {
        this.loading = false;
      }
    },
  },
};
</script>
