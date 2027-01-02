import { useCallback, useEffect, useMemo, useState, type FormEvent, type ReactNode } from 'react'
import {
  ApiError,
  apiRequest,
  cardBack,
  cardFront,
  fetchCards,
  fetchLyrics,
  type CardKind,
  type Lyrics,
  type StudyCard,
  type User,
} from './api'
import './App.css'

const kinds: { id: CardKind; label: string }[] = [
  { id: 'vocabulary', label: 'Vocabulaire' },
  { id: 'kanji', label: 'Kanji' },
  { id: 'hiragana', label: 'Hiragana' },
]
const statusNames = ['nouveau', 'fragile', 'en cours', 'en progrès', 'presque acquis', 'acquis']

type Section = CardKind | 'home' | 'free' | 'lyrics' | 'settings'
type AuthResponse = { token: string; user: User }
const sections = new Set<string>(['home', ...kinds.map((kind) => kind.id), 'free', 'lyrics', 'settings'])

function isSection(value: unknown): value is Section {
  return typeof value === 'string' && sections.has(value)
}

function getHistorySection(): Section {
  const value = window.history.state?.tangochouSection
  return isSection(value) ? value : 'home'
}

function App() {
  const [token, setToken] = useState(() => localStorage.getItem('tangochou-session'))
  const [user, setUser] = useState<User | null>(null)
  const [authPending, setAuthPending] = useState(true)
  const [headerExpanded, setHeaderExpanded] = useState(() => window.scrollY <= 48)
  const [section, setSection] = useState<Section>(getHistorySection)
  const [freeKind, setFreeKind] = useState<CardKind>('vocabulary')
  const [freeCardId, setFreeCardId] = useState<number | null>(null)
  const [selectedWord, setSelectedWord] = useState<StudyCard | null>(null)
  const [selectedKanji, setSelectedKanji] = useState<StudyCard | null>(null)
  const [otherMenuOpen, setOtherMenuOpen] = useState(false)
  const [mode, setMode] = useState<'due' | 'all'>('due')
  const [cards, setCards] = useState<Record<CardKind, StudyCard[]>>({
    vocabulary: [],
    kanji: [],
    hiragana: [],
  })
  const [lyrics, setLyrics] = useState<Lyrics[]>([])
  const [index, setIndex] = useState(0)
  const [answeredInSession, setAnsweredInSession] = useState<Set<number>>(() => new Set())
  const [revealed, setRevealed] = useState(false)
  const [message, setMessage] = useState('')
  const [busy, setBusy] = useState(false)
  const [newToken, setNewToken] = useState('')
  const [editingLyrics, setEditingLyrics] = useState<Lyrics | null>(null)
  const [lyricsQuery, setLyricsQuery] = useState('')

  const activeKind: CardKind = section === 'free'
    ? freeKind
    : section === 'vocabulary' || section === 'kanji' || section === 'hiragana' ? section : 'vocabulary'
  const activeCards = cards[activeKind]
  const reviewCards = useMemo(
    () => mode === 'due'
      ? activeCards.filter((card) => isDue(card) && !answeredInSession.has(card.id))
      : activeCards,
    [activeCards, answeredInSession, mode],
  )
  const activeCard = section === 'free'
    ? (freeCardId === null ? undefined : activeCards.find((card) => card.id === freeCardId))
      || activeCards[index % Math.max(activeCards.length, 1)]
    : reviewCards[index]

  const navigate = useCallback((next: Section, recordHistory = true) => {
    if (recordHistory && next !== section) {
      window.history.pushState({ tangochouSection: next }, '', window.location.href)
    }
    setSection(next)
    setIndex(0)
    setRevealed(false)
    setAnsweredInSession(new Set())
    setSelectedWord(null)
    setSelectedKanji(null)
    if (next !== 'free') setFreeCardId(null)
  }, [section])

  useEffect(() => {
    const restoreSection = (event: PopStateEvent) => {
      const next = isSection(event.state?.tangochouSection) ? event.state.tangochouSection : 'home'
      navigate(next, false)
    }
    window.addEventListener('popstate', restoreSection)
    return () => window.removeEventListener('popstate', restoreSection)
  }, [navigate])

  useEffect(() => {
    const compactHeaderOnScroll = () => setHeaderExpanded(window.scrollY <= 48)
    window.addEventListener('scroll', compactHeaderOnScroll, { passive: true })
    return () => window.removeEventListener('scroll', compactHeaderOnScroll)
  }, [])

  useEffect(() => {
    let cancelled = false

    if (!token) {
      apiRequest<AuthResponse>('/auth/public-session', null, { method: 'POST' })
        .then((response) => {
          if (cancelled) return
          localStorage.setItem('tangochou-session', response.token)
          setToken(response.token)
          setUser(response.user)
          setMessage('')
        })
        .catch((error: unknown) => {
          if (!cancelled) setMessage(toMessage(error))
        })
        .finally(() => {
          if (!cancelled) setAuthPending(false)
        })
      return () => { cancelled = true }
    }

    apiRequest<{ user: User }>('/auth/me', token)
      .then(({ user: currentUser }) => setUser(currentUser))
      .catch((error: unknown) => {
        if (cancelled) return
        if (error instanceof ApiError && error.status === 401) {
          localStorage.removeItem('tangochou-session')
          setAuthPending(true)
          setToken(null)
          setUser(null)
          return
        }
        setMessage(toMessage(error))
      })
      .finally(() => {
        if (!cancelled) setAuthPending(false)
      })
    return () => { cancelled = true }
  }, [token])

  useEffect(() => {
    if (!token || !user) return
    let cancelled = false
    const load = async () => {
      setBusy(true)
      try {
        const [vocabularyCards, kanjiCards, hiraganaCards, songList] = await Promise.all([
          fetchCards(token, 'vocabulary'),
          fetchCards(token, 'kanji'),
          fetchCards(token, 'hiragana'),
          fetchLyrics(token),
        ])
        if (cancelled) return
        setCards({
          vocabulary: vocabularyCards,
          kanji: kanjiCards,
          hiragana: hiraganaCards,
        })
        setLyrics(songList)
        setMessage('')
      } catch (error) {
        if (!cancelled) setMessage(toMessage(error))
      } finally {
        if (!cancelled) setBusy(false)
      }
    }
    void load()
    return () => { cancelled = true }
  }, [token, user])

  async function answer(correct: boolean) {
    if (!token || !activeCard) return
    try {
      await apiRequest(`/cards/${activeKind}/${activeCard.id}/progress`, token, {
        method: 'PATCH',
        body: { correct },
      })
      const updatedCards = await fetchCards(token, activeKind)
      setIndex((value) => mode === 'due' ? value : (value + 1) % Math.max(reviewCards.length, 1))
      setAnsweredInSession((current) => new Set(current).add(activeCard.id))
      setRevealed(false)
      setCards((current) => ({ ...current, [activeKind]: updatedCards }))
      setMessage('')
    } catch (error) {
      setMessage(toMessage(error))
    }
  }

  async function addCard(event: FormEvent<HTMLFormElement>, kind: 'vocabulary' | 'kanji') {
    event.preventDefault()
    if (!token) return
    const formElement = event.currentTarget
    const form = new FormData(formElement)
    const body = Object.fromEntries(form.entries())
    setBusy(true)
    try {
      await apiRequest(`/cards/${kind}`, token, { method: 'POST', body })
      const updated = await fetchCards(token, kind)
      setCards((current) => ({ ...current, [kind]: updated }))
      formElement.reset()
      setMessage('Carte ajoutée à votre compte.')
    } catch (error) {
      setMessage(toMessage(error))
    } finally {
      setBusy(false)
    }
  }

  async function saveLyrics(event: FormEvent<HTMLFormElement>) {
    event.preventDefault()
    if (!token) return
    const form = new FormData(event.currentTarget)
    const body = Object.fromEntries(form.entries())
    const path = editingLyrics ? `/lyrics/${editingLyrics.id}` : '/lyrics'
    try {
      await apiRequest(path, token, { method: editingLyrics ? 'PATCH' : 'POST', body })
      setLyrics(await fetchLyrics(token))
      setEditingLyrics(null)
      setMessage('Paroles enregistrées.')
    } catch (error) {
      setMessage(toMessage(error))
    }
  }

  async function manageWebpaperToken(action: 'create' | 'revoke') {
    if (!token) return
    try {
      if (action === 'create') {
        const result = await apiRequest<{ token: string }>('/tokens/webpaper', token, { method: 'POST' })
        setNewToken(result.token)
      } else {
        await apiRequest('/tokens/webpaper', token, { method: 'DELETE' })
        setNewToken('')
      }
      setMessage(action === 'create' ? 'Jeton créé. Copiez-le maintenant dans WebPaper.' : 'Jeton WebPaper révoqué.')
    } catch (error) {
      setMessage(toMessage(error))
    }
  }

  if (!token || !user) {
    return (
      <main className="auth-shell">
        <img className="auth-logo" src={`${import.meta.env.BASE_URL}tangochou-icon.png`} alt="Tangochou" />
        <p className="eyebrow">日本語 · MÉMORISATION</p>
        <h1>Tangochou</h1>
        <p className="auth-intro">Connexion automatique au compte Stiky…</p>
        <div className="panel auth-form" aria-live="polite">
          {authPending && <p className="loading" role="status">Connexion à Stiky…</p>}
          {message && <p className="notice error" role="alert">{message}</p>}
          {!authPending && <button className="primary" type="button" onClick={() => window.location.reload()}>Réessayer</button>}
        </div>
      </main>
    )
  }

  const title = section === 'free'
    ? 'Carte libre'
    : section === 'home'
      ? 'Accueil'
    : section === 'lyrics'
      ? 'Paroles'
      : section === 'settings'
        ? 'WebPaper'
        : kinds.find((kind) => kind.id === section)?.label || 'Révision'

  return (
    <div className="app-shell">
      <header className={`app-header${headerExpanded ? ' expanded' : ' compact'}`}>
        <div className="header-inner">
          <button className="brand-icon" type="button" aria-label="Tangochou — Accueil" onClick={() => navigate('home')}>
            <img src={`${import.meta.env.BASE_URL}tangochou-icon.png`} alt="" />
          </button>
          <nav className="primary-nav" id="site-navigation" aria-label="Navigation principale">
            <button className={section === 'home' ? 'nav-item selected' : 'nav-item'} onClick={() => navigate('home')}>
              Accueil<span className="nav-count">{cards.vocabulary.length}</span>
            </button>
            {kinds.map((kind) => (
              <button key={kind.id} className={section === kind.id ? 'nav-item selected' : 'nav-item'} onClick={() => navigate(kind.id)}>
                {kind.label}<span className="nav-count">{cards[kind.id].length}</span>
              </button>
            ))}
            <div
              className={`nav-more${otherMenuOpen ? ' open' : ''}`}
              onPointerEnter={(event) => { if (event.pointerType === 'mouse') setOtherMenuOpen(true) }}
              onPointerLeave={(event) => { if (event.pointerType === 'mouse') setOtherMenuOpen(false) }}
              onBlur={(event) => {
                if (!(event.relatedTarget instanceof Node) || !event.currentTarget.contains(event.relatedTarget)) {
                  setOtherMenuOpen(false)
                }
              }}
            >
              <button
                className={section === 'free' || section === 'lyrics' || section === 'settings' ? 'nav-item selected' : 'nav-item'}
                type="button"
                aria-controls="other-navigation"
                aria-expanded={otherMenuOpen}
                onFocus={() => setOtherMenuOpen(true)}
                onClick={() => setOtherMenuOpen(true)}
                onKeyDown={(event) => {
                  if (event.key === 'Escape') {
                    setOtherMenuOpen(false)
                    event.currentTarget.blur()
                  }
                }}
              >
                Autre<span className="nav-caret" aria-hidden="true">⌄</span>
              </button>
              <div className="nav-dropdown" id="other-navigation">
                <button className={section === 'free' ? 'nav-item selected' : 'nav-item'} type="button" onClick={(event) => { navigate('free'); setOtherMenuOpen(false); event.currentTarget.blur() }}>Carte libre</button>
                <button className={section === 'lyrics' ? 'nav-item selected' : 'nav-item'} type="button" onClick={(event) => { navigate('lyrics'); setOtherMenuOpen(false); event.currentTarget.blur() }}>Paroles</button>
                <button className={section === 'settings' ? 'nav-item selected' : 'nav-item'} type="button" onClick={(event) => { navigate('settings'); setOtherMenuOpen(false); event.currentTarget.blur() }}>WebPaper</button>
              </div>
            </div>
          </nav>
          <div className="header-user"><span className="avatar">{user.username.slice(0, 1).toUpperCase()}</span><span>{user.username}</span></div>
          <button
            className="header-toggle"
            type="button"
            aria-label={headerExpanded ? 'Réduire la navigation' : 'Étendre la navigation'}
            aria-controls="site-navigation"
            aria-expanded={headerExpanded}
            onClick={() => setHeaderExpanded((expanded) => !expanded)}
          >
            <span aria-hidden="true">{headerExpanded ? '⌃' : '⌄'}</span>
          </button>
        </div>
      </header>

      <main className="main-content">
        <header className="topbar">
          <div><p className="eyebrow">TANGOCHOU / {title.toUpperCase()}</p><h1>{title}</h1></div>
          <div className="top-actions">
            {section === 'home' && <button className="primary" type="button" onClick={() => { setMode('due'); navigate('vocabulary') }}>Commencer la révision <span aria-hidden="true">→</span></button>}
            {section !== 'home' && section !== 'free' && section !== 'settings' && section !== 'lyrics' &&
              <label className="mode-select">Entraînement
                <select value={mode} onChange={(event) => {
                  setMode(event.target.value as 'due' | 'all')
                  setIndex(0)
                  setRevealed(false)
                  setAnsweredInSession(new Set())
                }}>
                  <option value="due">À réviser</option><option value="all">Toutes les cartes</option>
                </select>
              </label>}
          </div>
        </header>

        {message && <p className="notice" role="status">{message}</p>}
        {busy && <p className="loading" role="status">Synchronisation avec Tangochou…</p>}

        {section === 'home' && (
          <section className="home-layout">
            <div className="home-intro">
              <div><p className="eyebrow">VOTRE COLLECTION</p><h2>Un mot après l’autre.</h2><p>Ajoutez une carte ou choisissez un mot pour afficher ses informations.</p></div>
              <div className="collection-total"><strong>{cards.vocabulary.length}</strong><span>mots</span></div>
            </div>
            <div className="quick-add-grid">
              <QuickAddForm kind="vocabulary" busy={busy} onSubmit={addCard} />
              <QuickAddForm kind="kanji" busy={busy} onSubmit={addCard} />
            </div>
            {selectedKanji
              ? <SelectedKanjiDetails card={selectedKanji} onBack={() => setSelectedKanji(null)} />
              : selectedWord && <SelectedWordDetails card={selectedWord} kanjiCards={cards.kanji} onSelectKanji={setSelectedKanji} />}
            <CardCollection
              cards={cards.vocabulary}
              kind="vocabulary"
              expanded
              onSelect={(card) => { setSelectedKanji(null); setSelectedWord(card) }}
            />
          </section>
        )}

        {section === 'free' && (
          <section className="study-layout">
            <div className="section-heading">
              <div><p className="eyebrow">SANS PRESSION</p><h2>Une carte à la fois</h2></div>
              <label className="mode-select">Type de carte
                <select value={freeKind} onChange={(event) => { setFreeKind(event.target.value as CardKind); setFreeCardId(null); setIndex(0); setRevealed(false) }}>
                  {kinds.map((kind) => <option value={kind.id} key={kind.id}>{kind.label}</option>)}
                </select>
              </label>
            </div>
            {activeCard ? <Flashcard card={activeCard} kind={activeKind} revealed={revealed} onToggleReveal={() => setRevealed((visible) => !visible)} onNext={() => {
              setIndex(activeCards.findIndex((card) => card.id === activeCard.id) + 1)
              setFreeCardId(null)
              setRevealed(false)
            }} free /> : <EmptyState text="Aucune carte disponible pour ce type." />}
          </section>
        )}

        {section !== 'free' && kinds.some((kind) => kind.id === section) && (
          <section className="study-layout">
            <div className="section-heading">
              <div><p className="eyebrow">{mode === 'due' ? 'RÉVISION ESPACÉE' : 'VOTRE COLLECTION'}</p><h2>{reviewCards.length ? `${reviewCards.length} cartes ${mode === 'due' ? 'à réviser' : 'au total'}` : 'Tout est à jour'}</h2></div>
              <span className="muted">{activeCards.length} dans la collection</span>
            </div>
            {activeCard
              ? <Flashcard card={activeCard} kind={activeKind} revealed={revealed} onToggleReveal={() => setRevealed((visible) => !visible)} onNext={() => { setIndex((value) => (value + 1) % Math.max(reviewCards.length, 1)); setRevealed(false) }} onAnswer={(correct) => void answer(correct)} />
              : <EmptyState text={mode === 'due' ? 'Aucune révision en attente. Vous pouvez revoir toute la collection.' : 'Ajoutez votre première carte ci-dessous.'} />}
            {activeKind !== 'hiragana' && <AddCardForm kind={activeKind} busy={busy} onSubmit={addCard} />}
            <CardCollection cards={activeCards} kind={activeKind} onSelect={(selected) => {
              setFreeKind(activeKind)
              setFreeCardId(selected.id)
              navigate('free')
              setRevealed(true)
            }} />
          </section>
        )}

        {section === 'lyrics' && (
          <section className="panel lyrics-panel">
            <div className="section-heading"><div><p className="eyebrow">ÉCOUTER ET LIRE</p><h2>Bibliothèque de paroles</h2></div>
              <label className="search-field">Rechercher<input type="search" value={lyricsQuery} onChange={(event) => setLyricsQuery(event.target.value)} placeholder="Titre ou tag" /></label>
              <span className="muted">{lyrics.length} chansons</span></div>
            {user.isAdmin && <LyricsForm key={editingLyrics?.id || 'new'} lyrics={editingLyrics} onCancel={() => setEditingLyrics(null)} onSubmit={saveLyrics} />}
            <div className="lyrics-list">
              {lyrics.filter((song) => `${song.title} ${song.tags}`.toLocaleLowerCase().includes(lyricsQuery.toLocaleLowerCase())).map((song) => <LyricsItem key={song.id} song={song} canEdit={user.isAdmin} onEdit={() => setEditingLyrics(song)} />)}
              {!lyrics.length && <EmptyState text="Aucune parole disponible." />}
            </div>
          </section>
        )}

        {section === 'settings' && (
          <section className="settings-grid">
            <div className="panel settings-copy"><p className="eyebrow">WALLPAPER ENGINE</p><h2>Relier WebPaper</h2><p>Créez un jeton en lecture seule pour afficher une carte aléatoire de votre vocabulaire dans WebPaper. Il ne donne accès ni à votre mot de passe, ni à vos autres données de compte.</p><button className="primary" onClick={() => void manageWebpaperToken('create')}>Créer / renouveler le jeton</button><button className="danger-link" onClick={() => void manageWebpaperToken('revoke')}>Révoquer le jeton actif</button>
              {newToken && <div className="token-box"><label>Copiez ce jeton dans les réglages locaux de WebPaper. Il ne sera plus affiché après avoir quitté cette page.<textarea readOnly value={newToken} onFocus={(event) => event.currentTarget.select()} /></label><button className="subtle" onClick={() => {
                void navigator.clipboard.writeText(newToken).then(() => setMessage('Jeton copié.')).catch(() => setMessage('Copiez le jeton depuis le champ de texte.'));
              }}>Copier le jeton</button></div>}
            </div>
            <div className="panel settings-note"><span className="note-icon">i</span><h3>Confidentialité du jeton</h3><p>Le jeton est conservé localement dans WebPaper et stocké sous forme hachée côté API. Vous pouvez le révoquer ici à tout moment. Ne le publiez pas dans un dépôt Git.</p></div>
          </section>
        )}
      </main>
    </div>
  )
}

function isDue(card: StudyCard): boolean {
  if (card.state >= 5 || !card.lastTime || card.lastTime === 'no') return card.state < 5
  const due = new Date(`${card.lastTime}T00:00:00`)
  due.setDate(due.getDate() + card.state)
  return due <= new Date(new Date().toDateString())
}

function statusLabel(state: number): string {
  const level = Math.min(Math.max(state, 0), statusNames.length - 1)
  return `Niveau ${level} · ${statusNames[level]}`
}

function getKanjiMeanings(card: StudyCard) {
  return (card.kanjis || '').split(';').filter(Boolean).map((entry) => {
    const [kanji, ...meaning] = entry.split('/')
    return { kanji, meaning: meaning.join('/') }
  })
}

function isKanjiCharacter(character: string): boolean {
  return /[\u3400-\u4DBF\u4E00-\u9FAF]/.test(character)
}

function KanjiText(props: {
  text: string
  kanjiCards: StudyCard[]
  onSelectKanji: (card: StudyCard) => void
}) {
  return <>{Array.from(props.text).map((character, index) => {
    const kanjiCard = isKanjiCharacter(character)
      ? props.kanjiCards.find((card) => card.kanji === character)
      : undefined
    return kanjiCard
      ? <button className="selected-word-kanji-link" type="button" aria-label={`Afficher les détails de ${character}`} key={`${character}-${index}`} onClick={() => props.onSelectKanji(kanjiCard)}>{character}</button>
      : <span className={isKanjiCharacter(character) ? 'selected-word-kanji' : 'answer-reading'} key={`${character}-${index}`}>{character}</span>
  })}</>
}

function SelectedWordDetails(props: {
  card: StudyCard
  kanjiCards: StudyCard[]
  onSelectKanji: (card: StudyCard) => void
}) {
  const { card } = props
  const kanjiMeanings = getKanjiMeanings(card)
  return (
    <section className="selected-word-details panel" aria-label={`Informations sur ${card.word || 'le mot'}`} aria-live="polite">
      <h2 className="selected-word-title">
        <KanjiText text={card.word || ''} kanjiCards={props.kanjiCards} onSelectKanji={props.onSelectKanji} />
      </h2>
      {card.reading && <p className="selected-word-reading answer-reading">{card.reading}</p>}
      {card.meaning && <p className="selected-word-meaning answer-meaning">{card.meaning}</p>}
      {card.jlpt && <p className="selected-word-level answer-meaning">{card.jlpt}</p>}
      {kanjiMeanings.length > 0 && <div className="selected-word-related">
        {kanjiMeanings.map((item, index) => <span key={`${item.kanji}-${index}`}>
          <strong><KanjiText text={item.kanji} kanjiCards={props.kanjiCards} onSelectKanji={props.onSelectKanji} /></strong>{item.meaning && <> · <span className="answer-meaning">{item.meaning}</span></>}
        </span>)}
      </div>}
    </section>
  )
}

function SelectedKanjiDetails({ card, onBack }: { card: StudyCard; onBack: () => void }) {
  return (
    <section className="selected-word-details selected-kanji-details panel" aria-label={`Détails du kanji ${card.kanji || ''}`} aria-live="polite">
      <button className="selected-kanji-back subtle" type="button" onClick={onBack}>← Retour au mot</button>
      <h2 className="selected-kanji-title">{card.kanji}</h2>
      {card.meaning && <p className="selected-kanji-meaning answer-meaning">{card.meaning}</p>}
      {card.kunyomi && <p className="selected-kanji-kunyomi answer-reading">{card.kunyomi}</p>}
      {card.onyomi && <p className="selected-kanji-onyomi answer-onyomi">{card.onyomi}</p>}
    </section>
  )
}

function FlashcardAnswer({ card, kind }: { card: StudyCard; kind: CardKind }) {
  if (kind === 'vocabulary') {
    const kanjiMeanings = getKanjiMeanings(card)
    return (
      <div className="card-answer">
        {card.reading && <p className="answer-reading">{card.reading}</p>}
        {card.meaning && <p className="answer-meaning">{card.meaning}</p>}
        {kanjiMeanings.map((item) => <p className="answer-kanji" key={item.kanji}>{item.kanji}{item.meaning && <> · <span className="answer-meaning">{item.meaning}</span></>}</p>)}
        {card.jlpt && <p className="answer-level">{card.jlpt.toUpperCase()}</p>}
        {card.phrase_simple_jp && <div className="answer-example"><p>{card.phrase_simple_jp}</p>
          {card.phrase_simple_furigana && <p className="answer-reading">{card.phrase_simple_furigana}</p>}
          {card.phrase_simple_fr && <p className="answer-meaning">{card.phrase_simple_fr}</p>}
        </div>}
        {card.phrase_complexe_jp && <div className="answer-example advanced"><p>{card.phrase_complexe_jp}</p>
          {card.phrase_complexe_furigana && <p className="answer-reading">{card.phrase_complexe_furigana}</p>}
          {card.phrase_complexe_fr && <p className="answer-meaning">{card.phrase_complexe_fr}</p>}
        </div>}
      </div>
    )
  }

  if (kind === 'kanji') {
    return <div className="card-answer">
      {card.meaning && <p className="answer-meaning">{card.meaning}</p>}
      {card.kunyomi && <p className="answer-reading">{card.kunyomi}</p>}
      {card.onyomi && <p className="answer-onyomi">{card.onyomi}</p>}
    </div>
  }

  return <div className="card-answer">
    {card.romaji && <p className="answer-onyomi">{card.romaji}</p>}
  </div>
}

function QuickAddForm(props: {
  kind: 'vocabulary' | 'kanji'
  busy: boolean
  onSubmit: (event: FormEvent<HTMLFormElement>, kind: 'vocabulary' | 'kanji') => void
}) {
  const vocabulary = props.kind === 'vocabulary'
  return (
    <details className="quick-add panel">
      <summary><span className="quick-add-title"><span className="nav-icon">{vocabulary ? '語' : '字'}</span><span>{vocabulary ? 'Ajouter un mot' : 'Ajouter un kanji'}</span><span className="quick-add-toggle" aria-hidden="true">＋</span></span></summary>
      <form onSubmit={(event) => props.onSubmit(event, props.kind)}>
      {vocabulary
        ? <>
          <label>Mot<input name="word" autoComplete="off" required placeholder="例：感じる" /></label>
          <div className="quick-add-row"><label>Lecture<input name="reading" autoComplete="off" required placeholder="かんじる" /></label><label>Sens<input name="meaning" autoComplete="off" required placeholder="ressentir" /></label></div>
          <label>Détails des kanji <span className="optional-label">facultatif</span><input name="kanjis" autoComplete="off" placeholder="感/sensation;" /></label>
          <input type="hidden" name="jlpt" value="none" />
        </>
        : <>
          <label>Kanji<input name="kanji" autoComplete="off" required placeholder="例：感" /></label>
          <label>Sens<input name="meaning" autoComplete="off" required placeholder="sentiment, sens" /></label>
          <div className="quick-add-row"><label>Kunyomi<input name="kunyomi" autoComplete="off" placeholder="かん" /></label><label>Onyomi<input name="onyomi" autoComplete="off" placeholder="カン" /></label></div>
        </>}
      <button className="secondary" type="submit" disabled={props.busy}>Ajouter <span aria-hidden="true">＋</span></button>
      </form>
    </details>
  )
}

function Flashcard(props: {
  card: StudyCard
  kind: CardKind
  revealed: boolean
  free?: boolean
  onToggleReveal: () => void
  onNext: () => void
  onAnswer?: (correct: boolean) => void
}) {
  const { card, kind, revealed, free = false, onToggleReveal, onNext, onAnswer } = props
  return (
    <article className="flashcard">
      <div className="card-topline"><span className="card-kind">{kinds.find((item) => item.id === kind)?.label}</span><span className="card-state">Niveau {card.state}</span></div>
      <div
        className="card-face"
        role="button"
        tabIndex={0}
        aria-label={revealed ? 'Masquer la réponse' : 'Révéler la réponse'}
        onClick={onToggleReveal}
        onKeyDown={(event) => {
          if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault()
            onToggleReveal()
          }
        }}
      >
        <p className="card-word">{cardFront(card, kind)}</p>
        {revealed
          ? <FlashcardAnswer card={card} kind={kind} />
          : <p className="reveal-hint">Cliquer pour révéler la réponse</p>}
      </div>
      {revealed && (free
          ? <button className="primary reveal-button" onClick={onNext}>Carte suivante <span aria-hidden="true">→</span></button>
          : <div className="answer-actions"><button className="secondary review-no" onClick={() => onAnswer?.(false)}>À revoir</button><button className="primary review-yes" onClick={() => onAnswer?.(true)}>Je connais <span aria-hidden="true">→</span></button></div>)}
    </article>
  )
}

function AddCardForm(props: {
  kind: 'vocabulary' | 'kanji'
  busy: boolean
  onSubmit: (event: FormEvent<HTMLFormElement>, kind: 'vocabulary' | 'kanji') => void
}) {
  const isVocabulary = props.kind === 'vocabulary'
  return (
    <details className="add-card">
      <summary>Ajouter une carte</summary>
      <form className="form-grid" onSubmit={(event) => props.onSubmit(event, props.kind)}>
        {isVocabulary
          ? <>
            <label>Mot japonais<input name="word" required /></label><label>Lecture<input name="reading" required /></label>
            <label>Niveau JLPT<input name="jlpt" placeholder="jlpt-n5" required /></label><label>Sens<input name="meaning" required /></label>
            <label className="full-width">Détails des kanji<input name="kanjis" placeholder="漢字/sens;" /></label>
            <label>Exemple japonais<textarea name="phrase_simple_jp" /></label>
            <label>Furigana<textarea name="phrase_simple_furigana" /></label>
            <label>Traduction de l’exemple<textarea name="phrase_simple_fr" /></label>
            <label>Exemple avancé<textarea name="phrase_complexe_jp" /></label>
            <label>Furigana avancé<textarea name="phrase_complexe_furigana" /></label>
            <label>Traduction avancée<textarea name="phrase_complexe_fr" /></label>
          </>
          : <>
            <label>Kanji<input name="kanji" required /></label><label>Sens<input name="meaning" required /></label>
            <label>Kunyomi<input name="kunyomi" /></label><label>Onyomi<input name="onyomi" /></label>
          </>}
        <button className="primary" type="submit" disabled={props.busy}>Ajouter à mon compte</button>
      </form>
    </details>
  )
}

function CardCollection(props: { cards: StudyCard[]; kind: CardKind; expanded?: boolean; onSelect: (card: StudyCard) => void }) {
  const [query, setQuery] = useState('')
  const visibleCards = props.cards.filter((card) => [
    cardFront(card, props.kind),
    ...cardBack(card, props.kind),
  ].join(' ').toLocaleLowerCase().includes(query.toLocaleLowerCase()))
  const search = <label className="search-field collection-search">Rechercher une carte<input type="search" value={query} onChange={(event) => setQuery(event.target.value)} placeholder="Mot, lecture ou sens" /></label>
  const legend = props.expanded && <div className="state-legend" aria-label="Légende des niveaux de mémorisation">{statusNames.map((name, level) =>
    <span key={name}><i className={`state-dot state-${level}`} aria-hidden="true" />{level} · {name}</span>)}</div>
  const grid = <div className={props.kind === 'vocabulary' ? 'collection-grid vocab-cloud' : 'collection-grid'}>
    {visibleCards.map((card) => <button
      key={card.id}
      className={props.kind === 'vocabulary' ? `vocab-pill state-${Math.min(Math.max(card.state, 0), 5)}` : 'collection-card'}
      aria-label={`${cardFront(card, props.kind)}, ${statusLabel(card.state)}`}
      title={statusLabel(card.state)}
      onClick={() => props.onSelect(card)}
    >
      <strong>{cardFront(card, props.kind)}</strong>{!props.expanded && <span>{cardBack(card, props.kind)[0] || ''}</span>}
    </button>)}
    {!visibleCards.length && <EmptyState text={props.cards.length ? 'Aucun mot ne correspond à cette recherche.' : 'Votre collection est vide. Ajoutez un mot pour commencer.'} />}
  </div>

  return (
    props.expanded
      ? <section className="collection home-collection" aria-labelledby="vocabulary-heading">
        <h2 className="collection-title" id="vocabulary-heading">Vocabulaire <span>{props.cards.length}</span></h2>
        {search}
        {legend}
        {grid}
      </section>
      : <details className="collection">
        <summary>Parcourir la collection <span>{props.cards.length}</span></summary>
        {search}
        {grid}
      </details>
  )
}

function LyricsForm(props: { lyrics: Lyrics | null; onCancel: () => void; onSubmit: (event: FormEvent<HTMLFormElement>) => void }) {
  return (
    <details className="add-card" open>
      <summary>{props.lyrics ? 'Modifier les paroles' : 'Ajouter des paroles'}</summary>
      <form className="lyrics-form" onSubmit={props.onSubmit}>
        <label>Titre<input name="title" defaultValue={props.lyrics?.title || ''} required /></label>
        <label>Tags<input name="tags" defaultValue={props.lyrics?.tags || ''} /></label>
        <label>Texte original<textarea name="original" defaultValue={props.lyrics?.original || ''} required /></label>
        <label>Texte affiché<textarea name="original_print" defaultValue={props.lyrics?.original_print || ''} /></label>
        <label>Romaji<textarea name="romaji" defaultValue={props.lyrics?.romaji || ''} required /></label>
        <label>Romaji affiché<textarea name="romaji_print" defaultValue={props.lyrics?.romaji_print || ''} /></label>
        <div className="form-actions"><button className="primary" type="submit">Enregistrer</button>{props.lyrics && <button className="subtle" type="button" onClick={props.onCancel}>Annuler</button>}</div>
      </form>
    </details>
  )
}

type LyricsHighlightState = {
  hoveredIndex: string | null
  selectedIndex: string | null
  onHoverIndex: (index: string | null) => void
  onSelectIndex: (index: string | null) => void
}

function renderLegacyLyricsNode(node: Node, key: string, highlight: LyricsHighlightState): ReactNode {
  if (node.nodeType === Node.TEXT_NODE) return node.textContent
  if (!(node instanceof Element)) return null

  const tag = node.tagName.toLocaleLowerCase()
  const children = Array.from(node.childNodes).map((child, index) =>
    renderLegacyLyricsNode(child, `${key}-${index}`, highlight),
  )

  if (tag === 'span' && node.classList.contains('lyr_words')) {
    const index = Array.from(node.classList).find((name) => /^\d+$/.test(name)) || null
    const type = ['kanji', 'hiragana', 'katakana', 'nope'].find((name) => node.classList.contains(name)) || 'nope'
    if (index) {
      const selected = highlight.selectedIndex === index
      const active = selected || highlight.hoveredIndex === index
      return <button
        className={`lyric-token ${type}${active ? ' active' : ''}${selected ? ' selected' : ''}`}
        type="button"
        title={node.getAttribute('title') || undefined}
        aria-pressed={selected}
        key={key}
        onMouseEnter={() => highlight.onHoverIndex(index)}
        onMouseLeave={() => highlight.onHoverIndex(null)}
        onFocus={() => highlight.onHoverIndex(index)}
        onBlur={() => highlight.onHoverIndex(null)}
        onClick={() => highlight.onSelectIndex(selected ? null : index)}
      >
        {children}
      </button>
    }
  }

  switch (tag) {
    case 'table': return <table className="lyrics-markup-table" key={key}>{children}</table>
    case 'tbody': return <tbody key={key}>{children}</tbody>
    case 'tr': return <tr key={key}>{children}</tr>
    case 'td': return <td key={key}>{children}</td>
    case 'span': return <span key={key}>{children}</span>
    case 'ruby': return <ruby key={key}>{children}</ruby>
    case 'rt': return <rt key={key}>{children}</rt>
    case 'br': return <br key={key} />
    default: return <span key={key}>{children}</span>
  }
}

function LyricsMarkup(props: { value: string; highlight: LyricsHighlightState }) {
  const nodes = useMemo(() => {
    const parsedDocument = new DOMParser().parseFromString(props.value, 'text/html')
    return Array.from(parsedDocument.body.childNodes)
  }, [props.value])
  return <>{nodes.map((node, index) =>
    renderLegacyLyricsNode(node, `lyrics-${index}`, props.highlight),
  )}</>
}

function LyricsItem(props: { song: Lyrics; canEdit: boolean; onEdit: () => void }) {
  const [displayMode, setDisplayMode] = useState<'formatted' | 'plain'>('formatted')
  const [hoveredIndex, setHoveredIndex] = useState<string | null>(null)
  const [selectedIndex, setSelectedIndex] = useState<string | null>(null)
  const hasFormattedText = Boolean(props.song.original_print || props.song.romaji_print)
  const highlight: LyricsHighlightState = {
    hoveredIndex,
    selectedIndex,
    onHoverIndex: setHoveredIndex,
    onSelectIndex: setSelectedIndex,
  }

  function toggleDisplayMode() {
    setDisplayMode((current) => current === 'formatted' ? 'plain' : 'formatted')
    setHoveredIndex(null)
    setSelectedIndex(null)
  }

  return (
    <article className="lyrics-item">
      <div><h3>{props.song.title}</h3><p>{props.song.tags}</p></div>
      <details>
        <summary>Afficher</summary>
        {hasFormattedText && <button className="secondary lyrics-display-toggle" type="button" onClick={toggleDisplayMode}>
          {displayMode === 'formatted' ? 'Afficher le texte brut' : 'Afficher la version préparée'}
        </button>}
        <div className="lyrics-reading-grid">
          <div className="lyrics-reading-block">
            <h4>日本語</h4>
            {displayMode === 'formatted' && props.song.original_print
              ? <div className="japanese-text"><LyricsMarkup value={props.song.original_print} highlight={highlight} /></div>
              : <p className="japanese-text lyrics-plain">{props.song.original}</p>}
          </div>
          <div className="lyrics-reading-block">
            <h4>Romaji</h4>
            {displayMode === 'formatted' && props.song.romaji_print
              ? <div className="lyrics-plain"><LyricsMarkup value={props.song.romaji_print} highlight={highlight} /></div>
              : <p className="lyrics-plain">{props.song.romaji}</p>}
          </div>
        </div>
      </details>
      {props.canEdit && <button className="subtle" onClick={props.onEdit}>Modifier</button>}
    </article>
  )
}

function EmptyState({ text }: { text: string }) {
  return <div className="empty-state"><span>ō</span><p>{text}</p></div>
}

function toMessage(error: unknown): string {
  if (error instanceof ApiError) return error.message
  if (error instanceof TypeError) return 'Impossible de joindre l’API Tangochou. Vérifiez la connexion et la configuration du service.'
  return 'Une erreur inattendue est survenue.'
}

export default App
