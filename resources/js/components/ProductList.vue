<template>
  <v-container class="mt-10" max-width="1200px">

    <!-- Empty State -->
    <v-alert
      v-if="products.length === 0"
      type="info"
      variant="tonal"
      icon="mdi-package-variant"
    >
      No products received yet...
    </v-alert>

    <!-- Vuetify Grid -->
    <v-row v-else dense>

      <v-col
        v-for="(product, index) in products"
        :key="index"
        cols="12"
        sm="6"
        md="4"
        lg="3"
      >
        <v-card elevation="4" rounded="lg" class="product-card">

          <v-card-title class="text-subtitle-1 font-weight-medium">
            🛍 {{ product.title }}
          </v-card-title>

          <v-divider />

          <v-card-text class="text-body-2">

            <div class="info-row">
              <strong>ID:</strong> {{ product.id }}
            </div>

            <div class="info-row">
              <strong>Vendor:</strong> {{ product.vendor }}
            </div>

            <div class="info-row">
              <strong>Status:</strong>
              <v-chip
                size="x-small"
                color="green"
                v-if="product.status === 'active'"
                class="ml-1"
              >
                {{ product.status }}
              </v-chip>
              <span v-else>{{ product.status }}</span>
            </div>

            <div class="info-row">
              <strong>Created:</strong> {{ product.created_at }}
            </div>

            <!-- Variants -->
            <div
              v-if="product.variants?.length"
              class="variant-box"
            >
              <div class="variant-title">Variants</div>

              <div
                v-for="(variant, vIndex) in product.variants"
                :key="vIndex"
                class="variant-item"
              >
                ₹{{ variant.price }} · {{ variant.inventory_policy }}
              </div>
            </div>

          </v-card-text>

        </v-card>
      </v-col>

    </v-row>
  </v-container>
</template>

<script>
export default {
  name: "ProductEventListener",

  data() {
    return {
      products: [],
    };
  },

  mounted() {
    const channelName = `shop.${window.shopId}`;

    window.Echo.private(channelName)
      .listen('.product.created', (event) => {
        const exists = this.products.find(p => p.id === event.product.id);
        if (!exists) {
          this.products.unshift(event.product);
        }

      });
  }
}
</script>

<style scoped>
.product-card {
  height: 100%;
}

.info-row {
  margin-bottom: 6px;
}

.variant-box {
  margin-top: 10px;
  padding: 6px;
  background: #f7f7f7;
  border-radius: 6px;
}

.variant-title {
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 4px;
}

.variant-item {
  font-size: 13px;
  color: #555;
}

pre {
  font-size: 11px;
  background: #f5f5f5;
  padding: 8px;
  border-radius: 4px;
  overflow: auto;
}

strong {
  font-weight: 600;
}
</style>
