export type CardKind = 'vocabulary' | 'kanji' | 'hiragana'

export type StudyCard = {
  id: number
  word?: string
  reading?: string
  jlpt?: string
  meaning?: string
  kanjis?: string
  phrase_simple_jp?: string
  phrase_simple_furigana?: string
  phrase_simple_fr?: string
  phrase_complexe_jp?: string
  phrase_complexe_furigana?: string
  phrase_complexe_fr?: string
  kanji?: string
  kunyomi?: string
  onyomi?: string
  romaji?: string
  hiragana?: string
  lastTime: string
  state: number
}

export type User = {
  id: number
  username: string
  isAdmin: boolean
}

export type Lyrics = {
  id: number
  title: string
  original: string
  original_print: string
  romaji: string
  romaji_print: string
  tags: string
}

const apiBase = (import.meta.env.VITE_API_BASE_URL || 'https://tangochou.alwaysdata.net/api').replace(/\/+$/, '')

export class ApiError extends Error {
  readonly status: number

  constructor(message: string, status: number) {
    super(message)
    this.name = 'ApiError'
    this.status = status
  }
}

export async function apiRequest<T>(
  path: string,
  token: string | null,
  options: { method?: string; body?: unknown } = {},
): Promise<T> {
  const headers = new Headers({ Accept: 'application/json' })
  if (options.body !== undefined) headers.set('Content-Type', 'application/json')
  if (token) headers.set('Authorization', `Bearer ${token}`)

  const response = await fetch(`${apiBase}${path}`, {
    method: options.method || 'GET',
    headers,
    body: options.body === undefined ? undefined : JSON.stringify(options.body),
  })

  const payload = await response.json().catch(() => null) as
    | { error?: string; message?: string }
    | null
  if (!response.ok) {
    throw new ApiError(payload?.message || `Erreur HTTP ${response.status}`, response.status)
  }

  return payload as T
}

export async function fetchCards(token: string, kind: CardKind, mode: 'all' | 'due' = 'all') {
  const result = await apiRequest<{ cards: StudyCard[] }>(`/cards/${kind}?mode=${mode}`, token)
  return result.cards
}

export async function fetchLyrics(token: string) {
  const result = await apiRequest<{ lyrics: Lyrics[] }>('/lyrics', token)
  return result.lyrics
}

export function cardFront(card: StudyCard, kind: CardKind): string {
  if (kind === 'vocabulary') return card.word || ''
  if (kind === 'kanji') return card.kanji || ''
  return card.hiragana || ''
}

export function cardBack(card: StudyCard, kind: CardKind): string[] {
  if (kind === 'vocabulary') {
    return [
      card.reading || '',
      card.meaning || '',
      card.kanjis || '',
      card.jlpt || '',
      card.phrase_simple_jp ? `Exemple · ${card.phrase_simple_jp}` : '',
      card.phrase_simple_furigana || '',
      card.phrase_simple_fr || '',
      card.phrase_complexe_jp ? `Exemple avancé · ${card.phrase_complexe_jp}` : '',
      card.phrase_complexe_furigana || '',
      card.phrase_complexe_fr || '',
    ].filter(Boolean)
  }
  if (kind === 'kanji') {
    return [card.meaning || '', card.kunyomi || '', card.onyomi || ''].filter(Boolean)
  }
  return [card.romaji || ''].filter(Boolean)
}
