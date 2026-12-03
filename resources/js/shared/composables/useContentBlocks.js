import { onMounted, ref } from 'vue'
import { fetchContentBlocks } from '@/shared/api/content'

const ATTEMPTS = 3
const RETRY_DELAYS = [400, 1200]

const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms))

const isRetryable = (error) => {
    const status = error?.response?.status

    if (status === undefined) {
        return true
    }

    return status >= 500 || status === 429
}

export const useContentBlocks = (section) => {
    const blocks = ref({})
    const loading = ref(true)
    const failed = ref(false)

    const load = async () => {
        loading.value = true
        failed.value = false

        for (let attempt = 1; attempt <= ATTEMPTS; attempt += 1) {
            try {
                const list = await fetchContentBlocks(section)

                blocks.value = list.reduce((acc, block) => {
                    acc[block.key] = block

                    return acc
                }, {})

                loading.value = false

                return
            } catch (e) {
                if (attempt === ATTEMPTS || !isRetryable(e)) {
                    failed.value = true
                    loading.value = false

                    return
                }

                await wait(RETRY_DELAYS[attempt - 1] ?? 1200)
            }
        }
    }

    const block = (key) => blocks.value[key] ?? { title: '', subtitle: '', body: '', items: [] }

    const items = (key) => block(key).items ?? []

    onMounted(load)

    return { blocks, block, items, loading, failed, load }
}
