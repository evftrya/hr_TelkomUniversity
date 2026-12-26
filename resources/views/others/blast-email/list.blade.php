@extends('layouts.base-1')

    @section('sidebar-menu')
        <style>
            #page-name {
                margin-bottom: 0px !important;
            }
        </style>
        @include('others.blast-email.sidebar')
    @endsection

    @section('title-page')
        Email Blast — Riwayat
    @endsection

    @section('content-base')
        <style>
            .recipient-category {
                display: inline-flex;
                align-items: center;
                margin-top: 5px;
                padding: 3px 9px;
                border-radius: 5px;
                background: #f1f5f9;
                color: #475569;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: .1px;
            }
            .eb-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                padding: 8px 14px;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.2;
                border-radius: 10px;
                border: 1px solid transparent;
                cursor: pointer;
                transition: all .15s ease;
                white-space: nowrap;
                text-decoration: none;
                font-family: inherit
            }

            .eb-btn:active {
                transform: translateY(1px)
            }

            .eb-btn:disabled {
                opacity: .55;
                cursor: wait
            }

            .eb-btn-dark {
                background: #0f172a;
                color: #fff;
                border-color: #0f172a
            }

            .eb-btn-dark:hover {
                background: #1e293b;
                border-color: #1e293b
            }

            .eb-btn-light {
                background: #fff;
                color: #0f172a;
                border-color: #e2e8f0
            }

            .eb-btn-light:hover {
                background: #f8fafc;
                border-color: #cbd5e1
            }

            .eb-btn-danger {
                background: #fff;
                color: #dc2626;
                border-color: #fecaca
            }

            .eb-btn-danger:hover {
                background: #fef2f2;
                border-color: #fca5a5
            }

            .eb-btn-sm {
                padding: 6px 11px;
                font-size: 12px;
                border-radius: 8px
            }

            .eb-badge {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 2px 9px;
                border-radius: 999px;
                font-size: 11px;
                font-weight: 600;
                line-height: 1.65;
                white-space: nowrap
            }

            .eb-badge .eb-dot {
                width: 5px;
                height: 5px;
                border-radius: 50%;
                flex-shrink: 0
            }

            .eb-badge--draft {
                background: #f1f5f9;
                color: #475569;
                border: 1px solid #e2e8f0
            }

            .eb-badge--sent {
                background: #ecfdf5;
                color: #047857;
                border: 1px solid #a7f3d0
            }

            .eb-badge--partial {
                background: #fffbeb;
                color: #b45309;
                border: 1px solid #fde68a
            }

            .eb-badge--failed {
                background: #fef2f2;
                color: #dc2626;
                border: 1px solid #fecaca
            }

            .eb-badge--sending {
                background: #eff6ff;
                color: #1d4ed8;
                border: 1px solid #bfdbfe
            }

            .eb-badge--queued {
                background: #f1f5f9;
                color: #475569;
                border: 1px solid #e2e8f0
            }

            .eb-chip {
                padding: 5px 11px;
                font-size: 11.5px;
                font-weight: 600;
                line-height: 1.4;
                border-radius: 8px;
                border: 1px solid #e2e8f0;
                background: #fff;
                color: #475569;
                cursor: pointer;
                transition: all .15s ease;
                font-family: inherit
            }

            .eb-chip:hover {
                background: #f8fafc;
                border-color: #cbd5e1
            }

            .eb-chip.is-active {
                background: #0f172a;
                color: #fff;
                border-color: #0f172a
            }

            .eb-item {
                display: block;
                width: 100%;
                text-align: left;
                padding: 14px 16px;
                border: none;
                border-bottom: 1px solid #f1f5f9;
                background: transparent;
                cursor: pointer;
                transition: background .12s ease;
                border-left: 3px solid transparent;
                font-family: inherit;
                color: inherit
            }

            .eb-item:last-child {
                border-bottom: none
            }

            .eb-item:hover {
                background: #f8fafc
            }

            .eb-item.is-active {
                background: #eff6ff;
                border-left-color: #2563eb
            }

            .eb-scroll {
                scrollbar-width: thin
            }

            .eb-scroll::-webkit-scrollbar {
                width: 6px;
                height: 6px
            }

            .eb-scroll::-webkit-scrollbar-thumb {
                background: #cbd5e1;
                border-radius: 3px
            }

            .eb-scroll::-webkit-scrollbar-track {
                background: transparent
            }

            .eb-main {
                display: grid;
                grid-template-columns: 360px minmax(0, 1fr);
                gap: 20px;
                align-items: start;
                max-width: 1400px;
                margin: 0 auto;
                padding: 24px
            }

            @media (max-width:1080px) {
                .eb-main {
                    grid-template-columns: 1fr;
                    padding: 16px
                }
            }

            .eb-aside {
                position: sticky;
                top: 80px;
                align-self: start
            }

            @media (max-width:1080px) {
                .eb-aside {
                    position: static
                }
            }

            .eb-kv {
                display: grid;
                grid-template-columns: 68px 1fr;
                column-gap: 8px;
                row-gap: 6px;
                font-size: 13px
            }

            .eb-list-scroll {
                max-height: calc(100vh - 260px);
                overflow-y: auto
            }

            .eb-recipient-scroll {
                max-height: 440px;
                overflow-y: auto
            }

            .eb-body-scroll {
                max-height: 400px;
                overflow: auto
            }

            .eb-modal-card {
                width: min(460px, 100%);
                background: #fff;
                border-radius: 16px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .25);
                overflow: hidden
            }

            .eb-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden
            }

            .eb-empty-text {
                max-width: 320px;
                margin-left: auto;
                margin-right: auto
            }

            [hidden] {
                display: none !important
            }

            @keyframes ebIn {
                from {
                    opacity: 0;
                    transform: scale(.98)
                }

                to {
                    opacity: 1;
                    transform: scale(1)
                }
            }

            #confirmModal:not([hidden])>div {
                animation: ebIn .18s ease-out
            }

            /* ================================================
               ★ REVISI UX: PREVIEW TOOLBAR + HIGHLIGHT VARS
               ================================================ */
            .eb-preview-bar {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 6px 10px;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
            }

            .eb-preview-bar-label {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                font-size: 11px;
                font-weight: 700;
                color: #64748b;
                letter-spacing: .3px;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .eb-preview-select {
                appearance: none;
                -webkit-appearance: none;
                -moz-appearance: none;
                font-size: 12.5px;
                font-weight: 600;
                padding: 5px 28px 5px 10px;
                border: 1px solid #cbd5e1;
                border-radius: 7px;
                background-color: #fff;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8.5L1.5 4h9z'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 8px center;
                color: #0f172a;
                cursor: pointer;
                min-width: 200px;
                max-width: 260px;
                font-family: inherit;
                outline: none;
                transition: border-color .15s, box-shadow .15s;
            }
            .eb-preview-select:hover:not(:disabled) {
                border-color: #94a3b8;
            }
            .eb-preview-select:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37,99,235,.12);
            }
            .eb-preview-select:disabled {
                opacity: .55;
                cursor: not-allowed;
                background-color: #f1f5f9;
            }

            .eb-mode-badge {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 3px 9px;
                border-radius: 999px;
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .4px;
                white-space: nowrap;
                transition: all .15s;
            }
            .eb-mode-badge--template {
                background: #f1f5f9;
                color: #475569;
                border: 1px solid #e2e8f0;
            }
            .eb-mode-badge--internal {
                background: #eff6ff;
                color: #1d4ed8;
                border: 1px solid #bfdbfe;
            }
            .eb-mode-badge--external {
                background: #fef3c7;
                color: #92400e;
                border: 1px solid #fde68a;
            }

            /* Highlight untuk hasil substitusi variabel */
            .var-resolved {
                background: #dcfce7;
                color: #15803d;
                padding: 0 4px;
                border-radius: 3px;
                font-weight: 600;
            }
            .var-empty {
                background: #fef3c7;
                color: #92400e;
                padding: 0 4px;
                border-radius: 3px;
                font-style: italic;
                font-weight: 500;
            }
            .var-missing {
                background: #fee2e2;
                color: #b91c1c;
                padding: 0 4px;
                border-radius: 3px;
                font-weight: 600;
            }
            .var-template {
                background: #e2e8f0;
                color: #334155;
                padding: 0 5px;
                border-radius: 3px;
                font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                font-size: 0.92em;
                font-weight: 500;
            }

            /* Info bar body */
            .eb-body-info {
                font-size: 11px;
                color: #64748b;
                font-weight: 500;
                display: inline-flex;
                align-items: center;
                gap: 4px;
            }

            /* Legend bawah body */
            .eb-legend {
                display: flex;
                flex-wrap: wrap;
                gap: 12px;
                margin-top: 10px;
                font-size: 11px;
                color: #64748b;
            }
            .eb-legend-item {
                display: inline-flex;
                align-items: center;
                gap: 5px;
            }
            .eb-legend-swatch {
                width: 10px;
                height: 10px;
                border-radius: 3px;
                flex-shrink: 0;
            }
        </style>

        <header class="sticky top-0 z-20 bg-white border-b border-slate-200">
            <div class="max-w-[1400px] mx-auto px-6 max-[640px]:px-4 py-3.5 flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-500/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h1 class="text-[15px] font-bold leading-tight tracking-tight">Email Blast</h1>
                    <p class="text-[12.5px] text-slate-500 mt-0.5 leading-tight">Riwayat pengiriman &amp; kirim ulang</p>
                </div>
                <a href="{{ route('blast-email.new') }}" class="eb-btn eb-btn-dark eb-btn-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Baru
                </a>
            </div>
        </header>

        <main class="eb-main">
            <aside class="eb-aside bg-white border shadow-md border-slate-200 rounded-2xl overflow-hidden">
                <div class="p-3.5 border-b border-slate-100">
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <input type="text" id="searchInput" placeholder="Cari subjek atau penerima…"
                            class="w-full pl-9 pr-3 py-2 text-[13px] bg-slate-100/70 border border-transparent rounded-xl outline-none hover:bg-slate-100 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition placeholder:text-slate-400">
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-3" id="filterChips">
                        <button type="button" data-filter="all" class="eb-chip is-active">Semua <span
                                class="opacity-60 font-normal">·</span> <span data-count="all">0</span></button>
                        <button type="button" data-filter="draft" class="eb-chip">Draft <span
                                class="opacity-60 font-normal">·</span> <span data-count="draft">0</span></button>
                        <button type="button" data-filter="sent" class="eb-chip">Terkirim <span
                                class="opacity-60 font-normal">·</span> <span data-count="sent">0</span></button>
                        <button type="button" data-filter="partial" class="eb-chip">Sebagian <span
                                class="opacity-60 font-normal">·</span> <span data-count="partial">0</span></button>
                        <button type="button" data-filter="failed" class="eb-chip">Gagal <span
                                class="opacity-60 font-normal">·</span> <span data-count="failed">0</span></button>
                    </div>
                </div>
                <div class="eb-list-scroll eb-scroll" id="blastList"></div>
            </aside>

            <section class="min-w-0">
                <div id="emptyState" class="bg-white border border-slate-200 rounded-2xl p-14 text-center">
                    <div
                        class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-[15px] font-bold mb-1">Belum ada email blast dipilih</h3>
                    <p class="text-[13.5px] text-slate-500 eb-empty-text leading-relaxed">Pilih salah satu pengiriman di panel
                        kiri untuk melihat detail dan riwayat penerima.</p>
                </div>

                <div id="detailState" hidden class="space-y-5 ">
                    <div class="bg-white border shadow-md border-slate-200 rounded-2xl overflow-hidden">

                        {{-- ======== HEADER: META + ACTION + SUBJECT + PREVIEW TOOLBAR ======== --}}
                        <div class="px-5 py-4 border-b border-slate-100">

                            {{-- Row 1: meta + actions --}}
                            <div class="flex items-center justify-between gap-3 flex-wrap mb-3">
                                <div class="flex items-center gap-2 flex-wrap text-[11.5px] text-slate-500">
                                    <span id="detailStatusBadge" class="eb-badge"></span>
                                    <span class="opacity-40">·</span>
                                    <span id="detailDate"></span>
                                    <span class="opacity-40">·</span>
                                    <span id="detailCreatedBy"></span>
                                </div>
                                <div class="flex gap-1.5 flex-wrap shrink-0" id="actionButtons"></div>
                            </div>

                            {{-- Row 2: subject + preview toolbar (side-by-side) --}}
                            <div class="flex items-start justify-between gap-3 flex-wrap">
                                <div class="min-w-0 flex-1">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">
                                        Subject Email
                                    </div>
                                    <h2 id="detailSubject"
                                        class="text-[16px] font-bold leading-snug break-words tracking-tight"> </h2>
                                </div>

                                {{-- ★ REVISI UX: preview toolbar samping subject --}}
                                <div class="eb-preview-bar shrink-0">
                                    <span class="eb-preview-bar-label">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Preview
                                    </span>
                                    <select id="previewRecipientSelect" class="eb-preview-select">
                                        <option value="__template__">Template (placeholder)</option>
                                    </select>
                                    <span id="previewModeBadge" class="eb-mode-badge eb-mode-badge--template">Template</span>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 py-4 border-b border-slate-100">
                            <div class="flex items-center justify-between mb-2 text-[12px]">
                                <span class="font-semibold text-slate-700">Progress pengiriman</span>
                                <span id="detailProgressLabel" class="tabular-nums text-slate-500 font-medium">0 / 0</span>
                            </div>
                            <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden flex">
                                <div id="barSent" class="h-full bg-emerald-500 transition-all duration-300"
                                    style="width:0%"></div>
                                <div id="barFailed" class="h-full bg-red-500 transition-all duration-300" style="width:0%">
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-4 mt-3 text-[12px]">
                                <span class="inline-flex items-center gap-1.5 text-slate-600"><span
                                        class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Terkirim <strong
                                        class="text-slate-900 tabular-nums" id="statSent">0</strong></span>
                                <span class="inline-flex items-center gap-1.5 text-slate-600"><span
                                        class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Gagal <strong
                                        class="text-slate-900 tabular-nums" id="statFailed">0</strong></span>
                                <span class="inline-flex items-center gap-1.5 text-slate-600"><span
                                        class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> Pending <strong
                                        class="text-slate-900 tabular-nums" id="statPending">0</strong></span>
                            </div>
                        </div>

                        <div class="px-5 py-4 border-b border-slate-100">
                            <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Preview Email</h3>
                            <div class="eb-kv">
                                <span class="text-slate-400 font-medium">Dari</span>
                                <div class="text-slate-900 break-all" id="previewFrom">—</div>
                                <span class="text-slate-400 font-medium">Lampiran</span>
                                <div class="text-slate-900 break-all" id="previewAttach">—</div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <div class="flex items-center justify-between gap-2 mb-2 flex-wrap">
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Isi pesan</div>
                                    {{-- ★ Info bar: sinkron dengan dropdown --}}
                                    <div id="previewBodyInfo" class="eb-body-info">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Menampilkan: Template</span>
                                    </div>
                                </div>
                                <div id="previewBody"
                                    class="eb-body-scroll eb-scroll text-[13px] leading-[1.7] break-words text-slate-800 bg-slate-50 border border-slate-100 rounded-xl p-4">
                                </div>
                                {{-- Legend --}}
                                <div class="eb-legend" id="previewLegend">
                                    <span class="eb-legend-item">
                                        <span class="eb-legend-swatch" style="background:#dcfce7;border:1px solid #16a34a;"></span>
                                        Terisi dari data
                                    </span>
                                    <span class="eb-legend-item">
                                        <span class="eb-legend-swatch" style="background:#fef3c7;border:1px solid #d97706;"></span>
                                        Variabel kosong
                                    </span>
                                    <span class="eb-legend-item">
                                        <span class="eb-legend-swatch" style="background:#fee2e2;border:1px solid #dc2626;"></span>
                                        Tidak ditemukan
                                    </span>
                                    <span class="eb-legend-item">
                                        <span class="eb-legend-swatch" style="background:#e2e8f0;border:1px solid #94a3b8;"></span>
                                        Placeholder (mode template)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="px-5 py-3 flex items-center justify-between border-b border-slate-100 flex-wrap gap-2">
                                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Daftar Penerima</h3>
                                <div class="flex gap-1 flex-wrap" id="recipientTabs">
                                    <button type="button" data-rtab="all" class="eb-chip is-active">
                                        Semua <span class="opacity-60 font-normal">·</span>
                                        <span data-rcount="all">0</span>
                                    </button>

                                    <button type="button" data-rtab="sent" class="eb-chip">
                                        Terkirim <span class="opacity-60 font-normal">·</span>
                                        <span data-rcount="sent">0</span>
                                    </button>

                                    <button type="button" data-rtab="bounced" class="eb-chip">
                                        Bounce <span class="opacity-60 font-normal">·</span>
                                        <span data-rcount="bounced">0</span>
                                    </button>

                                    <button type="button" data-rtab="failed" class="eb-chip">
                                        Gagal <span class="opacity-60 font-normal">·</span>
                                        <span data-rcount="failed">0</span>
                                    </button>

                                    <button type="button" data-rtab="pending" class="eb-chip">
                                        Pending <span class="opacity-60 font-normal">·</span>
                                        <span data-rcount="pending">0</span>
                                    </button>
                                </div>
                            </div>
                            <div class="eb-recipient-scroll eb-scroll" id="recipientList"></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <div class="fixed inset-0 z-[100] flex items-center justify-center p-5 bg-slate-900/40" id="confirmModal" hidden>
            <div class="eb-modal-card">
                <div class="px-6 pt-6 pb-5">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center mx-auto mb-4"
                        id="confirmIconWrap">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            id="confirmIconSvg"></svg>
                    </div>
                    <h3 class="text-[15px] font-bold text-center mb-1.5" id="confirmTitle">Kirim Ulang?</h3>
                    <p class="text-[13px] text-slate-600 text-center leading-relaxed mb-5" id="confirmText"></p>
                    <div class="flex justify-end gap-2">
                        <button type="button" class="eb-btn eb-btn-light" data-close-confirm>Batal</button>
                        <button type="button" class="eb-btn eb-btn-dark" id="btnConfirm">Ya, Lanjutkan</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ MODAL EDIT EMAIL PENERIMA ============ --}}
        <div class="fixed inset-0 z-[110] flex items-center justify-center p-5 bg-slate-900/50" id="editEmailModal" hidden>
            <div class="eb-modal-card">
                <div class="px-6 pt-6 pb-5">
                    <div
                        class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4 border-2 border-blue-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <h3 class="text-[15px] font-bold text-center mb-1.5">Edit Email Penerima</h3>
                    <p class="text-[12.5px] text-slate-500 text-center mb-4" id="editEmailTarget">—</p>

                    <div class="mb-2">
                        <div class="text-[11.5px] text-slate-400 line-through break-all mb-1" id="editEmailOld">—</div>
                        <input type="email" id="editEmailInput"
                            class="w-full px-3 py-2 text-[13px] bg-white border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                            placeholder="Email baru…">
                    </div>

                    <div class="flex justify-end gap-2 mt-5">
                        <button type="button" class="eb-btn eb-btn-light" data-close-edit-email>Batal</button>
                        <button type="button" class="eb-btn eb-btn-dark" id="btnSaveEditEmail">Simpan</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============ MODAL KONFIRMASI RESEND ============ --}}
        <div class="fixed inset-0 z-[120] flex items-center justify-center p-5 bg-slate-900/60" id="resendConfirmModal"
            hidden>
            <div class="eb-modal-card">
                <div class="px-6 pt-6 pb-5">
                    <div
                        class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4 border-2 border-blue-200">
                        ✉</div>
                    <h3 class="text-[15px] font-bold text-center mb-1.5">Kirim Ulang Sekarang?</h3>
                    <p class="text-[13px] text-slate-600 text-center mb-1.5">Email sudah diubah menjadi:</p>
                    <p class="text-[13.5px] text-slate-900 font-semibold text-center mb-5 break-all" id="rcEmail">—</p>
                    <div class="flex justify-end gap-2">
                        <button type="button" class="eb-btn eb-btn-light" data-close-rc>Nanti Saja</button>
                        <button type="button" class="eb-btn eb-btn-dark" id="btnConfirmResendSingle">Ya, Kirim
                            Ulang</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hidden form: resend (action di-set dinamis per blast) --}}
        <form id="form-resend" method="POST" data-base-url="{{ route('blast-email.resend', ['id' => '__ID__']) }}"
            style="display:none">
            @csrf
            <input type="hidden" name="mode" id="resendMode">
        </form>


        {{-- Hidden form: destroy (action di-set dinamis per blast) --}}
        <form id="form-destroy" method="POST" data-base-url="{{ route('blast-email.destroy', ['id' => '__ID__']) }}"
            style="display:none">
            @csrf
            @method('DELETE')
        </form>

        {{-- ============ MODAL EDIT EMAIL GAGAL ============ --}}
        <div id="editFailedModal" class="fixed inset-0 z-[100] flex items-center justify-center p-5 bg-slate-900/50" hidden>
            <div class="w-[min(720px,100%)] bg-white rounded-xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Edit Email Penerima Gagal</h3>
                        <p class="text-[12.5px] text-slate-500 mt-0.5" id="efSubject">—</p>
                    </div>
                    <button type="button" class="text-slate-400 hover:text-slate-700 text-2xl leading-none"
                        onclick="closeEditFailedModal()">×</button>
                </div>

                <div class="p-6 overflow-y-auto flex-1">
                    <div id="efLoading" class="text-center py-8 text-slate-500 text-[13px]">Memuat penerima…</div>
                    <div id="efEmpty" class="text-center py-8 text-slate-500 text-[13px]" hidden>
                        Tidak ada penerima yang gagal.
                    </div>
                    <div id="efList" class="space-y-3"></div>
                </div>
            </div>
        </div>

        {{-- ============ MODAL KONFIRMASI RESEND ============ --}}
        <div id="resendConfirmModal" class="fixed inset-0 z-[110] flex items-center justify-center p-5 bg-slate-900/60"
            hidden>
            <div class="w-[min(420px,100%)] bg-white rounded-xl shadow-2xl overflow-hidden">
                <div class="px-6 pt-6 pb-5">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mx-auto mb-3.5 border-2 border-blue-200">
                        ✉</div>
                    <h3 class="text-base font-bold text-center mb-1.5">Kirim Ulang Sekarang?</h3>
                    <p class="text-[13.5px] text-slate-600 text-center mb-1.5">
                        Email sudah diubah menjadi:
                    </p>
                    <p class="text-[13.5px] text-slate-900 font-semibold text-center mb-5 break-all" id="rcEmail">—</p>
                    <div class="flex justify-end gap-2">
                        <button type="button" class="btn btn-secondary" onclick="closeResendConfirm()">Nanti Saja</button>
                        <button type="button" class="btn btn-primary" id="rcYesBtn">
                            Ya, Kirim Ulang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('script-base')
        @include('kelola_data.pegawai.js.alert-success-from-controller')
        <script>
            /* ========================================================
            EDIT EMAIL PENERIMA GAGAL + RESEND PER-ITEM
            ======================================================== */
            let efCurrentBlastId = null;
            let efPendingResend = null; // { blastId, recipientId, email }

            const EF_CSRF = '{{ csrf_token() }}';

            async function openEditFailedModal(blastId, subject) {
                efCurrentBlastId = blastId;
                document.getElementById('efSubject').textContent = subject || '';
                document.getElementById('efLoading').hidden = false;
                document.getElementById('efEmpty').hidden = true;
                document.getElementById('efList').innerHTML = '';
                document.getElementById('editFailedModal').hidden = false;

                try {
                    const res = await fetch(`/blast-email/${blastId}/status`, {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    const failed = (data.recipients || []).filter(r =>
                        r.status === 'failed' || r.delivery_status === 'bounced'
                    );

                    document.getElementById('efLoading').hidden = true;

                    if (!failed.length) {
                        document.getElementById('efEmpty').hidden = false;
                        return;
                    }

                    document.getElementById('efList').innerHTML = failed.map(r => `
                <div class="border border-slate-200 rounded-lg p-3.5 bg-slate-50" data-row="${r.id}">
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <div class="text-[13px] font-semibold text-slate-900">
                            ${escapeHtml(r.name || '(tanpa nama)')}
                        </div>
                        <span class="text-[10.5px] font-semibold px-2 py-0.5 rounded bg-red-100 text-red-700 border border-red-200">
                            ${escapeHtml(r.delivery_status === 'bounced' ? 'Bounced' : 'Failed')}
                        </span>
                    </div>
                    ${r.error_message
                        ? `<div class="text-[12px] text-red-600 mb-2.5">${escapeHtml(r.error_message)}</div>`
                        : ''}
                    <div class="flex gap-2 items-center flex-wrap">
                        <div class="text-[11.5px] text-slate-400 line-through break-all">
                            ${escapeHtml(r.email)}
                        </div>
                        <span class="text-slate-400 text-xs">→</span>
                        <input type="email"
                            class="field-input flex-1 min-w-[220px] text-[13px]"
                            data-input-email
                            value="${escapeHtml(r.email)}"
                            placeholder="Email baru…">
                        <button type="button"
                                class="btn btn-primary btn-sm"
                                data-save-btn>
                            Simpan
                        </button>
                    </div>
                </div>
            `).join('');
                } catch (err) {
                    document.getElementById('efLoading').hidden = true;
                    document.getElementById('efList').innerHTML =
                        `<div class="text-red-600 text-[13px]">Gagal memuat: ${escapeHtml(err.message)}</div>`;
                }
            }

            function closeEditFailedModal() {
                document.getElementById('editFailedModal').hidden = true;
                efCurrentBlastId = null;
            }

            /* Delegated click untuk tombol Simpan di dalam modal */
            document.getElementById('efList').addEventListener('click', async (e) => {
                const saveBtn = e.target.closest('[data-save-btn]');
                if (!saveBtn) return;

                const row = saveBtn.closest('[data-row]');
                const recipientId = parseInt(row.dataset.row, 10);
                const emailInput = row.querySelector('[data-input-email]');
                const newEmail = emailInput.value.trim();

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(newEmail)) {
                    emailInput.classList.add('!border-red-500');
                    emailInput.focus();
                    setTimeout(() => emailInput.classList.remove('!border-red-500'), 2000);
                    return;
                }

                saveBtn.disabled = true;
                saveBtn.textContent = 'Menyimpan…';

                try {
                    const res = await fetch(`/blast-email/${efCurrentBlastId}/edit-recipient`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': EF_CSRF,
                        },
                        body: JSON.stringify({
                            recipient_id: recipientId,
                            email: newEmail
                        }),
                    });

                    const data = await res.json();

                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Gagal menyimpan.');
                    }

                    // Sukses simpan — sembunyikan row, tampilkan popup konfirmasi resend
                    row.style.opacity = '0.5';
                    row.querySelector('[data-save-btn]').textContent = 'Tersimpan ✓';

                    efPendingResend = {
                        blastId: efCurrentBlastId,
                        recipientId: recipientId,
                        email: data.email,
                    };

                    document.getElementById('rcEmail').textContent = data.email;
                    document.getElementById('resendConfirmModal').hidden = false;

                } catch (err) {
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Simpan';
                    alert('Gagal: ' + err.message);
                }
            });

            function closeResendConfirm() {
                document.getElementById('resendConfirmModal').hidden = true;
                efPendingResend = null;

                // Refresh daftar di modal supaya row yang sudah diedit hilang
                if (efCurrentBlastId) {
                    openEditFailedModal(efCurrentBlastId, document.getElementById('efSubject').textContent);
                }
            }

            document.getElementById('rcYesBtn').addEventListener('click', async () => {
                if (!efPendingResend) return;

                const btn = document.getElementById('rcYesBtn');
                btn.disabled = true;
                btn.textContent = 'Mengirim…';

                try {
                    const res = await fetch(`/blast-email/${efPendingResend.blastId}/resend-single`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': EF_CSRF,
                        },
                        body: JSON.stringify({
                            recipient_id: efPendingResend.recipientId
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal kirim ulang.');

                    document.getElementById('resendConfirmModal').hidden = true;
                    efPendingResend = null;

                    // Reload halaman supaya status terbaru tampil
                    window.location.reload();

                } catch (err) {
                    btn.disabled = false;
                    btn.textContent = 'Ya, Kirim Ulang';
                    alert('Gagal kirim ulang: ' + err.message);
                }
            });

            function escapeHtml(s) {
                return String(s ?? '').replace(/[&<>"']/g, c => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [c]));
            }

            /* Tutup modal kalau klik area gelap */
            document.getElementById('editFailedModal').addEventListener('click', e => {
                if (e.target.id === 'editFailedModal') closeEditFailedModal();
            });
        </script>
        <script>
            const BLASTS = @json($blasts);
            const ROUTE_EDIT_RECIPIENT  = '{{ route('blast-email.edit-recipient', ['idBlast' => '__ID__']) }}';
            const ROUTE_RESEND_SINGLE   = '{{ route('blast-email.resend-single',  ['idBlast' => '__ID__']) }}';

            const $ = (s, r = document) => r.querySelector(s);
            const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [c]));

            /* =========================================================
               ★ REVISI UX: PREVIEW PER-RECIPIENT + HIGHLIGHT VARS
               ========================================================= */

            /**
             * Normalisasi key variabel — sama seperti backend:
             * lowercase + tanpa separator (spasi, underscore, dash).
             */
            function normalizeVarKey(s) {
                return String(s ?? '').toLowerCase().replace(/[\s_\-]+/g, '');
            }

            /**
             * Render {variable} di HTML/teks memakai map variabel.
             * Mode:
             *  - 'template'  → wrap placeholder dengan .var-template (abu, monospace)
             *  - 'recipient' → substitusi nilai; beri highlight sesuai status:
             *                  - value ada & tidak kosong → .var-resolved (hijau)
             *                  - value kosong            → .var-empty (kuning)
             *                  - key tidak ditemukan     → .var-missing (merah)
             */
            function renderWithVars(html, vars, mode) {
                const lookup = {};
                if (mode === 'recipient') {
                    Object.keys(vars || {}).forEach(k => {
                        lookup[normalizeVarKey(k)] = vars[k];
                    });
                }

                return String(html || '').replace(/\{(\w+)\}/g, (match, name) => {
                    if (mode === 'template') {
                        return `<span class="var-template">${match}</span>`;
                    }

                    const normKey = normalizeVarKey(name);
                    if (Object.prototype.hasOwnProperty.call(lookup, normKey)) {
                        const val = lookup[normKey];
                        if (val === null || val === undefined || val === '') {
                            return `<span class="var-empty" title="Variabel kosong">(kosong)</span>`;
                        }
                        return `<span class="var-resolved">${esc(String(val))}</span>`;
                    }
                    return `<span class="var-missing" title="Variabel tidak ditemukan">${match}</span>`;
                });
            }

            /**
             * Isi dropdown "Preview untuk" berdasarkan recipients milik blast.
             *  - "Template (placeholder)" selalu ada
             *  - Internal & External di-group pakai optgroup
             *  - Jika belum ada penerima → dropdown disabled
             *  - Selection dipertahankan kalau masih valid
             */
            function populatePreviewRecipientSelect(blast) {
                const select = $('#previewRecipientSelect');
                if (!select) return;

                const prev = select.value;
                const recipients = blast.recipients || [];

                if (!recipients.length) {
                    select.innerHTML = '<option value="__template__">Template (placeholder)</option>';
                    select.disabled = true;
                    return;
                }

                select.disabled = false;

                const opts = ['<option value="__template__">Template (placeholder)</option>'];

                const internal = recipients.filter(r => !!r.user_id);
                const external = recipients.filter(r => !r.user_id);

                if (internal.length) {
                    opts.push('<optgroup label="Internal">');
                    internal.forEach(r => {
                        opts.push(`<option value="${esc(r.id)}">${esc(r.name || '(tanpa nama)')}</option>`);
                    });
                    opts.push('</optgroup>');
                }
                if (external.length) {
                    opts.push('<optgroup label="External">');
                    external.forEach(r => {
                        opts.push(`<option value="${esc(r.id)}">${esc(r.email || '(tanpa email)')}</option>`);
                    });
                    opts.push('</optgroup>');
                }

                select.innerHTML = opts.join('');

                if (prev && Array.from(select.options).some(o => o.value === prev)) {
                    select.value = prev;
                } else {
                    select.value = '__template__';
                }
            }

            /**
             * Ambil konteks preview saat ini dari dropdown:
             *  { isTemplate, recipient, vars, mode }
             */
            function getPreviewContext(blast) {
                const select = $('#previewRecipientSelect');
                const selectedVal = select?.value || '__template__';

                if (selectedVal === '__template__') {
                    return {
                        isTemplate: true,
                        recipient: null,
                        vars: {},
                        mode: 'template'
                    };
                }

                const recipientId = parseInt(selectedVal, 10);
                const recipient = (blast.recipients || []).find(
                    r => parseInt(r.id, 10) === recipientId
                );

                if (!recipient) {
                    return {
                        isTemplate: true,
                        recipient: null,
                        vars: {},
                        mode: 'template'
                    };
                }

                return {
                    isTemplate: false,
                    recipient,
                    vars: recipient.variables || {},
                    mode: 'recipient'
                };
            }

            /**
             * ★ REVISI: render subject + body + badge + info bar sekaligus.
             */
            function renderPreviewFor(blast) {
                if (!blast) return;

                const ctx = getPreviewContext(blast);

                /* ---- Subject ---- */
                const subjectEl = $('#detailSubject');
                if (subjectEl) {
                    const subject = blast.subject || '';
                    if (!subject) {
                        subjectEl.innerHTML = '<span class="eb-subject-placeholder">(Tanpa subjek)</span>';
                    } else {
                        subjectEl.innerHTML = renderWithVars(subject, ctx.vars, ctx.mode);
                    }
                }

                /* ---- Body ---- */
                const bodyEl = $('#previewBody');
                if (bodyEl) {
                    const body = blast.body || '';
                    if (!body) {
                        bodyEl.innerHTML = '—';
                    } else {
                        bodyEl.innerHTML = renderWithVars(body, ctx.vars, ctx.mode);
                    }
                }

                /* ---- Badge mode ---- */
                const badge = $('#previewModeBadge');
                if (badge) {
                    if (ctx.isTemplate) {
                        badge.textContent = 'Template';
                        badge.className = 'eb-mode-badge eb-mode-badge--template';
                    } else if (ctx.recipient.user_id) {
                        badge.textContent = 'Internal';
                        badge.className = 'eb-mode-badge eb-mode-badge--internal';
                    } else {
                        badge.textContent = 'External';
                        badge.className = 'eb-mode-badge eb-mode-badge--external';
                    }
                }

                /* ---- Info bar body ---- */
                const infoEl = $('#previewBodyInfo');
                if (infoEl) {
                    let text;
                    if (ctx.isTemplate) {
                        text = 'Menampilkan: Template (placeholder terlihat)';
                    } else {
                        const label = ctx.recipient.user_id
                            ? (ctx.recipient.name || '(tanpa nama)')
                            : (ctx.recipient.email || '(tanpa email)');
                        text = `Menampilkan: ${label}`;
                    }
                    infoEl.innerHTML = `
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>${esc(text)}</span>`;
                }
            }

            /* ============ END PREVIEW PER-RECIPIENT ============ */

            const ICON_MAIL =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>';
            const ICON_TRASH =
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>';

            const statusMeta = {
                draft: {
                    label: 'Draft',
                    cls: 'eb-badge--draft',
                    dot: 'bg-slate-400'
                },
                sent: {
                    label: 'Terkirim',
                    cls: 'eb-badge--sent',
                    dot: 'bg-emerald-500'
                },
                partial: {
                    label: 'Sebagian',
                    cls: 'eb-badge--partial',
                    dot: 'bg-amber-500'
                },
                failed: {
                    label: 'Gagal',
                    cls: 'eb-badge--failed',
                    dot: 'bg-red-500'
                },
                sending: {
                    label: 'Mengirim',
                    cls: 'eb-badge--sending',
                    dot: 'bg-blue-500'
                },
                queued: {
                    label: 'Menunggu',
                    cls: 'eb-badge--queued',
                    dot: 'bg-slate-400'
                },
                pending: {
                    label: 'Pending',
                    cls: 'eb-badge--queued',
                    dot: 'bg-slate-400'
                },
                bounced: {
                    label: 'Bounce',
                    cls: 'eb-badge--failed',
                    dot: 'bg-red-500'
                },
            };

            function countByStatus(b) {
                const c = {
                    sent: 0,
                    failed: 0,
                    bounced: 0,
                    pending: 0
                };

                (b.recipients || []).forEach(r => {
                    if (r.delivery_status === 'bounced') {
                        c.bounced++;
                    } else if (r.status === 'sent') {
                        c.sent++;
                    } else if (r.status === 'failed') {
                        c.failed++;
                    } else {
                        c.pending++;
                    }
                });

                return c;
            }

            const state = {
                selectedId: null,
                filterBlast: 'all',
                searchQuery: '',
                filterRecipient: 'all'
            };

            /* ── SUBMIT HELPERS (route dengan {id}) ── */
            function submitResend(blastId, mode) {
                const form = document.getElementById('form-resend');
                form.action = form.dataset.baseUrl.replace('__ID__', encodeURIComponent(blastId));
                document.getElementById('resendMode').value = mode;
                document.querySelectorAll('#actionButtons button').forEach(b => b.disabled = true);
                form.submit();
            }

            function submitDestroy(blastId) {
                const form = document.getElementById('form-destroy');
                form.action = form.dataset.baseUrl.replace('__ID__', encodeURIComponent(blastId));
                document.querySelectorAll('#actionButtons button').forEach(b => b.disabled = true);
                form.submit();
            }

            /* ── LEFT LIST ──────────────────────────── */
            function renderBlastList() {
                const counts = {
                    all: 0,
                    draft: 0,
                    sent: 0,
                    partial: 0,
                    failed: 0
                };
                BLASTS.forEach(b => {
                    counts.all++;
                    if (counts[b.status] !== undefined) counts[b.status]++;
                });
                Object.entries(counts).forEach(([k, v]) => {
                    const el = $(`[data-count="${k}"]`);
                    if (el) el.textContent = v;
                });

                const filtered = BLASTS.filter(b => {
                    if (state.filterBlast !== 'all' && b.status !== state.filterBlast) return false;
                    if (state.searchQuery) {
                        const q = state.searchQuery.toLowerCase();
                        if (!b.subject.toLowerCase().includes(q) &&
                            !(b.recipients || []).some(r => (r.email || '').toLowerCase().includes(q) || (r.name || '')
                                .toLowerCase().includes(q))) return false;
                    }
                    return true;
                });

                const el = $('#blastList');
                if (!filtered.length) {
                    el.innerHTML =
                        `<div class="px-4 py-12 text-center text-[13px] text-slate-400">Tidak ada email blast yang cocok.</div>`;
                    return;
                }

                el.innerHTML = filtered.map(b => {
                    const c = countByStatus(b);
                    const meta = statusMeta[b.status] ?? statusMeta.queued;
                    const active = state.selectedId === b.id;
                    const pctSent = b.totalRecipients ? Math.round((c.sent / b.totalRecipients) * 100) : 0;
                    const pctFail = b.totalRecipients ? Math.round((c.failed / b.totalRecipients) * 100) : 0;
                    const pct = b.totalRecipients ? Math.round(((c.sent + c.failed) / b.totalRecipients) * 100) : 0;

                    return `
        <button type="button" data-blast-id="${b.id}" class="eb-item${active ? ' is-active' : ''}">
        <div class="flex items-start gap-2 mb-1.5">
            <div class="flex-1 min-w-0">
            <div class="text-[13.5px] font-semibold leading-snug eb-clamp-2">${esc(b.subject)}</div>
            </div>
            <span class="eb-badge ${meta.cls} shrink-0"><span class="eb-dot ${meta.dot}"></span>${meta.label}</span>
        </div>
        <div class="text-[11.5px] text-slate-500 mb-2 flex items-center gap-1.5 flex-wrap">
            <span>${esc(b.createdAt)}</span><span class="opacity-40">·</span><span>${esc(b.createdBy)}</span>
        </div>
        ${b.status === 'draft'
            ? `<div class="text-[11.5px] text-slate-400 italic">Belum dikirim · ${b.totalRecipients} penerima</div>`
            : `<div class="h-1 bg-slate-100 rounded-full overflow-hidden flex">
                            <div class="h-full bg-emerald-500" style="width:${pctSent}%"></div>
                            <div class="h-full bg-red-500" style="width:${pctFail}%"></div>
                        </div>
                        <div class="flex items-center justify-between mt-1.5 text-[11px]">
                            <div class="flex items-center gap-2.5 text-slate-500">
                            <span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>${c.sent}</span>
                            <span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>${c.failed}</span>
                            <span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>${c.pending}</span>
                            </div>
                            <span class="text-slate-500 tabular-nums font-semibold">${pct}%</span>
                        </div>`}
        </button>`;
                }).join('');

                $$('[data-blast-id]').forEach(btn => btn.addEventListener('click', () => selectBlast(btn.dataset.blastId)));
            }

            /* ── DETAIL ─────────────────────────────── */
            function selectBlast(id) {
                state.selectedId = id;
                state.filterRecipient = 'all';
                $$('[data-rtab]').forEach(b => b.classList.toggle('is-active', b.dataset.rtab === 'all'));
                renderBlastList();
                renderDetail();
            }

            function renderDetail() {
                const blast = BLASTS.find(b => b.id === state.selectedId);
                if (!blast) {
                    $('#emptyState').hidden = false;
                    $('#detailState').hidden = true;
                    return;
                }
                $('#emptyState').hidden = true;
                $('#detailState').hidden = false;

                const meta = statusMeta[blast.status] ?? statusMeta.queued;
                $('#detailStatusBadge').className = 'eb-badge ' + meta.cls;
                $('#detailStatusBadge').innerHTML = `<span class="eb-dot ${meta.dot}"></span>${meta.label}`;
                $('#detailDate').textContent = blast.createdAt;
                $('#detailCreatedBy').textContent = blast.createdBy;

                renderActions(blast);

                const c = countByStatus(blast);
                const pctSent = blast.totalRecipients ? (c.sent / blast.totalRecipients * 100) : 0;
                const pctFail = blast.totalRecipients ? (c.failed / blast.totalRecipients * 100) : 0;
                $('#barSent').style.width = pctSent + '%';
                $('#barFailed').style.width = pctFail + '%';
                $('#statSent').textContent = c.sent;
                $('#statFailed').textContent = c.failed;
                $('#statPending').textContent = c.pending;
                $('#detailProgressLabel').textContent = `${c.sent + c.failed} / ${blast.totalRecipients}`;

                $('#previewFrom').textContent = blast.from;

                const att = $('#previewAttach');
                if (blast.attachment?.type === 'url') {
                    att.innerHTML = `
        <span class="inline-flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
            </svg>
            <a href="${esc(blast.attachment.url)}" target="_blank" class="text-blue-600 hover:underline break-all">${esc(blast.attachment.url)}</a>
        </span>`;
                } else if (blast.attachment?.type === 'file') {
                    att.innerHTML = `
        <span class="inline-flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
            ${esc(blast.attachment.name)}
        </span>`;
                } else {
                    att.textContent = '—';
                }

                // ★ REVISI UX: populate dropdown + render subject & body sekaligus
                populatePreviewRecipientSelect(blast);
                renderPreviewFor(blast);

                $(`[data-rcount="all"]`).textContent = (blast.recipients || []).length;
                $(`[data-rcount="sent"]`).textContent = c.sent;
                $(`[data-rcount="bounced"]`).textContent = c.bounced;
                $(`[data-rcount="failed"]`).textContent = c.failed;
                $(`[data-rcount="pending"]`).textContent = c.pending;

                renderRecipientList();
            }

            function renderActions(blast) {
                const wrap = $('#actionButtons');
                const btns = [];

                if (blast.canSend) {
                    btns.push(`<button type="button" class="eb-btn eb-btn-dark eb-btn-sm" data-action="send">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
        Kirim Sekarang
        </button>`);
                }

                if (blast.canResend) {
                    if (blast.hasPendingOrFailed) {
                        btns.push(`<button type="button" class="eb-btn eb-btn-dark eb-btn-sm" data-action="resend-pending">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Kirim Ulang yang Gagal
        </button>`);
                    }
                    btns.push(`<button type="button" class="eb-btn eb-btn-light eb-btn-sm" data-action="resend-all">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        Kirim Ulang Semua
        </button>`);
                }

                if (blast.status === 'sending') {
                    btns.push(`<button type="button" class="eb-btn eb-btn-light eb-btn-sm" disabled>Memproses…</button>`);
                }

                btns.push(`<button type="button" class="eb-btn eb-btn-danger eb-btn-sm" data-action="delete">Hapus</button>`);

                wrap.innerHTML = btns.join('');
                $$('[data-action]', wrap).forEach(btn => {
                    btn.addEventListener('click', () => handleAction(btn.dataset.action, blast));
                });
            }

            function renderRecipientList() {
                const blast = BLASTS.find(b => b.id === state.selectedId);
                if (!blast) return;

                const recipients = blast.recipients || [];

                const filtered = recipients.filter(r => {
                    if (state.filterRecipient === 'all') return true;
                    if (state.filterRecipient === 'bounced') {
                        return r.delivery_status === 'bounced';
                    }
                    if (state.filterRecipient === 'sent') {
                        return r.status === 'sent' && r.delivery_status !== 'bounced';
                    }
                    if (state.filterRecipient === 'failed') {
                        return r.status === 'failed' && r.delivery_status !== 'bounced';
                    }
                    if (state.filterRecipient === 'pending') {
                        return ['pending', 'sending'].includes(r.status);
                    }
                    return true;
                });

                const el = $('#recipientList');

                if (!filtered.length) {
                    el.innerHTML = `
                        <div class="px-4 py-10 text-center text-[13px] text-slate-400">
                            Tidak ada penerima pada filter ini.
                        </div>
                    `;
                    return;
                }

                el.innerHTML = filtered.map(r => {
                    const isBounced = r.delivery_status === 'bounced';

                    const meta = isBounced ?
                        statusMeta.bounced :
                        (statusMeta[r.status] ?? statusMeta.pending);

                    let detail = '';

                    if (isBounced) {
                        detail = `
                            <span class="text-red-600 font-medium">
                                ${esc(r.error_message || 'Email mengalami bounce')}
                            </span>
                        `;
                    } else if (r.status === 'sent' && r.sentAt) {
                        detail = `
                            <span class="text-emerald-700">
                                Terkirim ${esc(r.sentAt)}
                            </span>
                        `;
                    } else if (r.status === 'failed' && r.error_message) {
                        detail = `
                            <span class="text-red-600">
                                ${esc(r.error_message)}
                            </span>
                        `;
                    } else if (r.status === 'sending') {
                        detail = `
                            <span class="text-blue-600">
                                Mengirim… (percobaan ke-${r.attempts ?? 1})
                            </span>
                        `;
                    }

                    // ★ BARU: tombol edit hanya muncul untuk failed/bounced
                    const canEdit = isBounced || r.status === 'failed';

                    return `
                        <div class="flex items-start gap-3 px-5 py-3 border-b border-slate-100 last:border-b-0 hover:bg-slate-50/60 transition">
                            <div class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-[12px] font-bold text-slate-500 shrink-0 mt-0.5">
                                ${esc((r.name || r.email || '?').slice(0, 1).toUpperCase())}
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2 flex-wrap">
                                    <div class="min-w-0 flex-1">
                                        <div class="text-[13px] font-semibold text-slate-900 leading-tight truncate">
                                            ${esc(r.name ?? '—')}
                                        </div>

                                        <div class="text-[12.5px] text-slate-500 leading-tight mt-0.5 truncate">
                                            ${esc(r.email)}
                                        </div>

                                        <div class="recipient-category text-[11px] text-blue-600 font-medium mt-1">
                                            ${esc(r.category || 'Tidak diketahui')}
                                        </div>
                                    </div>

                                    <span class="eb-badge ${meta.cls} shrink-0">
                                        <span class="eb-dot ${meta.dot}"></span>
                                        ${meta.label}
                                    </span>
                                </div>

                                <div class="text-[11.5px] mt-1 leading-snug flex items-center gap-2 flex-wrap">
                                    ${detail}
                                    ${canEdit ? `
                                        <button type="button"
                                                class="text-[11.5px] font-semibold text-blue-600 hover:underline"
                                                data-edit-email
                                                data-blast-id="${esc(blast.id)}"
                                                data-recipient-id="${r.id}"
                                                data-email="${esc(r.email)}"
                                                data-name="${esc(r.name || '')}">
                                            Edit email
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            /* ── ACTIONS ───────────────────────────── */
            function handleAction(action, blast) {
                if (action === 'send') {
                    showConfirm({
                        title: 'Kirim Sekarang?',
                        text: `Email akan dikirim ke ${blast.totalRecipients} penerima. Aksi ini tidak bisa dibatalkan.`,
                        onConfirm: () => {
                            // Kalau mau wire juga: bikin form serupa dengan data-base-url route('blast-email.send', ['id' => '__ID__'])
                            alert(`Demo: POST /blast-email/${blast.id}/send`);
                        }
                    });
                } else if (action === 'resend-pending') {
                    const failed = blast.recipients.filter(r => r.status !== 'sent').length;
                    showConfirm({
                        title: 'Kirim Ulang yang Gagal?',
                        text: `Email akan dikirim ulang ke ${failed} penerima yang belum berhasil (gagal + pending). Yang sudah sukses tidak dikirimi ulang.`,
                        onConfirm: () => submitResend(blast.id, 'pending')
                    });
                } else if (action === 'resend-all') {
                    showConfirm({
                        title: 'Kirim Ulang ke Semua?',
                        text: `Email akan dikirim ulang ke SEMUA ${blast.totalRecipients} penerima, termasuk yang sudah berhasil. Lanjutkan?`,
                        onConfirm: () => submitResend(blast.id, 'all')
                    });
                } else if (action === 'delete') {
                    showConfirm({
                        title: 'Hapus Email Blast?',
                        text: `Email blast "${blast.subject}" akan dihapus permanen. Lanjutkan?`,
                        iconType: 'delete',
                        onConfirm: () => submitDestroy(blast.id)
                    });
                }
            }

            function showConfirm({
                title,
                text,
                iconType,
                onConfirm
            }) {
                const iconWrap = $('#confirmIconWrap');
                const iconSvg = $('#confirmIconSvg');

                if (iconType === 'delete') {
                    iconWrap.className =
                        'w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-4';
                    iconSvg.innerHTML = ICON_TRASH;
                } else {
                    iconWrap.className =
                        'w-12 h-12 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center mx-auto mb-4';
                    iconSvg.innerHTML = ICON_MAIL;
                }

                $('#confirmTitle').textContent = title;
                $('#confirmText').textContent = text;
                const modal = $('#confirmModal');
                modal.hidden = false;

                const close = () => {
                    modal.hidden = true;
                };
                $$('[data-close-confirm]').forEach(b => b.onclick = close);
                modal.onclick = e => {
                    if (e.target === modal) close();
                };
                $('#btnConfirm').onclick = () => {
                    close();
                    onConfirm();
                };
            }

            /* ── EVENTS ────────────────────────────── */
            $('#searchInput').addEventListener('input', e => {
                state.searchQuery = e.target.value.trim();
                renderBlastList();
            });

            $('#filterChips').addEventListener('click', e => {
                const btn = e.target.closest('[data-filter]');
                if (!btn) return;
                state.filterBlast = btn.dataset.filter;
                $$('[data-filter]').forEach(b => b.classList.toggle('is-active', b.dataset.filter === state
                    .filterBlast));
                renderBlastList();
            });

            $('#recipientTabs').addEventListener('click', e => {
                const btn = e.target.closest('[data-rtab]');
                if (!btn) return;
                state.filterRecipient = btn.dataset.rtab;
                $$('[data-rtab]').forEach(b => b.classList.toggle('is-active', b.dataset.rtab === state
                    .filterRecipient));
                renderRecipientList();
            });

            // ★ REVISI UX: dropdown preview berubah → re-render subject + body + badge + info
            $('#previewRecipientSelect').addEventListener('change', () => {
                const blast = BLASTS.find(b => b.id === state.selectedId);
                if (blast) renderPreviewFor(blast);
            });

            /* ── INIT ──────────────────────────────── */
            renderBlastList();
            if (BLASTS.length) selectBlast(BLASTS[0].id);
            else {
                $('#emptyState').hidden = false;
                $('#detailState').hidden = true;
            }

            /* ── AUTO REFRESH STATUS EMAIL BLAST ── */

            async function refreshBlastStatuses() {
                for (const blast of BLASTS) {
                    if (!['sending', 'sent', 'partial', 'failed'].includes(blast.status)) {
                        continue;
                    }

                    try {
                        const url = `{{ url('/blast-email') }}/${encodeURIComponent(blast.id)}/status`;

                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (!response.ok) continue;

                        const data = await response.json();

                        if (!data.recipients) continue;

                        // ★ REVISI: preserve `variables` dari data lama
                        // (endpoint /status tidak mengirim variables, jadi kita
                        //  ambil dari state lama supaya preview per-recipient
                        //  tidak rusak setelah refresh).
                        const oldRecipients = blast.recipients || [];

                        blast.recipients = data.recipients.map(r => {
                            const existing = oldRecipients.find(
                                e => parseInt(e.id, 10) === parseInt(r.id, 10)
                            );
                            return {
                                ...r,
                                variables: existing?.variables || r.variables || {},
                                sentAt: r.sent_at ?
                                    new Date(r.sent_at).toLocaleString('id-ID') : null
                            };
                        });

                        if (data.summary) {
                            blast.summary = data.summary;
                            blast.status = data.summary.status;
                            blast.sentCount = data.summary.sent;
                            blast.failedCount = data.summary.failed;
                            blast.totalRecipients = data.summary.total;
                            blast.canResend = data.summary.can_resend;

                            blast.hasPendingOrFailed = blast.recipients.some(
                                r => r.status !== 'sent'
                            );
                        }

                    } catch (error) {
                        console.error('Gagal memperbarui status blast:', error);
                    }
                }

                renderBlastList();

                if (state.selectedId) {
                    renderDetail();
                }
            }

            // Perbarui setiap 10 detik
            setInterval(refreshBlastStatuses, 10000);

            // Jalankan juga saat halaman pertama kali dibuka
            refreshBlastStatuses();

            /* ── EDIT EMAIL PENERIMA + RESEND SINGLE ─── */
            const _CSRF = document.querySelector('meta[name="csrf-token"]')?.content ||
                @json(csrf_token());

            let _editCtx = null; // { blastId, recipientId }
            let _rcCtx = null; // { blastId, recipientId, email }

            function openEditEmailModal(blastId, recipientId, oldEmail, name) {
                _editCtx = {
                    blastId: String(blastId),
                    recipientId: parseInt(recipientId, 10)
                };
                document.getElementById('editEmailOld').textContent = oldEmail;
                document.getElementById('editEmailInput').value = oldEmail;
                document.getElementById('editEmailTarget').textContent = name ? `untuk: ${name}` : '';
                document.getElementById('editEmailModal').hidden = false;
                setTimeout(() => document.getElementById('editEmailInput').select(), 50);
            }

            function closeEditEmailModal() {
                document.getElementById('editEmailModal').hidden = true;
                _editCtx = null;
            }

            async function saveEditEmail() {
                if (!_editCtx) return;

                const newEmail = document.getElementById('editEmailInput').value.trim();
                const input = document.getElementById('editEmailInput');

                if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(newEmail)) {
                    input.classList.add('!border-red-500');
                    input.focus();
                    setTimeout(() => input.classList.remove('!border-red-500'), 1800);
                    return;
                }

                const btn = document.getElementById('btnSaveEditEmail');
                btn.disabled = true;
                btn.textContent = 'Menyimpan…';

                try {
                    const res = await fetch(ROUTE_EDIT_RECIPIENT.replace('__ID__', encodeURIComponent(_editCtx.blastId)), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': _CSRF,
                            },
                            body: JSON.stringify({
                                recipient_id: _editCtx.recipientId,
                                email: newEmail,
                            }),
                        });

                    const data = await res.json();
                    if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal menyimpan.');

                    // Simpan ctx untuk resend lalu tampilkan konfirmasi
                    _rcCtx = {
                        blastId: _editCtx.blastId,
                        recipientId: _editCtx.recipientId,
                        email: data.email,
                    };

                    closeEditEmailModal();
                    document.getElementById('rcEmail').textContent = data.email;
                    document.getElementById('resendConfirmModal').hidden = false;

                } catch (err) {
                    btn.disabled = false;
                    btn.textContent = 'Simpan';
                    alert('Gagal: ' + err.message);
                }
            }

            function closeResendConfirm() {
                document.getElementById('resendConfirmModal').hidden = true;
                _rcCtx = null;
                // Refresh tampilan supaya status terbaru kelihatan
                refreshBlastStatuses();
            }

            async function confirmResendSingle() {
                if (!_rcCtx) return;

                const btn = document.getElementById('btnConfirmResendSingle');
                btn.disabled = true;
                btn.textContent = 'Mengirim…';

                try {
                    const res = await fetch(ROUTE_RESEND_SINGLE.replace('__ID__', encodeURIComponent(_rcCtx.blastId)), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': _CSRF,
                        },
                        body: JSON.stringify({
                            recipient_id: _rcCtx.recipientId
                        }),
                    });

                    const data = await res.json();
                    if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal kirim ulang.');

                    document.getElementById('resendConfirmModal').hidden = true;
                    _rcCtx = null;
                    refreshBlastStatuses();

                } catch (err) {
                    btn.disabled = false;
                    btn.textContent = 'Ya, Kirim Ulang';
                    alert('Gagal kirim ulang: ' + err.message);
                }
            }

            // Event bindings untuk modal baru
            document.getElementById('btnSaveEditEmail').addEventListener('click', saveEditEmail);
            document.getElementById('btnConfirmResendSingle').addEventListener('click', confirmResendSingle);
            document.querySelectorAll('[data-close-edit-email]').forEach(b => b.onclick = closeEditEmailModal);
            document.querySelectorAll('[data-close-rc]').forEach(b => b.onclick = closeResendConfirm);
            document.getElementById('editEmailModal').addEventListener('click', e => {
                if (e.target.id === 'editEmailModal') closeEditEmailModal();
            });
            document.getElementById('resendConfirmModal').addEventListener('click', e => {
                if (e.target.id === 'resendConfirmModal') closeResendConfirm();
            });
            document.getElementById('editEmailInput').addEventListener('keydown', e => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    saveEditEmail();
                }
            });
            document.getElementById('recipientList').addEventListener('click', e => {
                const btn = e.target.closest('[data-edit-email]');
                if (!btn) return;
                openEditEmailModal(
                    btn.dataset.blastId,
                    parseInt(btn.dataset.recipientId, 10),
                    btn.dataset.email,
                    btn.dataset.name
                );
            });
        </script>
    @endsection
