const TVMAZE_SEARCH_URL = "https://api.tvmaze.com/search/shows?q="
const JIKAN_SEARCH_URL = "https://api.jikan.moe/v4/anime?q="
const JIKAN_TOP_URL = "https://api.jikan.moe/v4/top/anime"
const TOKEN_STORAGE_KEY = "flipplay_jwt_token"
const ROLE_STORAGE_KEY = "flipplay_user_role"
const AUTH_NOTICE_KEY = "flipplay_auth_notice"
const API_BASE_URL = (import.meta.env.VITE_API_BASE_URL || "").replace(/\/+$/, "")

const state = {
  sourceTab: "community", // 'community' | 'live'
  communityStories: [],
  liveAnime: [],
  query: "",
  aura: "all",
  loading: true,
  error: "",
  token: localStorage.getItem(TOKEN_STORAGE_KEY) || "",
  role: localStorage.getItem(ROLE_STORAGE_KEY) || "",
  user: null,
  tokenMeta: null,
  storageSummary: null,
  communityError: "",
}

// DOM Elements
const animeGrid = document.querySelector("#anime-grid")
const catalogStatus = document.querySelector("#catalog-status")
const resultCount = document.querySelector("#result-count")
const dataSource = document.querySelector("#data-source")
const searchInput = document.querySelector("#search-input")
const auraFilters = document.querySelector("#aura-filters")
const heroMarqueeTrack = document.querySelector("#hero-marquee-track")
const toastContainer = document.querySelector("#toast-container")

// Auth & Studio DOM
const authModal = document.querySelector("#auth-modal")
const authModalTitle = document.querySelector("#auth-modal-title")
const authError = document.querySelector("#auth-error")
const loginForm = document.querySelector("#login-form")
const registerForm = document.querySelector("#register-form")
const navGuestActions = document.querySelector("#nav-guest-actions")
const navUserActions = document.querySelector("#nav-user-actions")
const navUserName = document.querySelector("#nav-user-name")
const navUserRole = document.querySelector("#nav-user-role")
const navUserAvatar = document.querySelector("#nav-user-avatar")
const navUserInitials = document.querySelector("#nav-user-initials")
const mobileAuthBtn = document.querySelector("#mobile-auth-btn")
const mobileLogoutBtn = document.querySelector("#mobile-logout-btn")
const studioGuestPanel = document.querySelector("#studio-guest-panel")
const studioUserPanel = document.querySelector("#studio-user-panel")
const studioAuthPanel = document.querySelector("#studio-auth-panel")

// Story Upload Form DOM
const storyUploadForm = document.querySelector("#story-upload-form")
const storyEditId = document.querySelector("#story-edit-id")
const storyFormHeading = document.querySelector("#story-form-heading")
const cancelEditBtn = document.querySelector("#cancel-edit-btn")
const storySubmitBtn = document.querySelector("#story-submit-btn")
const storyPosterInput = document.querySelector("#story-poster")
const posterPreviewWrap = document.querySelector("#poster-preview-wrap")
const posterPreviewImg = document.querySelector("#poster-preview-img")
const posterPreviewName = document.querySelector("#poster-preview-name")
const storyFormErrors = document.querySelector("#story-form-errors")

// Profile & JWT DOM
const profileForm = document.querySelector("#profile-form")
const profileNameInput = document.querySelector("#profile-name-input")
const profileBioInput = document.querySelector("#profile-bio-input")
const profileEmailDisplay = document.querySelector("#profile-email-display")
const profileAvatarImg = document.querySelector("#profile-avatar-img")
const profileAvatarFallback = document.querySelector("#profile-avatar-fallback")
const profileAvatarInput = document.querySelector("#profile-avatar-input")
const deleteAvatarBtn = document.querySelector("#delete-avatar-btn")

const jwtAlgo = document.querySelector("#jwt-algo")
const jwtExp = document.querySelector("#jwt-exp")
const jwtTokenPreview = document.querySelector("#jwt-token-preview")

const statPublicCount = document.querySelector("#stat-public-count")
const statPrivateCount = document.querySelector("#stat-private-count")
const statTotalKb = document.querySelector("#stat-total-kb")
const storageFileList = document.querySelector("#storage-file-list")

// Helpers
const escapeHtml = (value = "") =>
  String(value)
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;")

const formatBytes = (bytes = 0) => {
  if (!bytes) return "0 KB"
  if (bytes < 1024) return `${bytes} B`
  if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`
  return `${(bytes / (1024 * 1024)).toFixed(2)} MB`
}

const getInitials = (name = "FP") =>
  name
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() || "")
    .join("") || "FP"

const showToast = (message, type = "success") => {
  if (!toastContainer) return
  const toast = document.createElement("div")
  const tone =
    type === "error"
      ? "border-[#ff7455]/50 bg-[#1f1210]/95 text-[#ffb4a2]"
      : "border-[#c8ff3d]/45 bg-[#15180f]/95 text-[#e9ffad]"
  toast.className = `pointer-events-auto rounded-2xl border px-4 py-3 text-xs font-semibold shadow-2xl backdrop-blur-md transition-all duration-300 ${tone}`
  toast.textContent = message
  toastContainer.appendChild(toast)
  setTimeout(() => {
    toast.classList.add("opacity-0", "translate-y-2")
    setTimeout(() => toast.remove(), 300)
  }, 3600)
}

const apiUrl = (path) => `${API_BASE_URL}${path.startsWith("/") ? path : `/${path}`}`
const apiAssetUrl = (path = "") => (/^https?:\/\//i.test(path) ? path : apiUrl(path))

const handleExpiredSession = () => {
  setToken("")
  state.user = null
  state.role = ""
  state.tokenMeta = null
  sessionStorage.setItem(AUTH_NOTICE_KEY, "Sesi berakhir atau token tidak valid. Silakan login kembali.")
  renderAuthUI()

  if (window.location.pathname !== "/login") {
    const intendedPath = window.location.pathname === "/creator-studio" ? "/creator-studio" : "/"
    redirectToLogin("Sesi berakhir atau token tidak valid. Silakan login kembali.", intendedPath, "session-expired")
  } else {
    authError.textContent = sessionStorage.getItem(AUTH_NOTICE_KEY)
    authError.classList.remove("hidden")
  }
}

const apiFetch = async (url, options = {}) => {
  const headers = new Headers(options.headers || {})
  headers.set("Accept", "application/json")
  if (state.token) {
    headers.set("Authorization", `Bearer ${state.token}`)
  }
  if (options.body && !(options.body instanceof FormData) && !headers.has("Content-Type")) {
    headers.set("Content-Type", "application/json")
  }

  const response = await fetch(apiUrl(url), { ...options, headers })
  const isJson = response.headers.get("content-type")?.includes("application/json")
  const payload = isJson ? await response.json() : null

  if (!response.ok) {
    if (response.status === 401 && state.token && !url.endsWith("/api/auth/logout")) {
      handleExpiredSession()
    }
    const firstValidationError = payload?.errors
      ? Object.values(payload.errors).flat()[0]
      : null
    const err = new Error(firstValidationError || payload?.message || `HTTP ${response.status}`)
    err.status = response.status
    err.payload = payload
    throw err
  }

  return payload
}

// Scroll Reveal
const observeReveals = () => {
  const elements = document.querySelectorAll("[data-scroll-reveal]:not(.is-visible)")
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    elements.forEach((element) => element.classList.add("is-visible"))
    return
  }

  const observer = new IntersectionObserver(
    (entries) =>
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible")
          observer.unobserve(entry.target)
        }
      }),
    { threshold: 0.1, rootMargin: "0px 0px -30px" },
  )
  elements.forEach((element) => observer.observe(element))
}

// Auth State Management
const setToken = (token) => {
  state.token = token || ""
  if (state.token) {
    localStorage.setItem(TOKEN_STORAGE_KEY, state.token)
  } else {
    localStorage.removeItem(TOKEN_STORAGE_KEY)
    localStorage.removeItem(ROLE_STORAGE_KEY)
  }
}

const setRole = (role) => {
  state.role = role || ""
  if (state.role) localStorage.setItem(ROLE_STORAGE_KEY, state.role)
  else localStorage.removeItem(ROLE_STORAGE_KEY)
}

const redirectToLogin = (message, intendedPath = "/creator-studio", reason = "auth-required") => {
  sessionStorage.setItem(AUTH_NOTICE_KEY, message)
  window.location.replace(`/login?redirect=${encodeURIComponent(intendedPath)}&reason=${reason}`)
}

const openAuthModal = (tab = "login") => {
  authModal.classList.remove("hidden")
  authModal.classList.add("flex")
  switchAuthTab(tab)
}

const closeAuthModal = () => {
  authModal.classList.add("hidden")
  authModal.classList.remove("flex")
  authError.classList.add("hidden")
  authError.textContent = ""
}

const switchAuthTab = (tab) => {
  const isLogin = tab === "login"
  authModalTitle.textContent = isLogin ? "Masuk ke FlipPlay" : "Daftar Akun FlipPlay"
  loginForm.classList.toggle("hidden", !isLogin)
  registerForm.classList.toggle("hidden", isLogin)
  authError.classList.add("hidden")

  document.querySelectorAll(".auth-tab").forEach((btn) => {
    const active = btn.dataset.authTab === tab
    btn.classList.toggle("bg-[#c8ff3d]", active)
    btn.classList.toggle("text-[#10110d]", active)
    btn.classList.toggle("font-bold", active)
    btn.classList.toggle("text-white/65", !active)
  })
}

const renderAuthUI = () => {
  const loggedIn = Boolean(state.user && state.token)
  const isCreator = loggedIn && state.user.role === "creator"

  navGuestActions.classList.toggle("hidden", loggedIn)
  navGuestActions.classList.toggle("flex", !loggedIn)
  navUserActions.classList.toggle("hidden", !loggedIn)
  navUserActions.classList.toggle("flex", loggedIn)
  studioGuestPanel.classList.toggle("hidden", loggedIn)
  studioUserPanel.classList.toggle("hidden", !loggedIn || isCreator)
  studioAuthPanel.classList.toggle("hidden", !isCreator)
  document.querySelectorAll("[data-creator-nav]").forEach((link) => link.classList.toggle("hidden", !isCreator))

  if (mobileAuthBtn) {
    mobileAuthBtn.textContent = loggedIn ? `Akun (${state.user.name})` : "Masuk / Daftar JWT"
    mobileAuthBtn.classList.toggle("hidden", loggedIn)
  }
  mobileLogoutBtn?.classList.toggle("hidden", !loggedIn)

  if (!loggedIn) {
    renderCatalog()
    return
  }

  const user = state.user
  navUserName.textContent = user.name
  navUserRole.textContent = user.role === "creator" ? "CREATOR · JWT Aktif" : "USER · JWT Aktif"
  navUserInitials.textContent = getInitials(user.name)
  profileNameInput.value = user.name || ""
  profileBioInput.value = user.bio || ""
  profileEmailDisplay.textContent = user.email || ""
  profileAvatarFallback.textContent = getInitials(user.name)

  if (user.avatar_url) {
    const cacheBusted = `${apiAssetUrl(user.avatar_url)}?t=${Date.now()}`
    navUserAvatar.src = cacheBusted
    navUserAvatar.classList.remove("hidden")
    navUserInitials.classList.add("hidden")
    profileAvatarImg.src = cacheBusted
    profileAvatarImg.classList.remove("hidden")
    profileAvatarFallback.classList.add("hidden")
    deleteAvatarBtn.classList.remove("hidden")
  } else {
    navUserAvatar.classList.add("hidden")
    navUserInitials.classList.remove("hidden")
    profileAvatarImg.classList.add("hidden")
    profileAvatarFallback.classList.remove("hidden")
    deleteAvatarBtn.classList.add("hidden")
  }

  // JWT Metadata
  jwtAlgo.textContent = state.tokenMeta?.algorithm || "HS256"
  if (state.tokenMeta?.expires_at) {
    const expDate = new Date(state.tokenMeta.expires_at * 1000)
    jwtExp.textContent = expDate.toLocaleString("id-ID", {
      hour: "2-digit",
      minute: "2-digit",
      day: "2-digit",
      month: "short",
    })
  } else {
    jwtExp.textContent = "60 menit (aktif)"
  }
  jwtTokenPreview.textContent = `${state.token.slice(0, 34)}...${state.token.slice(-12)}`

  renderCatalog()
}

const loadStorageSummary = async () => {
  if (!state.token || state.user?.role !== "creator") return
  storageFileList.innerHTML = `
    <div class="col-span-full animate-pulse rounded-xl border border-white/10 p-5 text-center text-xs text-white/45">
      Memuat ringkasan file...
    </div>`
  try {
    const res = await apiFetch("/api/storage/summary")
    state.storageSummary = res
    statPublicCount.textContent = res.summary.public_file_count
    statPrivateCount.textContent = res.summary.private_file_count
    statTotalKb.textContent = `${res.summary.total_kb} KB`

    const allFiles = [...res.files.public, ...res.files.private]
    if (!allFiles.length) {
      storageFileList.innerHTML = `
        <div class="col-span-full rounded-xl border border-dashed border-white/15 p-5 text-center text-xs text-white/45">
          Belum ada file yang diunggah pada akun ini. Unggah avatar atau poster cerita di atas.
        </div>`
      return
    }

    storageFileList.innerHTML = allFiles
      .map((file) => {
        const isPublic = file.disk === "public"
        const badgeClass = isPublic
          ? "bg-[#c8ff3d]/15 text-[#c8ff3d]"
          : "bg-white/10 text-white/80"
        const actionBtn = isPublic
          ? `<a href="${escapeHtml(apiAssetUrl(file.url))}" target="_blank" rel="noreferrer" class="text-[11px] font-semibold text-[#c8ff3d] hover:underline">Buka URL ↗</a>`
          : `<button type="button" data-download-story="${file.story_id}" data-download-name="${escapeHtml(file.original_name)}" class="text-[11px] font-semibold text-[#c8ff3d] hover:underline">Unduh (JWT) ↓</button>`

        return `
          <div class="flex flex-col justify-between gap-2 rounded-xl border border-white/10 bg-white/[0.03] p-3.5">
            <div class="flex items-start justify-between gap-2">
              <span class="rounded-full px-2 py-0.5 font-mono text-[10px] uppercase ${badgeClass}">${escapeHtml(file.disk)}</span>
              <span class="font-mono text-[10px] text-white/45">${formatBytes(file.size_bytes)}</span>
            </div>
            <div class="min-w-0">
              <p class="truncate text-xs font-bold text-white">${escapeHtml(file.original_name)}</p>
              <p class="truncate font-mono text-[10px] text-white/40">${escapeHtml(file.path)}</p>
            </div>
            <div class="flex items-center justify-between pt-1">
              <span class="font-mono text-[10px] uppercase text-white/45">${escapeHtml(file.category)}</span>
              ${actionBtn}
            </div>
          </div>`
      })
      .join("")
  } catch (err) {
    if (err.status !== 401) showToast(err.message || "Gagal memuat ringkasan storage.", "error")
  }
}

const syncSession = async () => {
  if (!state.token) {
    setRole("")
    state.user = null
    state.tokenMeta = null
    renderAuthUI()
    return false
  }

  try {
    const res = await apiFetch("/api/auth/me")
    state.user = res.user
    setRole(res.user.role)
    state.tokenMeta = res.token_meta
    renderAuthUI()
    if (res.user.role === "creator") await loadStorageSummary()
    return true
  } catch (err) {
    setToken("")
    state.user = null
    state.role = ""
    state.tokenMeta = null
    renderAuthUI()
    if (err.status !== 401) showToast(err.message || "Gagal memeriksa sesi login.", "error")
    return false
  }
}

// Catalog Rendering
const updateAuraButtons = () => {
  document.querySelectorAll(".aura-button").forEach((button) => {
    const active = button.dataset.aura === state.aura
    button.setAttribute("aria-pressed", String(active))
    button.classList.toggle("border-[#c8ff3d]", active)
    button.classList.toggle("bg-[#c8ff3d]", active)
    button.classList.toggle("text-[#10110d]", active)
    button.classList.toggle("border-white/15", !active)
    button.classList.toggle("text-white/60", !active)
  })
}

const updateSourceTabs = () => {
  document.querySelectorAll(".source-tab").forEach((btn) => {
    const active = btn.dataset.sourceTab === state.sourceTab
    btn.classList.toggle("bg-[#c8ff3d]", active)
    btn.classList.toggle("text-[#10110d]", active)
    btn.classList.toggle("font-bold", active)
    btn.classList.toggle("text-white/65", !active)
    btn.classList.toggle("font-semibold", !active)
  })
}

const skeletonTemplate = () =>
  Array.from(
    { length: 5 },
    (_, index) => `
      <div class="animate-pulse" aria-hidden="true" data-skeleton="${index}">
        <div class="aspect-[3/4] rounded-[1.5rem] bg-white/10"></div>
        <div class="mt-4 h-3 w-16 rounded-full bg-white/10"></div>
        <div class="mt-3 h-5 w-4/5 rounded-full bg-white/10"></div>
      </div>`,
  ).join("")

const communityCardTemplate = (story, index) => {
  const genres = Array.isArray(story.genres) ? story.genres.join(" · ") : "Curated"
  const isOwner =
    state.user?.role === "creator" && Number(state.user.id) === Number(story.user_id)
  const curatorName = story.user?.name || "Kurator FlipPlay"

  return `
    <article class="reveal-item media-card group flex min-w-0 flex-col" data-scroll-reveal>
      <div class="relative aspect-[3/4] overflow-hidden rounded-[1.5rem] border border-white/10 bg-white/5">
        <img src="${escapeHtml(apiAssetUrl(story.poster_url))}" alt="Poster ${escapeHtml(story.title)}" loading="lazy"
          class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-black/15"></div>
        <div class="absolute left-3 top-3 rounded-full bg-black/70 px-2.5 py-1 font-mono text-[10px] text-[#c8ff3d] backdrop-blur">
          #${String(index + 1).padStart(2, "0")} · STORAGE
        </div>
        <div class="absolute bottom-3 left-3 rounded-full bg-[#c8ff3d] px-2.5 py-1 text-xs font-bold text-[#10110d]">
          SCORE ${Number(story.score || 8.0).toFixed(1)}
        </div>
        ${
          story.has_attachment
            ? `<button type="button" data-download-story="${story.id}" data-download-name="${escapeHtml(story.attachment_original_name || "guide.txt")}"
                title="Unduh lampiran panduan (Private Storage + JWT)"
                class="absolute bottom-3 right-3 rounded-full border border-white/25 bg-black/75 px-2.5 py-1 font-mono text-[10px] font-bold text-white backdrop-blur transition hover:border-[#c8ff3d] hover:text-[#c8ff3d]">
                ↓ Guide
              </button>`
            : ""
        }
      </div>

      <div class="flex flex-1 flex-col pt-4">
        <div class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-white/40">
          <span>${escapeHtml(story.type || "Anime")}</span>
          <span class="size-1 rounded-full bg-[#c8ff3d]"></span>
          <span>${story.episodes ?? "?"} ep</span>
        </div>
        <h3 class="mt-2 line-clamp-2 text-base font-bold leading-5 tracking-[-0.025em] transition-colors group-hover:text-[#c8ff3d] sm:text-lg sm:leading-6">
          ${escapeHtml(story.title)}
        </h3>
        <p class="mt-1.5 line-clamp-2 text-xs leading-5 text-white/50">${escapeHtml(story.synopsis)}</p>
        <p class="mt-2 truncate text-[11px] text-white/35">${escapeHtml(genres)} · oleh ${escapeHtml(curatorName)}</p>

        ${
          isOwner
            ? `<div class="mt-3 flex gap-2 border-t border-white/10 pt-3">
                <button type="button" data-edit-story="${story.id}"
                  class="flex-1 rounded-full border border-white/15 py-1.5 text-[11px] font-semibold text-white/75 transition hover:border-[#c8ff3d] hover:text-[#c8ff3d]">
                  Edit
                </button>
                <button type="button" data-delete-story="${story.id}"
                  class="flex-1 rounded-full border border-[#ff7455]/35 py-1.5 text-[11px] font-semibold text-[#ff927a] transition hover:bg-[#ff7455]/15">
                  Hapus
                </button>
              </div>`
            : ""
        }
      </div>
    </article>`
}

const liveCardTemplate = (item, index) => {
  const title = item.title_english || item.title
  const image = item.images?.webp?.large_image_url || item.images?.webp?.image_url || ""
  const genres = item.genres?.map((genre) => genre.name).join(" · ") || item.status

  return `
    <article class="reveal-item media-card group min-w-0" data-scroll-reveal>
      <a href="${escapeHtml(item.url)}" target="_blank" rel="noreferrer" class="block" aria-label="Buka detail ${escapeHtml(title)}">
        <div class="relative aspect-[3/4] overflow-hidden rounded-[1.5rem] border border-white/10 bg-white/5">
          <img src="${escapeHtml(image)}" alt="Poster ${escapeHtml(title)}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/10"></div>
          <div class="absolute left-3 top-3 rounded-full bg-black/65 px-2.5 py-1 font-mono text-[10px] text-white/80 backdrop-blur">#${String(index + 1).padStart(2, "0")}</div>
          <div class="absolute bottom-3 left-3 rounded-full bg-[#c8ff3d] px-2.5 py-1 text-xs font-bold text-[#10110d]">SCORE ${item.score?.toFixed(1) ?? "N/A"}</div>
          <span class="absolute bottom-3 right-3 grid size-9 place-items-center rounded-full bg-white text-[#10110d] opacity-0 transition-all group-hover:-translate-y-1 group-hover:opacity-100" aria-hidden="true">↗</span>
        </div>
        <div class="pt-4">
          <div class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-wider text-white/40">
            <span>${escapeHtml(item.type || "Anime")}</span><span class="size-1 rounded-full bg-[#c8ff3d]"></span><span>${item.episodes ?? "?"} episode</span>
          </div>
          <h3 class="mt-2 line-clamp-2 text-base font-bold leading-5 tracking-[-0.025em] transition-colors group-hover:text-[#c8ff3d] sm:text-lg sm:leading-6">${escapeHtml(title)}</h3>
          <p class="mt-2 truncate text-xs text-white/35">${escapeHtml(genres)}</p>
        </div>
      </a>
    </article>`
}

const emptyTemplate = () => `
  <div class="col-span-full rounded-[2rem] border border-dashed border-white/20 px-6 py-16 text-center">
    <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#c8ff3d]">No matching signal</p>
    <h3 class="mt-4 text-2xl font-bold">Vibe-nya belum ditemukan.</h3>
    <p class="mt-3 text-sm text-white/50">Coba judul lain, ubah Aura, atau unggah cerita baru di Studio Kurasi.</p>
    <button id="reset-search" type="button" class="mt-7 border-b border-[#c8ff3d] pb-1 text-sm font-semibold text-[#c8ff3d]">Reset pencarian</button>
  </div>`

const getFilteredCommunity = () => {
  const query = state.query.trim().toLowerCase()
  return state.communityStories
    .filter((story) =>
      !query
        ? true
        : [story.title, story.synopsis, story.type]
            .filter(Boolean)
            .some((field) => field.toLowerCase().includes(query)),
    )
    .filter((story) => (state.aura === "all" ? true : story.aura === state.aura))
}

const getFilteredLive = () => {
  const query = state.query.trim().toLowerCase()
  return state.liveAnime
    .filter((item) =>
      !query
        ? true
        : [item.title, item.title_english]
            .filter(Boolean)
            .some((title) => title.toLowerCase().includes(query)),
    )
    .filter((item) => {
      const genres = (item.genres || []).map((g) => g.name)
      if (state.aura === "high-energy") return genres.some((g) => ["Action", "Adventure", "Sports"].includes(g))
      if (state.aura === "melancholy")
        return genres.some((g) => ["Drama", "Romance", "Psychological", "Supernatural"].includes(g))
      if (state.aura === "binge-mode") return (item.episodes ?? 0) >= 20
      return true
    })
}

const renderHeroMarquee = () => {
  if (!heroMarqueeTrack) return
  const communityPosters = state.communityStories.map((s) => ({
    title: s.title,
    img: apiAssetUrl(s.poster_url),
    score: Number(s.score || 8.5).toFixed(1),
  }))
  const livePosters = state.liveAnime
    .slice(0, 6)
    .map((item) => ({
      title: item.title_english || item.title,
      img: item.images?.webp?.large_image_url || item.images?.webp?.image_url || "",
      score: item.score?.toFixed(1) ?? "8.0",
    }))
    .filter((x) => x.img)

  const items = [...communityPosters, ...livePosters].slice(0, 10)
  if (!items.length) return
  const combined = [...items, ...items]

  heroMarqueeTrack.innerHTML = combined
    .map(
      (item) => `
      <a href="#jelajahi" class="group relative block h-44 w-32 shrink-0 overflow-hidden rounded-2xl border border-white/10 bg-white/5 transition-transform duration-300 hover:scale-105" title="${escapeHtml(item.title)}">
        <img src="${escapeHtml(item.img)}" alt="${escapeHtml(item.title)}" class="h-full w-full object-cover" loading="lazy" />
        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent opacity-80 transition-opacity group-hover:opacity-95"></div>
        <div class="absolute bottom-2 left-2 right-2">
          <span class="inline-block rounded-full bg-[#c8ff3d] px-1.5 py-0.5 text-[9px] font-bold text-[#10110d]">★ ${escapeHtml(item.score)}</span>
          <p class="mt-1 line-clamp-1 text-[11px] font-bold text-white transition-colors group-hover:text-[#c8ff3d]">${escapeHtml(item.title)}</p>
        </div>
      </a>`,
    )
    .join("")
}

const renderCatalog = () => {
  updateAuraButtons()
  updateSourceTabs()

  if (state.loading) {
    resultCount.textContent = "Memuat sinyal katalog..."
    dataSource.textContent = ""
    catalogStatus.innerHTML = state.communityError
      ? `<div class="mb-7 rounded-[1.5rem] border border-[#ff7455]/35 bg-[#ff7455]/10 px-5 py-4 text-sm text-[#ffb4a2]" role="alert">${escapeHtml(state.communityError)}</div>`
      : ""
    animeGrid.innerHTML = skeletonTemplate()
    return
  }

  if (state.sourceTab === "community") {
    const items = getFilteredCommunity()
    resultCount.textContent = `${items.length} cerita komunitas di Laravel Storage`
    dataSource.textContent = "Disajikan dari SQLite + Laravel Public/Private Storage"
    catalogStatus.innerHTML = ""
    animeGrid.innerHTML = items.length ? items.map(communityCardTemplate).join("") : emptyTemplate()
  } else {
    const items = getFilteredLive()
    resultCount.textContent = `${items.length} judul ditemukan (Live API)`
    dataSource.textContent = state.error ? "Koneksi API eksternal terputus" : "Data live oleh TVMaze & Jikan API"
    catalogStatus.innerHTML = state.error
      ? `<div class="mb-7 flex flex-col gap-4 rounded-[1.5rem] border border-[#ff7455]/35 bg-[#ff7455]/10 px-5 py-5 sm:flex-row sm:items-center sm:justify-between" role="alert">
          <div><p class="font-mono text-[10px] uppercase tracking-[0.2em] text-[#ff927a]">Backup signal active</p><p class="mt-2 text-sm leading-6 text-white/65">${escapeHtml(state.error)}</p></div>
          <button id="retry-api" type="button" class="shrink-0 self-start rounded-full bg-[#f4f4ed] px-5 py-2.5 text-xs font-bold text-[#10110d] transition-transform hover:-translate-y-0.5 sm:self-auto">Coba API lagi</button>
        </div>`
      : ""
    animeGrid.innerHTML = items.length ? items.map(liveCardTemplate).join("") : emptyTemplate()
  }

  renderHeroMarquee()
  observeReveals()
}

// Data Loading
const loadCommunityStories = async () => {
  state.loading = true
  if (state.sourceTab === "community") renderCatalog()
  try {
    const res = await apiFetch("/api/stories")
    state.communityStories = res.data || []
    state.communityError = ""
  } catch (err) {
    state.communityStories = []
    state.communityError = err.message || "Gagal memuat konten FlipPlay."
  } finally {
    state.loading = false
    if (state.sourceTab === "community") {
      renderCatalog()
    } else {
      renderHeroMarquee()
    }
  }
}

const loadLiveAnime = async (searchQuery = "") => {
  if (state.sourceTab === "live") {
    state.loading = true
    state.error = ""
    renderCatalog()
  }

  const controller = new AbortController()
  const timeout = window.setTimeout(() => controller.abort(), 5000)
  const query = searchQuery.trim()
  const tvmazeUrl = query ? `${TVMAZE_SEARCH_URL}${encodeURIComponent(query)}` : `${TVMAZE_SEARCH_URL}anime`
  const jikanUrl = query ? `${JIKAN_SEARCH_URL}${encodeURIComponent(query)}` : JIKAN_TOP_URL

  try {
    const response = await fetch(tvmazeUrl, { signal: controller.signal })
    if (!response.ok) throw new Error(`TVMaze status ${response.status}`)
    const payload = await response.json()

    if (Array.isArray(payload) && payload.length > 0) {
      state.liveAnime = payload.map((entry) => {
        const show = entry.show || entry
        const rating = show.rating?.average || 7.5 + (show.id % 20) / 10
        return {
          mal_id: show.id,
          title: show.name,
          title_english: show.name,
          url: show.url || `https://www.tvmaze.com/shows/${show.id}`,
          images: {
            webp: {
              large_image_url: show.image?.original || show.image?.medium || "",
              image_url: show.image?.medium || show.image?.original || "",
            },
          },
          score: Number(rating.toFixed(1)),
          episodes: show.weight ? Math.max(12, Math.round(show.weight / 3)) : 12,
          type: show.type || "Anime",
          status: show.status || "Finished Airing",
          genres: (show.genres && show.genres.length > 0 ? show.genres : ["Anime", "Action", "Drama"]).map((name) => ({
            name,
          })),
        }
      })
    } else {
      state.liveAnime = []
    }
  } catch {
    try {
      const jikanRes = await fetch(jikanUrl)
      if (!jikanRes.ok) throw new Error(`Jikan status ${jikanRes.status}`)
      const jikanData = await jikanRes.json()
      state.liveAnime = jikanData.data ?? []
    } catch {
      state.liveAnime = []
      state.error = "Gagal memuat data dari API publik. Anda tetap bisa menjelajahi Koleksi Komunitas di Laravel Storage."
    }
  } finally {
    window.clearTimeout(timeout)
    if (state.sourceTab === "live") {
      state.loading = false
      renderCatalog()
    } else {
      renderHeroMarquee()
    }
  }
}

// Story Form Edit Reset
const resetStoryForm = () => {
  storyUploadForm.reset()
  clearFieldErrors(storyUploadForm)
  storyFormErrors.classList.add("hidden")
  storyFormErrors.textContent = ""
  storyEditId.value = ""
  storyFormHeading.textContent = "Unggah Cerita & Poster Baru"
  storySubmitBtn.textContent = "Unggah ke Storage ↗"
  cancelEditBtn.classList.add("hidden")
  storyPosterInput.required = true
  posterPreviewWrap.classList.add("hidden")
  posterPreviewWrap.classList.remove("flex")
}

const clearFieldErrors = (form) => {
  form.querySelectorAll("[data-field-error]").forEach((message) => message.remove())
  form.querySelectorAll("[data-field-error-input]").forEach((input) => {
    input.classList.remove("border-[#ff7455]")
    delete input.dataset.fieldErrorInput
  })
}

const renderFieldErrors = (form, errors = {}) => {
  clearFieldErrors(form)
  Object.entries(errors).forEach(([field, messages]) => {
    const input = form.elements.namedItem(field)
    if (!(input instanceof HTMLElement)) return
    input.classList.add("border-[#ff7455]")
    input.dataset.fieldErrorInput = "true"
    const wrapper = input.closest("label") || input.parentElement
    const message = document.createElement("p")
    message.dataset.fieldError = "true"
    message.className = "mt-1.5 text-xs leading-5 text-[#ff927a]"
    message.textContent = Array.isArray(messages) ? messages.join(" ") : String(messages)
    wrapper?.append(message)
  })
}

const setButtonBusy = (button, busy, loadingLabel = "Memproses...") => {
  if (!button) return
  if (busy) {
    button.dataset.idleLabel = button.textContent.trim()
    button.dataset.loadingLabel = loadingLabel
    button.disabled = true
    button.textContent = loadingLabel
  } else {
    button.disabled = false
    if (button.textContent === button.dataset.loadingLabel && button.dataset.idleLabel) {
      button.textContent = button.dataset.idleLabel
    }
    delete button.dataset.idleLabel
    delete button.dataset.loadingLabel
  }
}

const validationMessage = (err) => {
  const messages = err.payload?.errors ? Object.values(err.payload.errors).flat() : []
  return messages.length ? messages.join(" ") : err.message
}

// Event Listeners
document.querySelectorAll("[data-open-auth]").forEach((btn) => {
  btn.addEventListener("click", () => {
    if (state.user && btn.id === "mobile-auth-btn") {
      document.querySelector("#studio")?.scrollIntoView({ behavior: "smooth" })
      closeMenu()
      return
    }
    openAuthModal(btn.dataset.openAuth || "login")
  })
})

document.querySelector("#close-auth-modal").addEventListener("click", closeAuthModal)
authModal.addEventListener("click", (e) => {
  if (e.target === authModal) closeAuthModal()
})
document.querySelectorAll(".auth-tab").forEach((btn) => {
  btn.addEventListener("click", () => switchAuthTab(btn.dataset.authTab))
})

const handleLoginSubmit = async (email, password) => {
  authError.classList.add("hidden")
  const submitButton = loginForm.querySelector('button[type="submit"]')
  setButtonBusy(submitButton, true, "Memeriksa akun...")
  try {
    const res = await apiFetch("/api/auth/login", {
      method: "POST",
      body: JSON.stringify({ email, password }),
    })
    setToken(res.access_token)
    setRole(res.user.role)
    state.user = res.user
    await syncSession()
    const params = new URLSearchParams(window.location.search)
    const redirect = params.get("redirect")
    if (redirect === "/creator-studio" && res.user.role !== "creator") {
      authError.textContent = "Akun ini memiliki role user. Creator Studio hanya tersedia untuk creator."
      authError.classList.remove("hidden")
      showToast("Role user tidak memiliki akses ke Creator Studio.", "error")
      return
    }
    sessionStorage.removeItem(AUTH_NOTICE_KEY)
    if (redirect?.startsWith("/") && !redirect.startsWith("//")) {
      window.location.assign(redirect)
      return
    }
    if (window.location.pathname === "/register") {
      window.location.assign("/")
      return
    }
    closeAuthModal()
    showToast(`Selamat datang, ${res.user.name}! Token JWT aktif.`)
  } catch (err) {
    authError.textContent = validationMessage(err)
    authError.classList.remove("hidden")
    showToast(validationMessage(err), "error")
  } finally {
    setButtonBusy(submitButton, false)
  }
}

loginForm.addEventListener("submit", async (e) => {
  e.preventDefault()
  const formData = new FormData(loginForm)
  await handleLoginSubmit(formData.get("email"), formData.get("password"))
})

document.querySelector("#quick-demo-login")?.addEventListener("click", async () => {
  await handleLoginSubmit("kurator@flipplay.id", "password123")
})

registerForm.addEventListener("submit", async (e) => {
  e.preventDefault()
  authError.classList.add("hidden")
  const submitButton = registerForm.querySelector('button[type="submit"]')
  setButtonBusy(submitButton, true, "Membuat akun...")
  const formData = new FormData(registerForm)
  try {
    const res = await apiFetch("/api/auth/register", {
      method: "POST",
      body: JSON.stringify({
        name: formData.get("name"),
        email: formData.get("email"),
        password: formData.get("password"),
        password_confirmation: formData.get("password_confirmation"),
      }),
    })
    setToken(res.access_token)
    setRole(res.user.role)
    state.user = res.user
    registerForm.reset()
    closeAuthModal()
    await syncSession()
    showToast("Akun berhasil dibuat dengan role user dan JWT telah diterbitkan!")
    if (window.location.pathname === "/register") window.location.assign("/")
  } catch (err) {
    authError.textContent = validationMessage(err)
    authError.classList.remove("hidden")
  } finally {
    setButtonBusy(submitButton, false)
  }
})

const performLogout = async ({ notify = true } = {}) => {
  try {
    if (state.token) {
      await apiFetch("/api/auth/logout", { method: "POST" })
    } else {
      throw new Error("Token sesi tidak tersedia.")
    }
  } catch (err) {
    if (err.status !== 401 && notify) showToast("Sesi lokal dihapus, tetapi server tidak mengonfirmasi logout.", "error")
  }
  setToken("")
  setRole("")
  state.user = null
  state.tokenMeta = null
  resetStoryForm()
  renderAuthUI()
  if (notify) showToast("Berhasil logout. Token JWT telah dinonaktifkan.")
}

document.querySelector("#nav-logout-btn")?.addEventListener("click", performLogout)
mobileLogoutBtn?.addEventListener("click", async () => {
  await performLogout()
  closeMenu()
})
document.querySelector("#jwt-logout-btn")?.addEventListener("click", performLogout)

document.querySelector("#jwt-refresh-btn")?.addEventListener("click", async () => {
  const button = document.querySelector("#jwt-refresh-btn")
  setButtonBusy(button, true, "Refresh...")
  try {
    const res = await apiFetch("/api/auth/refresh", { method: "POST" })
    setToken(res.access_token)
    setRole(state.user?.role || state.role)
    await syncSession()
    showToast("Token JWT berhasil di-refresh!")
  } catch (err) {
    showToast(err.message, "error")
  } finally {
    setButtonBusy(button, false)
  }
})

document.querySelector("#jwt-copy-btn")?.addEventListener("click", async () => {
  if (!state.token) return
  try {
    await navigator.clipboard.writeText(state.token)
    showToast("Bearer Token JWT disalin ke clipboard.")
  } catch {
    showToast("Gagal menyalin token secara otomatis.", "error")
  }
})

// Profile & Avatar Upload
profileAvatarInput?.addEventListener("change", () => {
  const file = profileAvatarInput.files?.[0]
  if (!file) return
  const reader = new FileReader()
  reader.onload = () => {
    profileAvatarImg.src = reader.result
    profileAvatarImg.classList.remove("hidden")
    profileAvatarFallback.classList.add("hidden")
  }
  reader.readAsDataURL(file)
})

profileForm?.addEventListener("submit", async (e) => {
  e.preventDefault()
  const submitButton = profileForm.querySelector('button[type="submit"]')
  setButtonBusy(submitButton, true, "Menyimpan profil...")
  const formData = new FormData(profileForm)
  try {
    const res = await apiFetch("/api/profile", {
      method: "POST",
      body: formData,
    })
    state.user = res.user
    profileAvatarInput.value = ""
    renderAuthUI()
    await loadStorageSummary()
    await loadCommunityStories()
    showToast(res.message)
  } catch (err) {
    showToast(err.message, "error")
  } finally {
    setButtonBusy(submitButton, false)
  }
})

deleteAvatarBtn?.addEventListener("click", async () => {
  setButtonBusy(deleteAvatarBtn, true, "Menghapus...")
  try {
    const res = await apiFetch("/api/profile/avatar", { method: "DELETE" })
    state.user = res.user
    renderAuthUI()
    await loadStorageSummary()
    showToast(res.message)
  } catch (err) {
    showToast(err.message, "error")
  } finally {
    setButtonBusy(deleteAvatarBtn, false)
  }
})

// Story Poster Preview & Upload
storyPosterInput?.addEventListener("change", () => {
  const file = storyPosterInput.files?.[0]
  if (!file) {
    posterPreviewWrap.classList.add("hidden")
    return
  }
  const reader = new FileReader()
  reader.onload = () => {
    posterPreviewImg.src = reader.result
    posterPreviewName.textContent = `${file.name} (${formatBytes(file.size)})`
    posterPreviewWrap.classList.remove("hidden")
    posterPreviewWrap.classList.add("flex")
  }
  reader.readAsDataURL(file)
})

cancelEditBtn?.addEventListener("click", resetStoryForm)

storyUploadForm?.addEventListener("submit", async (e) => {
  e.preventDefault()
  clearFieldErrors(storyUploadForm)
  storyFormErrors.classList.add("hidden")
  storyFormErrors.textContent = ""
  const editId = storyEditId.value
  const formData = new FormData(storyUploadForm)

  // Jika mode edit tanpa memilih poster baru, hapus field poster kosong
  if (editId && (!storyPosterInput.files || storyPosterInput.files.length === 0)) {
    formData.delete("poster")
  }
  const attInput = document.querySelector("#story-attachment")
  if (!attInput.files || attInput.files.length === 0) {
    formData.delete("attachment")
  }

  setButtonBusy(storySubmitBtn, true, editId ? "Menyimpan perubahan..." : "Mengunggah...")
  try {
    const url = editId ? `/api/stories/${editId}` : "/api/stories"
    const res = await apiFetch(url, {
      method: "POST",
      body: formData,
    })
    resetStoryForm()
    state.sourceTab = "community"
    await loadCommunityStories()
    await loadStorageSummary()
    showToast(res.message)
  } catch (err) {
    if (err.payload?.errors) {
      renderFieldErrors(storyUploadForm, err.payload.errors)
      storyFormErrors.textContent = "Periksa kembali field yang ditandai."
      storyFormErrors.classList.remove("hidden")
    }
    showToast(err.message, "error")
  } finally {
    setButtonBusy(storySubmitBtn, false)
  }
})

// Catalog Interactions (Source Tab, Search, Aura, Download Attachment, Edit, Delete)
document.querySelector("#catalog-source-tabs")?.addEventListener("click", (e) => {
  const btn = e.target.closest("[data-source-tab]")
  if (!btn) return
  state.sourceTab = btn.dataset.sourceTab
  if (state.sourceTab === "live" && state.liveAnime.length === 0) {
    loadLiveAnime(state.query)
  } else {
    state.loading = false
    renderCatalog()
  }
})

let searchDebounceTimer = null
searchInput?.addEventListener("input", (event) => {
  state.query = event.target.value
  renderCatalog()
  if (state.sourceTab === "live") {
    clearTimeout(searchDebounceTimer)
    searchDebounceTimer = setTimeout(() => loadLiveAnime(state.query), 400)
  }
})

auraFilters?.addEventListener("click", (event) => {
  const button = event.target.closest("[data-aura]")
  if (!button) return
  state.aura = button.dataset.aura
  renderCatalog()
})

document.addEventListener("click", async (event) => {
  if (event.target.closest("#retry-api")) {
    loadLiveAnime(state.query)
    return
  }

  if (event.target.closest("#reset-search")) {
    state.query = ""
    state.aura = "all"
    searchInput.value = ""
    if (state.sourceTab === "live") loadLiveAnime("")
    else renderCatalog()
    return
  }

  // Protected Private Attachment Download via JWT Bearer
  const downloadBtn = event.target.closest("[data-download-story]")
  if (downloadBtn) {
    if (!state.token) {
      showToast("Login dengan JWT terlebih dahulu untuk mengunduh lampiran privat.", "error")
      openAuthModal("login")
      return
    }
    const id = downloadBtn.dataset.downloadStory
    const filename = downloadBtn.dataset.downloadName || `story-${id}-guide.txt`
    try {
      const response = await fetch(apiUrl(`/api/stories/${id}/attachment`), {
        headers: { Authorization: `Bearer ${state.token}` },
      })
      if (!response.ok) {
        const payload = await response.json().catch(() => null)
        if (response.status === 401) handleExpiredSession()
        throw new Error(payload?.message || "Gagal mengunduh lampiran dari Private Storage.")
      }
      const blob = await response.blob()
      const objectUrl = URL.createObjectURL(blob)
      const anchor = document.createElement("a")
      anchor.href = objectUrl
      anchor.download = filename
      document.body.appendChild(anchor)
      anchor.click()
      anchor.remove()
      URL.revokeObjectURL(objectUrl)
      showToast(`Mengunduh ${filename} dari Private File Storage.`)
    } catch (err) {
      showToast(err.message, "error")
    }
    return
  }

  // Edit Story
  const editBtn = event.target.closest("[data-edit-story]")
  if (editBtn) {
    const id = Number(editBtn.dataset.editStory)
    const story = state.communityStories.find((s) => Number(s.id) === id)
    if (!story) return
    storyEditId.value = String(story.id)
    document.querySelector("#story-title").value = story.title
    document.querySelector("#story-type").value = story.type
    document.querySelector("#story-aura").value = story.aura
    document.querySelector("#story-episodes").value = story.episodes
    document.querySelector("#story-score").value = story.score
    document.querySelector("#story-genres").value = Array.isArray(story.genres) ? story.genres.join(", ") : ""
    document.querySelector("#story-synopsis").value = story.synopsis
    storyPosterInput.required = false
    storyFormHeading.textContent = `Edit Cerita: ${story.title}`
    storySubmitBtn.textContent = "Simpan Perubahan ↗"
    cancelEditBtn.classList.remove("hidden")
    document.querySelector("#studio")?.scrollIntoView({ behavior: "smooth" })
    return
  }

  // Delete Story + Storage Cleanup
  const deleteBtn = event.target.closest("[data-delete-story]")
  if (deleteBtn) {
    const id = deleteBtn.dataset.deleteStory
    if (!confirm("Hapus cerita ini beserta file poster & lampiran di Storage?")) return
    try {
      const res = await apiFetch(`/api/stories/${id}`, { method: "DELETE" })
      await loadCommunityStories()
      await loadStorageSummary()
      showToast(res.message)
    } catch (err) {
      showToast(err.message, "error")
    }
  }
})

// Contact Form -> Laravel API + Optional Attachment
document.querySelector("#contact-form")?.addEventListener("submit", async (event) => {
  event.preventDefault()
  const form = event.currentTarget
  const statusEl = document.querySelector("#form-status")
  const formData = new FormData(form)
  const submitButton = form.querySelector('button[type="submit"]')
  const fileInput = form.querySelector('input[name="attachment"]')
  if (!fileInput?.files?.length) {
    formData.delete("attachment")
  }

  try {
    setButtonBusy(submitButton, true, "Mengirim pesan...")
    const res = await apiFetch("/api/contact", {
      method: "POST",
      body: formData,
    })
    form.reset()
    statusEl.textContent = res.data?.has_attachment
      ? `${res.message} Lampiran "${res.data.attachment_name}" tersimpan.`
      : res.message
    statusEl.classList.remove("opacity-0")
    showToast("Pesan kontak berhasil dikirim ke server Laravel.")
  } catch (err) {
    showToast(err.message, "error")
  } finally {
    setButtonBusy(submitButton, false)
  }
})

// Mobile Nav
const menuToggle = document.querySelector("#menu-toggle")
const mobileMenu = document.querySelector("#mobile-menu")
const menuLineOne = document.querySelector("#menu-line-one")
const menuLineTwo = document.querySelector("#menu-line-two")

const closeMenu = () => {
  mobileMenu.classList.add("hidden")
  menuToggle.setAttribute("aria-expanded", "false")
  menuToggle.setAttribute("aria-label", "Buka menu")
  menuLineOne.classList.remove("translate-y-[3.5px]", "rotate-45")
  menuLineTwo.classList.remove("-translate-y-[3.5px]", "-rotate-45")
}

menuToggle?.addEventListener("click", () => {
  const opening = mobileMenu.classList.contains("hidden")
  mobileMenu.classList.toggle("hidden", !opening)
  menuToggle.setAttribute("aria-expanded", String(opening))
  menuToggle.setAttribute("aria-label", opening ? "Tutup menu" : "Buka menu")
  menuLineOne.classList.toggle("translate-y-[3.5px]", opening)
  menuLineOne.classList.toggle("rotate-45", opening)
  menuLineTwo.classList.toggle("-translate-y-[3.5px]", opening)
  menuLineTwo.classList.toggle("-rotate-45", opening)
})

mobileMenu?.querySelectorAll("a").forEach((link) => link.addEventListener("click", closeMenu))

// Scroll Progress
const scrollProgress = document.querySelector("#scroll-progress")
let animationFrame = 0
const updateScrollProgress = () => {
  cancelAnimationFrame(animationFrame)
  animationFrame = requestAnimationFrame(() => {
    const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight
    const progress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0
    scrollProgress.style.transform = `scaleX(${Math.min(Math.max(progress, 0), 1)})`
  })
}

window.addEventListener("scroll", updateScrollProgress, { passive: true })
updateScrollProgress()
observeReveals()

const initializeApp = async () => {
  storyPosterInput.required = true
  const path = window.location.pathname
  const params = new URLSearchParams(window.location.search)
  const sessionValid = await syncSession()

  if (path === "/creator-studio") {
    if (!sessionValid) {
      const notice = sessionStorage.getItem(AUTH_NOTICE_KEY)
      redirectToLogin(
        notice || "Login diperlukan untuk membuka Creator Studio.",
        "/creator-studio",
        notice ? "session-expired" : "auth-required",
      )
      return
    }

    if (state.user?.role !== "creator") {
      await performLogout({ notify: false })
      redirectToLogin("Akun dengan role user tidak dapat membuka Creator Studio.", "/creator-studio", "creator-required")
      return
    }

    document.querySelector("#studio")?.scrollIntoView()
  }

  if (path === "/login" || path === "/register") {
    openAuthModal(path === "/register" ? "register" : "login")
    const notice = sessionStorage.getItem(AUTH_NOTICE_KEY)
    if (notice) {
      authError.textContent = notice
      authError.classList.remove("hidden")
      sessionStorage.removeItem(AUTH_NOTICE_KEY)
    } else if (params.get("reason") === "creator-required") {
      authError.textContent = "Silakan login menggunakan akun creator."
      authError.classList.remove("hidden")
    }
  }

  await Promise.all([loadCommunityStories(), loadLiveAnime()])
}

initializeApp()
