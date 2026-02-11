<script setup lang="ts">
import type { Product } from '~/types/product'

const PRODUCTS_QUERY = `
  {
    products {
      id
      shopify_id
      title
      description
      price
      image_url
      inventory_quantity
      created_at
      updated_at
    }
  }
`

const { data, loading, error, execute } = useGraphql<{ products: Product[] }>(PRODUCTS_QUERY)

const products = computed(() => data.value?.products ?? [])
const hasLoaded = ref(false)

async function refresh() {
  await execute()
  hasLoaded.value = true
}

defineExpose({ refresh })

onMounted(refresh)
</script>

<template>
  <div class="products">
    <div class="products-header">
      <div class="header-left">
        <h2 class="products-title">Products</h2>
        <span v-if="products.length" class="products-count">{{ products.length }}</span>
      </div>
      <span v-if="loading && hasLoaded" class="refreshing">
        <span class="refresh-dot" />
        Refreshing...
      </span>
    </div>

    <div v-if="loading && !hasLoaded" class="state-card">
      <div class="skeleton-table">
        <div v-for="i in 5" :key="i" class="skeleton-row" :style="{ animationDelay: `${i * 0.08}s` }">
          <div class="skeleton-cell square" />
          <div class="skeleton-cell wide" />
          <div class="skeleton-cell medium" />
          <div class="skeleton-cell narrow" />
          <div class="skeleton-cell narrow" />
          <div class="skeleton-cell medium" />
        </div>
      </div>
    </div>

    <div v-else-if="error" class="state-card state-error">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10" /><line x1="15" y1="9" x2="9" y2="15" /><line x1="9" y1="9" x2="15" y2="15" />
      </svg>
      <span>{{ error }}</span>
    </div>

    <div v-else-if="!products.length" class="state-card state-empty">
      <div class="empty-icon">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="m7.5 4.27 9 5.15" /><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" /><path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />
        </svg>
      </div>
      <p class="empty-text">No products synced yet</p>
      <p class="empty-hint">Click <strong>Sync now</strong> to pull products from Shopify</p>
    </div>

    <div v-else class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th class="col-img"></th>
            <th class="col-title">Product</th>
            <th class="col-desc">Description</th>
            <th class="col-price">Price</th>
            <th class="col-stock">Stock</th>
            <th class="col-id">ID</th>
          </tr>
        </thead>
        <TransitionGroup tag="tbody" name="row">
          <tr
            v-for="(product, index) in products"
            :key="product.id"
            :style="{ animationDelay: `${index * 0.03}s` }"
          >
            <td class="cell-img">
              <div class="product-thumb">
                <img
                  v-if="product.image_url"
                  :src="product.image_url"
                  :alt="product.title"
                />
                <div v-else class="thumb-placeholder">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2" ry="2" /><circle cx="9" cy="9" r="2" /><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                  </svg>
                </div>
              </div>
            </td>
            <td class="cell-title">
              <span class="product-name">{{ product.title }}</span>
            </td>
            <td class="cell-desc">
              <span class="desc-text">{{ product.description || '—' }}</span>
            </td>
            <td class="cell-price">
              <span class="price-badge">${{ Number(product.price).toFixed(2) }}</span>
            </td>
            <td class="cell-stock">
              <span
                class="stock-badge"
                :class="{
                  'in-stock': product.inventory_quantity > 10,
                  'low-stock': product.inventory_quantity > 0 && product.inventory_quantity <= 10,
                  'no-stock': product.inventory_quantity <= 0,
                }"
              >
                {{ product.inventory_quantity > 0 ? product.inventory_quantity : 'Out' }}
              </span>
            </td>
            <td class="cell-id">
              <code>{{ product.shopify_id.replace('gid://shopify/Product/', '#') }}</code>
            </td>
          </tr>
        </TransitionGroup>
      </table>
    </div>
  </div>
</template>

<style scoped>
.products {
  animation: fade-up 0.5s cubic-bezier(0.4, 0, 0.2, 1) both;
  animation-delay: 0.1s;
}

.products-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1rem;
  padding: 0 0.25rem;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.products-title {
  font-size: 0.85rem;
  font-weight: 500;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.06em;
}

.products-count {
  font-family: var(--font-mono);
  font-size: 0.7rem;
  font-weight: 600;
  color: var(--accent);
  background: var(--accent-dim);
  border: 1px solid var(--border-accent);
  padding: 0.15rem 0.5rem;
  border-radius: 100px;
}

.refreshing {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-family: var(--font-mono);
  font-size: 0.75rem;
  color: var(--text-tertiary);
}

.refresh-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--accent);
  animation: blink 1s ease-in-out infinite;
}

@keyframes blink {
  0%, 100% { opacity: 0.3; }
  50% { opacity: 1; }
}

/* Table */
.table-wrapper {
  background: var(--bg-surface);
  border: 1px solid var(--border-default);
  border-radius: var(--radius-lg);
  overflow: hidden;
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead tr {
  border-bottom: 1px solid var(--border-default);
}

th {
  text-align: left;
  padding: 0.85rem 1.25rem;
  font-family: var(--font-mono);
  font-size: 0.7rem;
  font-weight: 500;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.08em;
  white-space: nowrap;
}

td {
  padding: 0.85rem 1.25rem;
  border-bottom: 1px solid var(--border-subtle);
  font-size: 0.875rem;
  transition: background 0.15s ease;
}

tr:last-child td {
  border-bottom: none;
}

tbody tr {
  animation: fade-up 0.35s cubic-bezier(0.4, 0, 0.2, 1) both;
}

tbody tr:hover td {
  background: var(--bg-hover);
}

tbody tr:hover .product-name {
  color: var(--accent-bright);
}

.col-img { width: 48px; }
.col-title { width: 22%; }
.col-desc { width: 28%; }
.col-price { width: 12%; }
.col-stock { width: 10%; }
.col-id { width: 16%; }

.product-name {
  font-weight: 600;
  color: var(--text-primary);
  letter-spacing: -0.01em;
  transition: color 0.15s ease;
}

.cell-desc {
  color: var(--text-tertiary);
}

.desc-text {
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.price-badge {
  font-family: var(--font-mono);
  font-weight: 600;
  font-size: 0.85rem;
  color: var(--text-primary);
}

/* Image */
.cell-img {
  padding-left: 1rem;
  padding-right: 0;
}

.product-thumb {
  width: 36px;
  height: 36px;
  border-radius: 6px;
  overflow: hidden;
  background: var(--bg-elevated);
  border: 1px solid var(--border-subtle);
  flex-shrink: 0;
}

.product-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.thumb-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--text-muted);
}

/* Stock */
.stock-badge {
  font-family: var(--font-mono);
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.2rem 0.5rem;
  border-radius: 4px;
  white-space: nowrap;
}

.stock-badge.in-stock {
  color: var(--accent);
  background: var(--accent-dim);
}

.stock-badge.low-stock {
  color: #fbbf24;
  background: rgba(251, 191, 36, 0.1);
}

.stock-badge.no-stock {
  color: var(--danger);
  background: var(--danger-dim);
}

.cell-id code {
  font-family: var(--font-mono);
  font-size: 0.75rem;
  color: var(--text-muted);
  background: var(--bg-elevated);
  padding: 0.2rem 0.5rem;
  border-radius: 4px;
  border: 1px solid var(--border-subtle);
}

/* States */
.state-card {
  background: var(--bg-surface);
  border: 1px solid var(--border-default);
  border-radius: var(--radius-lg);
  padding: 3rem 2rem;
  text-align: center;
}

.state-error {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  color: var(--danger);
  font-family: var(--font-mono);
  font-size: 0.85rem;
  padding: 1.5rem;
  border-color: rgba(248, 113, 113, 0.1);
  background: var(--danger-dim);
}

.state-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
}

.empty-icon {
  color: var(--text-muted);
  margin-bottom: 0.5rem;
}

.empty-text {
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--text-secondary);
}

.empty-hint {
  font-size: 0.8rem;
  color: var(--text-tertiary);
}

.empty-hint strong {
  color: var(--accent);
  font-weight: 500;
}

/* Skeleton */
.skeleton-table {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 0.5rem;
}

.skeleton-row {
  display: flex;
  gap: 1rem;
  animation: skeleton-pulse 1.5s ease-in-out infinite both;
}

.skeleton-cell {
  height: 14px;
  border-radius: 4px;
  background: var(--bg-elevated);
}

.skeleton-cell.square { width: 36px; height: 36px; flex: none; border-radius: 6px; }
.skeleton-cell.wide { flex: 3; }
.skeleton-cell.medium { flex: 2; }
.skeleton-cell.narrow { flex: 1; }

@keyframes skeleton-pulse {
  0%, 100% { opacity: 0.4; }
  50% { opacity: 0.8; }
}

/* Transitions */
.row-enter-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.row-leave-active {
  transition: all 0.2s ease-in;
}

.row-enter-from {
  opacity: 0;
  transform: translateY(8px);
}

.row-leave-to {
  opacity: 0;
}

@keyframes fade-up {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
