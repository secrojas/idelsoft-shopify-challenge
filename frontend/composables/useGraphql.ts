interface GraphqlState<T> {
  data: Ref<T | null>
  loading: Ref<boolean>
  error: Ref<string | null>
  execute: () => Promise<void>
}

export function useGraphql<T>(query: string, variables?: Record<string, unknown>): GraphqlState<T> {
  const config = useRuntimeConfig()
  const data = ref<T | null>(null) as Ref<T | null>
  const loading = ref(false)
  const error = ref<string | null>(null)

  const execute = async () => {
    loading.value = true
    error.value = null

    try {
      const response = await $fetch<{ data: T; errors?: Array<{ message: string }> }>(
        config.public.graphqlUrl as string,
        {
          method: 'POST',
          body: { query, variables },
        },
      )

      if (response.errors?.length) {
        error.value = response.errors[0].message
        return
      }

      data.value = response.data
    } catch (e) {
      error.value = e instanceof Error ? e.message : 'An unexpected error occurred'
    } finally {
      loading.value = false
    }
  }

  return { data, loading, error, execute }
}
