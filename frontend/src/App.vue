<template>
  <div class="app">
    <!-- Sidebar -->
    <aside :class="['sidebar', { collapsed: isCollapsed }]">
      <div class="sidebar-top">
        <button class="brand" @click="toggleSidebar" aria-label="Toggle sidebar">
          <div class="brand-mark">
            <img src="./assets/synapse-logo.svg" alt="Synapse AI logo" />
          </div>
          <span class="brand-text">Synapse AI</span>
        </button>
        <button class="collapse-btn" aria-label="Collapse sidebar" @click="toggleSidebar">
          <span class="collapse-icon"></span>
        </button>
      </div>

      <nav class="nav-links">
        <a class="nav-item active" @click="clearChat">
          <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M4 20h4l10-10a2.5 2.5 0 0 0-4-4L4 16v4z"/>
            <path d="M13.5 6.5l4 4"/>
          </svg>
          <span class="label">New chat</span>
        </a>
        <a class="nav-item">
          <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="6"/>
            <path d="M20 20l-3.5-3.5"/>
          </svg>
          <span class="label">Search chats</span>
        </a>
        <a class="nav-item">
          <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="4" y="4" width="16" height="16" rx="3"/>
            <path d="M4 14l5-5 4 4 3-3 4 4"/>
          </svg>
          <span class="label">Images</span>
        </a>
        <a class="nav-item">
          <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="4" y="4" width="7" height="7" rx="2"/>
            <rect x="13" y="4" width="7" height="7" rx="2"/>
            <rect x="4" y="13" width="7" height="7" rx="2"/>
            <rect x="13" y="13" width="7" height="7" rx="2"/>
          </svg>
          <span class="label">Apps</span>
        </a>
        <a class="nav-item">
          <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 3l2.2 5.2L20 10l-5.8 1.8L12 17l-2.2-5.2L4 10l5.8-1.8L12 3z"/>
          </svg>
          <span class="label">Deep research</span>
        </a>
        <a class="nav-item">
          <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 20s-7-4.4-7-9.2A4.3 4.3 0 0 1 9.4 6c1.1 0 2.2.5 2.6 1.3C12.4 6.5 13.5 6 14.6 6A4.3 4.3 0 0 1 19 10.8C19 15.6 12 20 12 20z"/>
          </svg>
          <span class="label">Health</span>
        </a>
      </nav>

      <div class="sidebar-spacer"></div>

      <div class="sidebar-bottom">
        <div class="footer-links">
          <button class="text-link">
            <svg class="foot-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M12 3l2.2 5.2L20 10l-5.8 1.8L12 17l-2.2-5.2L4 10l5.8-1.8L12 3z"/>
            </svg>
            See plans and pricing
          </button>
          <button class="text-link">
            <svg class="foot-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/>
              <path d="M4 12h2M18 12h2M12 4v2M12 18v2M6.5 6.5l1.4 1.4M16.1 16.1l1.4 1.4M6.5 17.5l1.4-1.4M16.1 7.9l1.4-1.4"/>
            </svg>
            Settings
          </button>
          <button class="text-link">
            <svg class="foot-icon" viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="12" r="9"/>
              <path d="M9.5 9.5a2.5 2.5 0 1 1 4.5 1.5c-.6.6-1.5 1-1.5 2.5"/>
              <path d="M12 17h.01"/>
            </svg>
            Help
          </button>
        </div>
        <div class="login-card">
          <p class="login-title">Get responses tailored to you</p>
          <p class="login-sub">
            Log in to get answers based on saved chats, plus create images and upload files.
          </p>
          <button class="login-btn">Log in</button>
        </div>
      </div>
    </aside>

    <!-- Main -->
    <main class="chat-area">
      <!-- Header -->
      <div class="chat-header">
        <div class="model-wrap">
          <button class="model-name" :class="{ open: showModelMenu }" @click="toggleModelMenu" aria-expanded="showModelMenu">
            <img class="model-logo" src="./assets/synapse-wordmark.svg" alt="Synapse AI" />
            <svg class="chev" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M6 9l6 6 6-6"/>
            </svg>
          </button>
          <div v-if="showModelMenu" class="model-menu">
            <div class="menu-hero" aria-hidden="true"></div>
            <div class="menu-body">
              <p class="menu-title">Try advanced features for free</p>
              <p class="menu-sub">
                Get smarter responses, upload files, create images, and more by logging in.
              </p>
              <div class="menu-actions">
                <button class="menu-btn">Log in</button>
                <button class="menu-btn outline">Sign up for free</button>
              </div>
            </div>
          </div>
        </div>
        <div class="header-actions">
          <button class="ghost-btn">Log in</button>
          <button class="ghost-btn outline">Sign up for free</button>
        </div>
      </div>

      <!-- Messages -->
      <div class="messages" ref="messagesEl">
        <div v-if="messages.length === 0" class="empty-state">
          <p class="system-msg">Ready when you are.</p>
        </div>

        <template v-else>
          <div v-for="msg in messages" :key="msg.id" :class="['message-row', msg.role]">
            <div :class="['bubble', { 'bubble-error': msg.isError }]">{{ msg.content }}</div>
          </div>

          <div v-if="loading" class="message-row assistant">
            <div class="bubble loading">
              <span></span><span></span><span></span>
            </div>
          </div>
        </template>
      </div>

      <!-- Input -->
      <div class="input-area">
        <div class="input-wrapper">
          <button class="icon-pill">＋</button>
          <input
            v-model="input"
            placeholder="Ask anything"
            :disabled="loading"
            @keydown.enter.exact.prevent="sendMessage"
          />
          <button class="voice-pill">◉ Voice</button>
        </div>
        <div class="disclaimer">
          By messaging Synapse AI, an AI chatbot, you agree to our Terms and have read our Privacy Policy.
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue'
import axios from 'axios'

const messages    = ref([])
const input       = ref('')
const loading     = ref(false)
const messagesEl  = ref(null)
const isCollapsed = ref(false)
const showModelMenu = ref(false)

function toggleSidebar() {
  isCollapsed.value = !isCollapsed.value
}

function toggleModelMenu() {
  showModelMenu.value = !showModelMenu.value
}

async function fetchHistory() {
  const { data } = await axios.get('/api/chats')
  messages.value = data
  scrollBottom()
}

async function sendMessage() {
  if (!input.value.trim() || loading.value) return
  const text = input.value.trim()
  input.value = ''
  messages.value.push({ role: 'user', content: text, id: Date.now() })
  loading.value = true
  scrollBottom()
  try {
    const { data } = await axios.post('/api/chats/send', { message: text })
    if (data.error) {
      messages.value.push({ role: 'assistant', content: 'Warning: ' + data.error, id: Date.now(), isError: true })
    } else {
      messages.value.push(data)
    }
  } catch (err) {
    const errorMsg = err.response?.data?.error || 'Something went wrong.'
    messages.value.push({ role: 'assistant', content: 'Warning: ' + errorMsg, id: Date.now(), isError: true })
  } finally {
    loading.value = false
    scrollBottom()
  }
}

async function clearChat() {
  await axios.delete('/api/chats')
  messages.value = []
}

function scrollBottom() {
  nextTick(() => {
    if (messagesEl.value)
      messagesEl.value.scrollTop = messagesEl.value.scrollHeight
  })
}

onMounted(fetchHistory)
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

.app {
  display: flex;
  height: 100vh;
  width: 100vw;
  background: radial-gradient(1100px 520px at 50% -120px, #2c2c2c, #202020 58%, #1b1b1b 100%);
  color: #ececec;
  font-family: 'Instrument Sans', sans-serif;
  overflow: hidden;
}

/* Sidebar */
.sidebar {
  width: 300px;
  min-width: 300px;
  background: #161616;
  border-right: 1px solid #242424;
  display: flex;
  flex-direction: column;
  padding: 14px 12px 18px;
  gap: 10px;
  flex-shrink: 0;
  position: relative;
  overflow: visible;
}
.sidebar::after {
  content: "";
  position: absolute;
  right: -1px;
  top: 0;
  bottom: 0;
  width: 1px;
  background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
}
.sidebar.collapsed {
  width: 64px;
  min-width: 64px;
  padding: 12px 10px;
}
.sidebar.collapsed .brand-text,
.sidebar.collapsed .label,
.sidebar.collapsed .footer-links,
.sidebar.collapsed .login-card {
  display: none;
}
.sidebar.collapsed .nav-item {
  justify-content: center;
  padding: 8px;
}
.sidebar.collapsed .nav-icon {
  margin: 0;
}
.sidebar.collapsed .sidebar-top {
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 0;
  margin-top: 0;
  height: 56px;
  position: sticky;
  top: 6px;
  z-index: 2;
}
.sidebar.collapsed .brand {
  justify-content: center;
}
.sidebar.collapsed .collapse-btn {
  display: none;
}

.sidebar-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 8px;
  height: 56px;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #f5f5f5;
  font-weight: 600;
  font-size: 1.05rem;
  background: none;
  border: none;
  padding: 0;
  cursor: pointer;
}
.brand-text { white-space: nowrap; }
.brand-mark {
  width: 40px;
  height: 40px;
  border-radius: 0;
  background: transparent;
  border: none;
  display: grid;
  place-items: center;
  overflow: hidden;
}
.brand-mark img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  display: block;
}

.collapse-btn {
  background: #1f1f1f;
  border: 1px solid #2a2a2a;
  color: #bdbdbd;
  width: 34px;
  height: 34px;
  border-radius: 10px;
  cursor: pointer;
  display: grid;
  place-items: center;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.03);
}
.collapse-btn:hover { border-color: #3a3a3a; color: #fff; }
.collapse-icon {
  width: 16px;
  height: 16px;
  border: 2px solid #cfcfcf;
  border-radius: 4px;
  position: relative;
  box-sizing: border-box;
}
.collapse-icon::after {
  content: "";
  position: absolute;
  right: 3px;
  top: 2px;
  bottom: 2px;
  width: 2px;
  background: #cfcfcf;
  border-radius: 2px;
  opacity: 0.9;
}

.nav-links { display: flex; flex-direction: column; gap: 4px; }

.nav-item {
  display: flex;
  align-items: center;
  padding: 8px 10px;
  border-radius: 9px;
  cursor: pointer;
  font-size: 0.85rem;
  color: #bdbdbd;
  text-decoration: none;
  transition: background 0.2s, color 0.2s, box-shadow 0.2s;
  position: relative;
}
.nav-item:hover, .nav-item.active { background: #242424; color: #fff; }
.nav-icon {
  width: 18px;
  height: 18px;
  margin-right: 8px;
  stroke: currentColor;
  fill: none;
  stroke-width: 1.5;
  stroke-linecap: round;
  stroke-linejoin: round;
}
.nav-item:hover {
  box-shadow: 0 0 0 1px rgba(255,255,255,0.04), 0 8px 20px rgba(0,0,0,0.3);
}
.nav-item.active::before {
  content: "";
  position: absolute;
  left: -10px;
  top: 8px;
  bottom: 8px;
  width: 2px;
  border-radius: 2px;
  background: linear-gradient(180deg, rgba(255,255,255,0.7), rgba(255,255,255,0.2));
  box-shadow: 0 0 10px rgba(255,255,255,0.15);
}

.sidebar-spacer { flex: 1; }

.sidebar-bottom {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.footer-links {
  display: flex;
  flex-direction: column;
  gap: 6px;
  padding: 6px 6px 12px;
  border-bottom: 1px solid #2a2a2a;
}
.text-link {
  background: none;
  border: none;
  color: #cfcfcf;
  font-size: 0.83rem;
  text-align: left;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 4px 2px;
}
.text-link:hover { color: #fff; }
.foot-icon {
  width: 16px;
  height: 16px;
  stroke: currentColor;
  fill: none;
  stroke-width: 1.6;
  stroke-linecap: round;
  stroke-linejoin: round;
  flex-shrink: 0;
}

.login-card {
  background: linear-gradient(180deg, #1b1b1b, #171717);
  border: 1px solid #2a2a2a;
  border-radius: 14px;
  padding: 14px 14px 12px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.03);
}
.login-title { font-size: 0.85rem; color: #f0f0f0; font-weight: 600; }
.login-sub { font-size: 0.74rem; color: #9a9a9a; line-height: 1.55; }
.login-btn {
  border: 1px solid #2f2f2f;
  background: #222;
  color: #f5f5f5;
  padding: 8px 12px;
  border-radius: 999px;
  cursor: pointer;
  font-size: 0.8rem;
  width: 100%;
}
.login-btn:hover { background: #2a2a2a; }

/* Chat area */
.chat-area {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  min-width: 0;
  position: relative;
}
.chat-area::before {
  content: "";
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 1px;
  background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.015));
  pointer-events: none;
}

.chat-header {
  padding: 0 20px;
  height: 56px;
  border-bottom: 1px solid #242424;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.model-wrap {
  position: relative;
  display: inline-flex;
  align-items: center;
}
.model-name {
  font-weight: 600;
  color: #fff;
  font-size: 1rem;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #fff;
  border: none;
  padding: 6px 10px;
  border-radius: 10px;
  transition: background 0.2s, box-shadow 0.2s;
}
.model-logo {
  height: 26px;
  width: auto;
  display: block;
}
.model-name:hover,
.model-name.open {
  background: #2a2a2a;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
}
.chev {
  width: 14px;
  height: 14px;
  stroke: #cfcfcf;
  fill: none;
  stroke-width: 1.8;
  stroke-linecap: round;
  stroke-linejoin: round;
  margin-top: 1px;
}
.model-menu {
  position: absolute;
  top: 32px;
  left: -6px;
  width: 280px;
  background: #1f1f1f;
  border: 1px solid #2a2a2a;
  border-radius: 14px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.45);
  z-index: 5;
}
.menu-hero {
  height: 88px;
  background: linear-gradient(135deg, #a3c7ff, #cdb4ff 40%, #e1f5c4 70%, #ffefb0);
  background-size: 200% 200%;
}
.menu-body {
  padding: 12px 14px 14px;
}
.menu-title {
  font-size: 0.92rem;
  font-weight: 600;
  color: #f4f4f4;
  margin-bottom: 6px;
}
.menu-sub {
  font-size: 0.76rem;
  color: #b7b7b7;
  line-height: 1.45;
  margin-bottom: 12px;
}
.menu-actions {
  display: flex;
  gap: 8px;
}
.menu-btn {
  background: #efefef;
  color: #101010;
  border: none;
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 0.76rem;
  cursor: pointer;
}
.menu-btn.outline {
  background: transparent;
  color: #eaeaea;
  border: 1px solid #3a3a3a;
}
.menu-btn:hover { opacity: 0.9; }
.header-actions { display: flex; align-items: center; gap: 10px; }
.ghost-btn {
  background: #efefef;
  color: #101010;
  border: none;
  padding: 6px 10px;
  border-radius: 999px;
  font-size: 0.76rem;
  cursor: pointer;
}
.ghost-btn.outline {
  background: transparent;
  color: #eaeaea;
  border: 1px solid #3a3a3a;
}
.ghost-btn:hover { opacity: 0.9; }

/* Messages */
.messages {
  flex: 1;
  overflow-y: auto;
  padding: 56px 24px 0;
  display: flex;
  flex-direction: column;
  gap: 16px;
  scrollbar-width: thin;
  scrollbar-color: #333 transparent;
}

/* Empty state */
.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  flex: 1;
  gap: 16px;
  padding-top: 20px;
  text-align: center;
}

.system-msg {
  color: #dcdcdc;
  font-size: 1.1rem;
  font-weight: 500;
}

/* Message bubbles */
.message-row {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  max-width: 680px;
  width: 100%;
  margin: 0 auto;
}
.message-row.user { flex-direction: row-reverse; }

.bubble {
  max-width: 80%;
  padding: 9px 13px;
  border-radius: 13px;
  line-height: 1.6;
  font-size: 0.92rem;
  white-space: pre-wrap;
}
.user .bubble { background: #2d2d2d; color: #ececec; border-bottom-right-radius: 6px; }
.assistant .bubble { background: #1f1f1f; color: #e0e0e0; }
.bubble-error { background: #2d1515 !important; border: 1px solid #7f1d1d !important; color: #fca5a5 !important; padding: 12px 16px !important; border-radius: 12px !important; }

/* Loading */
.bubble.loading { display: flex; gap: 5px; align-items: center; padding: 16px 0; }
.bubble.loading span { width: 8px; height: 8px; border-radius: 50%; background: #666; animation: bounce 1.2s infinite; }
.bubble.loading span:nth-child(2) { animation-delay: .2s; }
.bubble.loading span:nth-child(3) { animation-delay: .4s; }
@keyframes bounce { 0%,80%,100%{transform:translateY(0)} 40%{transform:translateY(-6px)} }

/* Input */
.input-area {
  padding: 8px 24px 18px;
  background: transparent;
}

.input-wrapper {
  display: flex;
  align-items: center;
  gap: 8px;
  background: #2b2b2b;
  border: 1px solid #343434;
  border-radius: 999px;
  padding: 9px 12px;
  max-width: 600px;
  width: 100%;
  margin: 0 auto;
  transition: border-color 0.2s;
}
.input-wrapper:focus-within { border-color: #555; }

input {
  flex: 1;
  background: none;
  border: none;
  outline: none;
  color: #ececec;
  font-size: 0.9rem;
  font-family: inherit;
}
input::placeholder { color: #8a8a8a; }

.icon-pill {
  background: #3a3a3a;
  color: #f5f5f5;
  border: none;
  border-radius: 999px;
  padding: 5px 8px;
  cursor: pointer;
}
.voice-pill {
  background: #3a3a3a;
  color: #f5f5f5;
  border: none;
  border-radius: 999px;
  padding: 5px 8px;
  cursor: pointer;
  font-size: 0.74rem;
}
.icon-pill:hover, .voice-pill:hover { background: #444; }

.disclaimer {
  margin-top: 8px;
  text-align: center;
  font-size: 0.66rem;
  color: #8a8a8a;
}
</style>
