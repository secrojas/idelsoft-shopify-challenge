<script setup lang="ts">
import type { SyncResult } from '~/types/product'

const emit = defineEmits<{
  synced: []
}>()

const SYNC_MUTATION = `
  mutation {
    syncProducts {
      count
      message
    }
  }
`

const { data, loading, error, execute } = useGraphql<{ syncProducts: SyncResult }>(SYNC_MUTATION)

const message = computed(() => data.value?.syncProducts.message ?? null)
const syncCount = computed(() => data.value?.syncProducts.count ?? null)

const showSuccess = ref(false)

async function handleSync() {
  showSuccess.value = false
  await execute()
  if (!error.value) {
    showSuccess.value = true
    emit('synced')
    setTimeout(() => { showSuccess.value = false }, 4000)
  }
}
</script>

<template>
  <div class="sync-panel">
    <div class="sync-panel-inner">
      <div class="sync-info">
        <div class="sync-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
            <path d="M3 3v5h5" />
            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
            <path d="M16 16h5v5" />
          </svg>
        </div>
        <div>
          <h3 class="sync-title">Shopify Sync</h3>
          <p class="sync-desc">Pull latest product data from your store</p>
        </div>
      </div>

      <button
        class="sync-button"
        :class="{ 'is-loading': loading, 'is-success': showSuccess }"
        :disabled="loading"
        @click="handleSync"
      >
        <span class="btn-content">
          <span v-if="loading" class="spinner" />
          <svg v-else-if="showSuccess" class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
          </svg>
          <svg v-else width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
          </svg>
          <span>{{ loading ? 'Syncing...' : showSuccess ? `${syncCount} synced` : 'Sync now' }}</span>
        </span>
        <span v-if="!loading && !showSuccess" class="btn-pulse" />
      </button>
    </div>

    <Transition name="toast">
      <div v-if="error" class="toast toast-error">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10" /><line x1="15" y1="9" x2="9" y2="15" /><line x1="9" y1="9" x2="15" y2="15" />
        </svg>
        {{ error }}
      </div>
    </Transition>
  </div>
</template>

<style scoped>
.sync-panel {
  margin-bottom: 1.5rem;
}

.sync-panel-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.25rem 1.5rem;
  background: var(--bg-surface);
  border: 1px solid var(--border-default);
  border-radius: var(--radius-lg);
  gap: 1.5rem;
}

.sync-info {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.sync-icon {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--accent-dim);
  border: 1px solid var(--border-accent);
  border-radius: var(--radius-sm);
  color: var(--accent);
  flex-shrink: 0;
}

.sync-title {
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text-primary);
  letter-spacing: -0.01em;
}

.sync-desc {
  font-size: 0.8rem;
  color: var(--text-tertiary);
  margin-top: 2px;
}

.sync-button {
  position: relative;
  padding: 0.6rem 1.25rem;
  font-family: var(--font-mono);
  font-size: 0.8rem;
  font-weight: 500;
  letter-spacing: -0.01em;
  color: var(--bg-deep);
  background: var(--accent);
  border: none;
  border-radius: var(--radius-sm);
  cursor: pointer;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  overflow: hidden;
  flex-shrink: 0;
}

.sync-button:hover:not(:disabled) {
  background: var(--accent-bright);
  box-shadow: 0 0 20px rgba(52, 211, 153, 0.2), 0 0 40px rgba(52, 211, 153, 0.05);
  transform: translateY(-1px);
}

.sync-button:active:not(:disabled) {
  transform: translateY(0);
}

.sync-button:disabled {
  cursor: not-allowed;
}

.sync-button.is-loading {
  background: var(--bg-elevated);
  color: var(--text-secondary);
  border: 1px solid var(--border-default);
}

.sync-button.is-success {
  background: rgba(52, 211, 153, 0.15);
  color: var(--accent);
  border: 1px solid var(--border-accent);
}

.btn-content {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  position: relative;
  z-index: 1;
}

.btn-pulse {
  position: absolute;
  top: 50%;
  right: 12px;
  width: 6px;
  height: 6px;
  background: var(--bg-deep);
  border-radius: 50%;
  transform: translateY(-50%);
  opacity: 0;
}

.sync-button:not(.is-loading):not(.is-success):hover .btn-pulse {
  animation: pulse-dot 1.5s ease-in-out infinite;
}

.spinner {
  width: 14px;
  height: 14px;
  border: 2px solid rgba(139, 143, 163, 0.3);
  border-top-color: var(--text-secondary);
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

.check-icon {
  animation: check-pop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

@keyframes check-pop {
  0% { transform: scale(0); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}

@keyframes pulse-dot {
  0%, 100% { opacity: 0; }
  50% { opacity: 0.6; }
}

.toast {
  margin-top: 0.75rem;
  padding: 0.6rem 1rem;
  border-radius: var(--radius-sm);
  font-size: 0.8rem;
  font-family: var(--font-mono);
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.toast-error {
  background: var(--danger-dim);
  color: var(--danger);
  border: 1px solid rgba(248, 113, 113, 0.15);
}

.toast-enter-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.toast-leave-active {
  transition: all 0.2s ease-in;
}

.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}
</style>
