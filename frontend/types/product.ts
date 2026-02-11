export interface Product {
  id: string
  shopify_id: string
  title: string
  description: string | null
  price: number
  image_url: string | null
  inventory_quantity: number
  created_at: string
  updated_at: string
}

export interface SyncResult {
  count: number
  message: string
}
