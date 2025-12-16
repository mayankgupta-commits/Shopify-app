<template>
  <v-app>
    <v-main class="bg-grey-lighten-4">

      <!--  Dashboard Card -->
      <v-container class="py-10" max-width="900px">
        <v-card
          class="pa-8 mb-12 dashboard-card"
          rounded="xl"
        >

          <v-card-title class="dashboard-title">
            <v-icon size="32" color="primary" class="mr-2">
              mdi-store
            </v-icon>
            Shop Dashboard
          </v-card-title>

          <v-divider class="my-6" />

          <v-row>
            <!--  Success Alert -->
            <v-col cols="12">
              <v-alert
                variant="tonal"
                icon="mdi-check-circle"
                style="background-color:#eef2ff; color:#4338ca;"
                class="success-alert"
              >
                App installed successfully for
                <strong>{{ shop.name }}</strong>
              </v-alert>
            </v-col>

            <!--  Shop Details -->
            <v-col cols="12">
              <v-list density="comfortable" class="info-list">

                <v-list-item>
                  <v-list-item-title>
                    <v-icon size="18" class="mr-3" color="primary">mdi-domain</v-icon>
                    <strong>Shop Name:</strong> {{ shop.name }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <v-icon size="18" class="mr-3" color="primary">mdi-email</v-icon>
                    <strong>Email:</strong> {{ shop.email }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <v-icon size="18" class="mr-3" color="primary">mdi-web</v-icon>
                    <strong>Domain:</strong> {{ shop.domain }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <v-icon size="18" class="mr-3" color="primary">mdi-earth</v-icon>
                    <strong>Country:</strong> {{ shop.country || '—' }}
                  </v-list-item-title>
                </v-list-item>

                <v-list-item>
                  <v-list-item-title>
                    <v-icon size="18" class="mr-3" color="primary">mdi-star</v-icon>
                    <strong>Plan:</strong> {{ shop.plan || '—' }}
                  </v-list-item-title>
                </v-list-item>

              </v-list>
            </v-col>
          </v-row>

        </v-card>
      </v-container>

      <v-container fluid class="pb-10">
        <ProductList />
      </v-container>

    </v-main>
  </v-app>
</template>

<script>
import ProductList from './components/ProductList.vue'

export default {
  name: "DashboardApp",

  components: {
    ProductList
  },

  data() {
    return {
      shop: window.shop,
      shopId: window.shopId
    }
  }
}
</script>

<style scoped>
.dashboard-card {
  background: linear-gradient(to bottom right, #ffffff, #f8fafc);
  border: 1px solid #0055ff;
  box-shadow:
    0 12px 30px rgba(0, 0, 0, 0.08),
    0 6px 12px rgba(0, 0, 0, 0.04);
}

.dashboard-title {
  width: 100%;
  justify-content: center;
  text-align: center;
  font-weight: 600;
  font-size: 1.7rem;
  color: #1f2937;
}

.success-alert {
  border-radius: 10px;
}

.info-list .v-list-item {
  padding-top: 10px;
  padding-bottom: 10px;
}

strong {
  font-weight: 600;
}
</style>
