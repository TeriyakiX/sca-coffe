import http, { unwrap } from './http'

export const fetchContentBlocks = async (section) => {
    const value = Array.isArray(section) ? section.join(',') : section
    const response = await http.get('/content/blocks', {
        params: value ? { section: value } : {},
    })

    const data = unwrap(response)

    if (!Array.isArray(data)) {
        throw new Error('Некорректный ответ сервера для блоков контента')
    }

    return data
}

export const fetchPages = async () => unwrap(await http.get('/pages')) ?? []

export const fetchPage = async (slug) => unwrap(await http.get(`/pages/${slug}`))
