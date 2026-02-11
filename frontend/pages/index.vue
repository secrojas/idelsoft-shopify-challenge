<script setup lang="ts">
const productList = useTemplateRef('productList')

function onSynced() {
  productList.value?.refresh()
}
</script>

<template>
  <div class="page">
    <nav class="topbar">
      <div class="topbar-inner">
        <div class="logo">
          <div class="logo-mark">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="m7.5 4.27 9 5.15" /><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" /><path d="m3.3 7 8.7 5 8.7-5" /><path d="M12 22V12" />
            </svg>
          </div>
          <span class="logo-text">shopify<span class="logo-accent">sync</span></span>
        </div>
        <div class="topbar-badge">
          <span class="status-dot" />
          <span>Connected</span>
        </div>
      </div>
    </nav>

    <div class="container">
      <header class="page-header">
        <div>
          <h1 class="page-title">Product Dashboard</h1>
          <p class="page-subtitle">Sync and manage your Shopify product catalog</p>
        </div>
      </header>

      <SyncButton @synced="onSynced" />
      <ProductList ref="productList" />
    </div>

    <footer class="page-footer">
      <span>Built with Laravel 12 + Lighthouse + Nuxt 3</span>
    </footer>
  </div>
</template>

<style scoped>
.page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* Topbar */
.topbar {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(10, 10, 15, 0.8);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border-subtle);
}

.topbar-inner {
  max-width: 1040px;
  margin: 0 auto;
  padding: 0.85rem 2rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  display: flex;
  align-items: center;
  gap: 0.65rem;
}

.logo-mark {
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--accent-dim);
  border: 1px solid var(--border-accent);
  border-radius: var(--radius-sm);
  color: var(--accent);
}

.logo-text {
  font-family: var(--font-mono);
  font-size: 0.9rem;
  font-weight: 600;
  color: var(--text-primary);
  letter-spacing: -0.02em;
}

.logo-accent {
  color: var(--accent);
}

.topbar-badge {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-family: var(--font-mono);
  font-size: 0.75rem;
  color: var(--text-tertiary);
  padding: 0.35rem 0.75rem;
  background: var(--bg-surface);
  border: 1px solid var(--border-default);
  border-radius: 100px;
}

.status-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--accent);
  box-shadow: 0 0 6px var(--accent-glow);
  animation: pulse-status 2s ease-in-out infinite;
}

@keyframes pulse-status {
  0%, 100% { box-shadow: 0 0 6px var(--accent-glow); }
  50% { box-shadow: 0 0 12px rgba(52, 211, 153, 0.3); }
}

/* Container */
.container {
  max-width: 1040px;
  width: 100%;
  margin: 0 auto;
  padding: 2.5rem 2rem;
  flex: 1;
}

.page-header {
  margin-bottom: 2rem;
  animation: fade-up 0.4s cubic-bezier(0.4, 0, 0.2, 1) both;
}

.page-title {
  font-size: 1.65rem;
  font-weight: 700;
  color: var(--text-primary);
  letter-spacing: -0.03em;
  line-height: 1.2;
}

.page-subtitle {
  margin-top: 0.35rem;
  font-size: 0.9rem;
  color: var(--text-tertiary);
  font-weight: 400;
}

/* Footer */
.page-footer {
  max-width: 1040px;
  width: 100%;
  margin: 0 auto;
  padding: 1.5rem 2rem;
  border-top: 1px solid var(--border-subtle);
  font-family: var(--font-mono);
  font-size: 0.7rem;
  color: var(--text-muted);
  text-align: center;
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
