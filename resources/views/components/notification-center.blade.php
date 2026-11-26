@php
    $user = auth()->user();
    $school = $user?->school;
@endphp

<div
    data-notif-api="{{ route('api.notifications.index') }}"
    data-notif-badge="{{ route('api.notifications.unread-badge') }}"
    x-data="notificationCenter()"
    @click.outside="open = false"
    class="relative inline-block"
>
    {{-- Bell Icon Trigger Button --}}
    <button
        type="button"
        @click="toggleCenter()"
        class="relative inline-flex items-center justify-center rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-100 transition cursor-pointer"
        aria-label="Pusat Notifikasi"
        :title="unreadCount > 0 ? (unreadCount + ' notifikasi baru') : 'Pusat Notifikasi'"
    >
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        {{-- Unread Badge Dot or Counter --}}
        <template x-if="unreadCount > 0">
            <span class="absolute top-1 right-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-black text-white shadow-sm ring-2 ring-white dark:ring-slate-900 animate-pulse">
                <span x-text="unreadCount"></span>
            </span>
        </template>
    </button>

    {{-- Notification Dropdown Card --}}
    <div
        x-show="open"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-95"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        class="absolute right-0 top-full mt-2 w-80 sm:w-96 rounded-2xl sm:rounded-3xl bg-white dark:bg-slate-900 shadow-2xl border border-slate-200/90 dark:border-slate-800 ring-1 ring-black/10 transition-all z-50 overflow-hidden flex flex-col max-h-[80vh]"
        x-cloak
    >
        {{-- Card Header --}}
        <div class="px-4 sm:px-5 py-3.5 border-b border-slate-100 dark:border-slate-800/80 bg-slate-50/60 dark:bg-slate-900/60 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h4 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Notifikasi</h4>
                <template x-if="unreadCount > 0">
                    <span class="rounded-full bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 px-2 py-0.5 text-[10px] font-extrabold uppercase" x-text="unreadCount + ' Baru'"></span>
                </template>
            </div>
            <button
                type="button"
                x-show="unreadCount > 0"
                @click="markAllAsRead()"
                class="text-[11px] font-semibold text-brand-600 dark:text-brand-400 hover:underline transition cursor-pointer"
            >
                Tandai semua dibaca
            </button>
        </div>

        {{-- Filter Chips --}}
        <div class="flex items-center gap-1.5 px-4 py-2 border-b border-slate-100 dark:border-slate-800 text-[11px] font-bold bg-white dark:bg-slate-900 shrink-0">
            <button
                type="button"
                @click="activeTab = 'all'"
                :class="activeTab === 'all' ? 'bg-slate-900 text-white dark:bg-slate-100 dark:text-slate-900 shadow-xs' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="rounded-xl px-2.5 py-1 transition cursor-pointer"
            >
                Semua
            </button>
            <button
                type="button"
                @click="activeTab = 'urgent'"
                :class="activeTab === 'urgent' ? 'bg-slate-900 text-white dark:bg-slate-100 dark:text-slate-900 shadow-xs' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="rounded-xl px-2.5 py-1 transition cursor-pointer"
            >
                Penting
            </button>
            <button
                type="button"
                @click="activeTab = 'announcement'"
                :class="activeTab === 'announcement' ? 'bg-slate-900 text-white dark:bg-slate-100 dark:text-slate-900 shadow-xs' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="rounded-xl px-2.5 py-1 transition cursor-pointer"
            >
                Pengumuman
            </button>
        </div>

        {{-- Loading State --}}
        <div x-show="loading" class="py-10 px-4 text-center">
            <svg class="mx-auto h-6 w-6 animate-spin text-slate-400" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <p class="mt-2 text-xs font-bold text-slate-500 dark:text-slate-400">Memuat notifikasi…</p>
        </div>

        {{-- Notification Items List --}}
        <div x-show="!loading" class="overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/60 max-h-[55vh]">
            <template x-for="item in filteredNotifications" :key="item.id">
                <div
                    @click="openItem(item)"
                    :class="!readIds.includes(item.id) ? 'bg-brand-50/40 dark:bg-brand-950/20' : 'hover:bg-slate-50 dark:hover:bg-slate-800/40'"
                    class="p-3.5 sm:p-4 transition cursor-pointer flex items-start gap-3 group relative"
                >
                    {{-- Unread Blue Dot --}}
                    <span
                        x-show="!readIds.includes(item.id)"
                        class="absolute top-4 left-1.5 h-2 w-2 rounded-full bg-brand-600 dark:bg-brand-400"
                    ></span>

                    {{-- Delete Button (appears on hover) --}}
                    <button
                        type="button"
                        @click.stop="deleteNotification(item)"
                        class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer p-1 rounded-lg hover:bg-red-100 dark:hover:bg-red-950/40 text-slate-400 hover:text-red-600 dark:hover:text-red-400"
                        title="Hapus notifikasi"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    {{-- Icon Container --}}
                    <div
                        :class="item.iconBg || 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300'"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-base shadow-xs group-hover:scale-105 transition-transform"
                        x-text="item.icon"
                    ></div>

                    <div class="min-w-0 flex-1 leading-snug pr-6">
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-brand-600 dark:group-hover:text-brand-400" x-text="item.title"></span>
                            <span class="shrink-0 text-[10px] text-slate-400 dark:text-slate-500" x-text="item.time"></span>
                        </div>
                        <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-1 line-clamp-2 leading-relaxed" x-text="item.message"></p>
                        <div class="mt-2 flex items-center justify-between">
                            <span
                                :class="item.badgeClass || 'bg-slate-100 text-slate-600'"
                                class="rounded-md px-1.5 py-0.5 text-[9px] font-extrabold uppercase tracking-wider"
                                x-text="item.badge"
                            ></span>
                            <span class="text-[10px] font-semibold text-brand-600 dark:text-brand-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                Buka →
                            </span>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Empty State --}}
            <template x-if="!loading && filteredNotifications.length === 0">
                <div class="py-10 px-4 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 mb-2">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-800 dark:text-slate-100">Tidak ada notifikasi baru</p>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Semua sistem dan pemberitahuan telah dibaca.</p>
                </div>
            </template>
        </div>

        {{-- Footer --}}
        <div class="px-4 py-2.5 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800/80 text-center">
            <a href="{{ route('dashboard') }}" @click="open = false" class="text-[11px] font-bold text-slate-600 dark:text-slate-400 hover:text-brand-600 dark:hover:text-brand-400 transition">
                Buka Dashboard Sekolah
            </a>
        </div>
    </div>
</div>

<script>
function notificationCenter() {
    const el = document.querySelector('[data-notif-api]');
    const apiBase = el ? el.dataset.notifApi : '{{ route('api.notifications.index') }}';
    const badgeUrl = el ? el.dataset.notifBadge : '{{ route('api.notifications.unread-badge') }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    return {
        open: false,
        activeTab: 'all',
        notifications: [],
        unreadCount: 0,
        loading: false,
        readIds: JSON.parse(localStorage.getItem('veyra_read_notifs') || '[]'),
        pollTimer: null,

        init() {
            this.fetchNotifications();
            this.startPolling();

            // Refresh when page becomes visible again
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) this.refreshIfNeeded();
            });

            // Listen for BroadcastChannel events from other tabs
            if (window.BroadcastChannel) {
                this._bc = new BroadcastChannel('veyra_notifications');
                this._bc.onmessage = (e) => {
                    if (e.data?.type === 'notif-new' || e.data?.type === 'notif-clear') {
                        this.fetchNotifications();
                    }
                };
            }
        },

        toggleCenter() {
            if (window.vibrateHaptic) window.vibrateHaptic(10);
            this.open = !this.open;
            if (this.open) {
                this.fetchNotifications();
            }
        },

        async fetchNotifications() {
            this.loading = true;
            try {
                const res = await fetch(apiBase + '?limit=50', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const json = await res.json();
                this.notifications = json.notifications || [];
                this.unreadCount = json.unread_count || 0;
                this.persistReadState();
            } catch (e) {
                console.warn('[notify] fetch failed', e);
                this.useLocalStorageFallback();
            } finally {
                this.loading = false;
            }
        },

        async refreshIfNeeded() {
            try {
                const res = await fetch(badgeUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();
                if (json.unread_count !== this.unreadCount) {
                    this.unreadCount = json.unread_count || 0;
                    if (this.unreadCount > 0 && !this.open) {
                        if (window.vibrateHaptic) window.vibrateHaptic(15);
                    }
                }
            } catch (e) { /* silent */ }
        },

        startPolling() {
            this.pollTimer = setInterval(() => {
                if (this.open) {
                    this.fetchNotifications();
                } else {
                    this.refreshIfNeeded();
                }
            }, 30000);
        },

        stopPolling() {
            if (this.pollTimer) { clearInterval(this.pollTimer); this.pollTimer = null; }
        },

        get filteredNotifications() {
            if (this.activeTab === 'urgent') return this.notifications.filter(n => n.category === 'urgent');
            if (this.activeTab === 'announcement') return this.notifications.filter(n => n.category === 'announcement');
            return this.notifications;
        },

        persistReadState() {
            const allIds = this.notifications.map(n => n.id);
            this.readIds = this.notifications
                .filter(n => n.read_at !== null)
                .map(n => n.id);
            localStorage.setItem('veyra_read_notifs', JSON.stringify(this.readIds));
            this.unreadCount = allIds.filter(id => !this.readIds.includes(id)).length;
        },

        useLocalStorageFallback() {
            try {
                const raw = localStorage.getItem('veyra_fallback_notifs');
                if (raw) {
                    this.notifications = JSON.parse(raw);
                    this.unreadCount = this.notifications.filter(n => !this.readIds.includes(n.id)).length;
                }
            } catch (e) { /* ignore */ }
        },

        async markAllAsRead() {
            if (window.vibrateHaptic) window.vibrateHaptic(15);
            try {
                await fetch('{{ route('api.notifications.mark-all-read') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
            } catch (e) { /* ignore */ }
            this.readIds = this.notifications.map(n => n.id);
            localStorage.setItem('veyra_read_notifs', JSON.stringify(this.readIds));
            this.unreadCount = 0;
            if (this._bc) this._bc.postMessage({ type: 'notif-clear' });
        },

        async markOneAsRead(id) {
            if (!this.readIds.includes(id)) {
                this.readIds.push(id);
                localStorage.setItem('veyra_read_notifs', JSON.stringify(this.readIds));
                this.unreadCount = Math.max(0, this.unreadCount - 1);
            }
        },

        openItem(item) {
            this.markOneAsRead(item.id);
            this.open = false;
            if (item.url) {
                window.location.href = item.url;
            }
        },

        async deleteNotification(item) {
            try {
                const res = await fetch('/api/notifications/' + item.id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                if (res.ok) {
                    this.notifications = this.notifications.filter(n => n.id !== item.id);
                    this.readIds = this.readIds.filter(id => id !== item.id);
                    localStorage.setItem('veyra_read_notifs', JSON.stringify(this.readIds));
                    this.unreadCount = Math.max(0, this.notifications.filter(n => !this.readIds.includes(n.id)).length);
                }
            } catch (e) { /* ignore */ }
        }
    };
}
</script>
