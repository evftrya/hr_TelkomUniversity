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
    Email Blast — Buat Baru
@endsection

@section('content-base')
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>

{{-- ============================================================== --}}
{{--  PLAIN CSS — semua component di sini, tidak bergantung @apply  --}}
{{-- ============================================================== --}}
<style>
  /* ===== FORM COMPONENTS ===== */
  .field-input {
    width: 100%; padding: 8px 12px; font-size: 14px; color: #0f172a;
    background: #fff; border: 1px solid #cbd5e1; border-radius: 8px;
    outline: none; transition: border-color .15s, box-shadow .15s;
  }
  .field-input:hover { border-color: #94a3b8; }
  .field-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }

  .btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 6px;
    padding: 8px 16px; font-size: 13.5px; font-weight: 600; border-radius: 8px;
    border: 1px solid transparent; cursor: pointer; white-space: nowrap;
    text-decoration: none; transition: all .15s;
  }
  .btn:active { transform: translateY(1px); }
  .btn:disabled { opacity: .5; cursor: not-allowed; }
  .btn:disabled:active { transform: none; }
  .btn-primary   { background: #2563eb; color: #fff; border-color: #2563eb; }
  .btn-primary:hover:not(:disabled)   { background: #1d4ed8; border-color: #1d4ed8; }
  .btn-secondary { background: #fff; color: #0f172a; border-color: #cbd5e1; }
  .btn-secondary:hover:not(:disabled) { background: #f1f5f9; }
  .btn-danger    { background: #fff; color: #dc2626; border-color: #fecaca; }
  .btn-danger:hover:not(:disabled)    { background: #fef2f2; border-color: #dc2626; }
  .btn-sm { padding: 6px 12px; font-size: 12px; }

  .chip {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 4px 3px 10px; background: #eff6ff; color: #2563eb;
    border: 1px solid #bfdbfe; border-radius: 6px; font-size: 12px; font-weight: 500;
  }
  .chip-remove-btn {
    width: 18px; height: 18px; border: none; background: transparent;
    color: #2563eb; border-radius: 6px; font-size: 15px; line-height: 1;
    cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0;
  }
  .chip-remove-btn:hover { background: rgba(37,99,235,.15); }

  .var-chip {
    display: inline-block; padding: 3px 10px; background: #f1f5f9;
    color: #475569; border: 1px solid #e2e8f0; border-radius: 6px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 11.5px; font-weight: 500; cursor: pointer; transition: all .12s;
  }
  .var-chip:hover { background: #eff6ff; border-color: #bfdbfe; color: #2563eb; }

  .var-resolved { background: #f0fdf4; color: #15803d; padding: 0 4px; border-radius: 3px; font-weight: 500; }
  .var-missing  { background: #fef2f2; color: #dc2626; padding: 0 4px; border-radius: 3px; font-weight: 500; }

  /* ===== SEGMENTED CONTROL ===== */
  .segmented-group label:has(> input[type="radio"]:checked),
  label:has(> input[type="radio"]:checked):not(.segmented-group label) {
    background: #fff; color: #0f172a; font-weight: 600;
    box-shadow: 0 1px 2px rgba(15,23,42,.04);
  }

  /* ===== USER LIST — state fallback ===== */
  .user-item:hover { background: #f1f5f9; }
  .user-item:has(> input[type="checkbox"]:checked) { background: #eff6ff; }

  /* ===== SELECT ARROW ===== */
  .select-arrow {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8.5L1.5 4h9z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
  }

  /* ===== ERROR LIST (modal) ===== */
  .error-list li {
    display: flex; gap: 10px; padding: 10px 14px; font-size: 13px;
    color: #7f1d1d; line-height: 1.5; border-bottom: 1px solid #fecaca;
  }
  .error-list li:last-child { border-bottom: none; }
  .error-list li::before {
    content: '•'; color: #dc2626; font-weight: 700;
    flex-shrink: 0; font-size: 16px; line-height: 1.3;
  }

  /* ===== RICH TEXT EDITOR ===== */
  #bodyEditor {
    min-height: 260px; max-height: 520px; overflow-y: auto;
    padding: 14px 16px;
    border: 1px solid #cbd5e1; border-top: none;
    border-radius: 0 0 8px 8px;
    background: #fff; font-size: 14.5px; line-height: 1.7; color: #0f172a;
    outline: none; transition: border-color .15s, box-shadow .15s;
  }
  #bodyEditor:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
  #bodyEditor:empty::before {
    content: attr(data-placeholder); color: #94a3b8;
    pointer-events: none; display: block;
  }
  #bodyEditor p { margin: 0 0 10px 0; }
  #bodyEditor p:last-child { margin-bottom: 0; }

  .editor-toolbar {
    display: flex; gap: 2px; padding: 6px 8px;
    background: #f8fafc; border: 1px solid #cbd5e1; border-bottom: 1px solid #e2e8f0;
    border-radius: 8px 8px 0 0;
  }
  .tool-btn {
    width: 32px; height: 32px;
    display: inline-flex; align-items: center; justify-content: center;
    border: none; background: transparent; color: #475569;
    border-radius: 6px; cursor: pointer; font-size: 14px; transition: all .1s;
  }
  .tool-btn:hover { background: #e2e8f0; color: #0f172a; }
  .tool-btn.active { background: #2563eb; color: #fff; }
  .tool-sep { width: 1px; background: #e2e8f0; margin: 4px 4px; }

  /* ===== PREVIEW ===== */
  #pvBody { padding: 0; background: #f4f6f9; overflow: auto; }
  #pvBody .preview-placeholder {
    padding: 40px 20px; text-align: center;
    color: #94a3b8; font-style: italic; font-size: 13px;
  }
  .mail-subject.placeholder { color: #94a3b8; font-weight: 500; }

  /* ===== MISC ===== */
  [hidden] { display: none !important; }
  #panelInternal:not([hidden]) + #panelExternal:not([hidden]) {
    margin-top: 16px; padding-top: 16px; border-top: 1px dashed #e2e8f0;
  }

  /* File input */
  .file-input {
    width: 100%; padding: 7px 10px; font-size: 13px; color: #475569;
    background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; cursor: pointer;
  }
  .file-input::file-selector-button {
    margin-right: 10px; padding: 5px 12px;
    font: inherit; font-size: 12.5px; font-weight: 500;
    color: #0f172a; background: #f1f5f9;
    border: none; border-radius: 6px; cursor: pointer;
  }
</style>

<main class="max-w-[1280px] mx-auto p-7 grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_420px] gap-6 items-start">

  {{-- ================= FORM ================= --}}
  <x-form use_default_save="false" id="blastForm" route="{{ route('blast-email.create') }}" class="bg-white border border-slate-200 rounded-xl shadow-sm">

    {{-- HIDDEN INPUTS — semua pakai old() supaya saat error tidak reset --}}
<input type="hidden" name="action" id="formAction" value="{{ old('action', 'draft') }}">
<input type="hidden" name="body" id="bodyInput" value="{{ old('body') }}">
<input type="hidden" name="from_email" id="fromEmailInput" value="{{ old('from_email', config('mail.from.address')) }}">
<input type="hidden" name="internal_email_type" id="internalEmailTypeInput" value="{{ old('internal_email_type', 'institusi') }}">
<input type="hidden" name="custom_default" id="customDefaultInput" value="{{ old('custom_default', 'institusi') }}">
<input type="hidden" name="user_email_targets" id="userEmailTargetsInput" value="{{ old('user_email_targets', '{}') }}">
<input type="hidden" name="variables" id="variablesInput" value="{{ old('variables', '[]') }}">
<input type="hidden" name="variable_headers" id="variableHeadersInput" value="{{ old('variable_headers', '[]') }}">
<input type="hidden" name="has_excel" id="hasExcelInput" value="{{ old('has_excel', '0') }}">

    {{-- ============ 1. PENGIRIM ============ --}}
    <section class="px-7 py-6 border-b border-slate-200">
      <div class="flex items-start gap-3 mb-[18px]">
        <div class="shrink-0 w-[26px] h-[26px] rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold text-xs">1</div>
        <div>
          <div class="text-[15px] font-bold text-slate-900">Pengirim</div>
          <div class="text-[13px] text-slate-600 mt-0.5">Pilih alamat email yang akan digunakan sebagai pengirim</div>
        </div>
      </div>
      <div>
        <label class="block text-[13.5px] font-semibold text-slate-900 mb-1.5" for="fromKey">Kirim dari</label>
        <select id="fromKey" name="from_key"
                class="field-input cursor-pointer appearance-none pr-[34px] select-arrow">
          <option value="default" data-email="{{ config('mail.from.address') }}"
            {{ old('from_key', 'default') === 'default' ? 'selected' : '' }}>
            Default Aplikasi — {{ config('mail.from.address') }}
          </option>
          <option value="MAIL_DOMAIN_2" data-email="{{ env('MAIL_DOMAIN_FROM_ADDRESS') }}"
            {{ old('from_key') === 'MAIL_DOMAIN_2' ? 'selected' : '' }}>
            Domain — {{ env('MAIL_DOMAIN_FROM_ADDRESS') }}
          </option>
        </select>
      </div>
    </section>

    {{-- ============ 2. PENERIMA ============ --}}
    <section class="px-7 py-6 border-b border-slate-200">
      <div class="flex items-start gap-3 mb-[18px]">
        <div class="shrink-0 w-[26px] h-[26px] rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold text-xs">2</div>
        <div>
          <div class="text-[15px] font-bold text-slate-900">Penerima</div>
          <div class="text-[13px] text-slate-600 mt-0.5">Pilih user internal, masukkan email external, atau keduanya</div>
        </div>
      </div>

      <div class="flex bg-slate-100 border border-slate-200 rounded-lg p-[3px] mb-3.5 gap-0.5">
        <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
          <input type="radio" name="recipient_type" value="internal"
            {{ old('recipient_type', 'internal') === 'internal' ? 'checked' : '' }} class="hidden"><span>Internal</span>
        </label>
        <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
          <input type="radio" name="recipient_type" value="external"
            {{ old('recipient_type') === 'external' ? 'checked' : '' }} class="hidden"><span>External</span>
        </label>
        <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
          <input type="radio" name="recipient_type" value="both"
            {{ old('recipient_type') === 'both' ? 'checked' : '' }} class="hidden"><span>Keduanya</span>
        </label>
      </div>

      <div id="panelInternal">
        <div class="mb-4">
          <label class="block text-[13.5px] font-semibold text-slate-900 mb-1.5">Email tujuan</label>
          <div class="flex bg-slate-100 border border-slate-200 rounded-lg p-[3px] gap-0.5">
            <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
              <input type="radio" name="internal_email_type" value="institusi"
                {{ old('internal_email_type', 'institusi') === 'institusi' ? 'checked' : '' }} class="hidden"><span>Institusi</span>
            </label>
            <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
              <input type="radio" name="internal_email_type" value="pribadi"
                {{ old('internal_email_type') === 'pribadi' ? 'checked' : '' }} class="hidden"><span>Pribadi</span>
            </label>
            <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
              <input type="radio" name="internal_email_type" value="custom"
                {{ old('internal_email_type') === 'custom' ? 'checked' : '' }} class="hidden"><span>Pilih sendiri</span>
            </label>
          </div>

          <div id="customDefaultWrap" hidden class="mt-2 flex items-center gap-2 flex-wrap">
            <span class="text-[12.5px] font-medium text-slate-600">Default untuk semua:</span>
            <div class="flex bg-slate-100 border border-slate-200 rounded-md p-0.5 gap-0.5">
              <label class="px-2.5 py-1 text-[11.5px] font-semibold text-slate-600 rounded cursor-pointer select-none transition-all">
                <input type="radio" name="custom_default" value="institusi"
                  {{ old('custom_default', 'institusi') === 'institusi' ? 'checked' : '' }} class="hidden"><span>Institusi</span>
              </label>
              <label class="px-2.5 py-1 text-[11.5px] font-semibold text-slate-600 rounded cursor-pointer select-none transition-all">
                <input type="radio" name="custom_default" value="pribadi"
                  {{ old('custom_default') === 'pribadi' ? 'checked' : '' }} class="hidden"><span>Pribadi</span>
              </label>
            </div>
          </div>

          <p class="text-[12.5px] text-slate-500 mt-1.5" id="emailTypeHint">
            Semua user terpilih akan dikirimi ke email institusi.
          </p>
        </div>

        <div class="mb-4">
          <input type="text" id="userSearch" placeholder="Cari nama, email, atau unit…" class="field-input">
          <div class="flex items-center justify-between gap-2 mt-2 flex-wrap">
            <div class="flex gap-1.5 flex-wrap">
              <button type="button" id="btnSelectAll" class="btn btn-secondary btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Pilih Semua <span id="selectAllCount" class="opacity-75 font-normal">(0)</span>
              </button>
              <button type="button" id="btnUnselectAll" class="btn btn-danger btn-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Batal Pilih <span id="unselectAllCount" class="opacity-75 font-normal">(0)</span>
              </button>
            </div>
            <span class="text-[11.5px] text-slate-400 italic">hanya berlaku untuk yang tampil</span>
          </div>
        </div>

        <div class="max-h-[320px] overflow-y-auto bg-white border border-slate-300 rounded-lg" id="userList"></div>
        <span class="block text-[12.5px] text-slate-600 mt-1.5">
          Terpilih: <strong id="userCount" class="text-slate-900">0</strong> user ·
          <strong id="emailCount" class="text-slate-900">0</strong> email
        </span>
      </div>

      <div id="panelExternal" hidden>
        <div class="flex flex-wrap gap-1.5 items-center px-2.5 py-2 min-h-[44px] bg-white border border-slate-300 rounded-lg hover:border-slate-400 focus-within:border-blue-600 focus-within:ring-[3px] focus-within:ring-blue-600/10 transition-[border-color,box-shadow]" id="chipsBox">
          <input type="email" id="emailInput" placeholder="Ketik email lalu Enter…" autocomplete="off" class="flex-1 min-w-[160px] px-1 py-0.5 border-0 bg-transparent text-sm outline-none">
        </div>
        <div id="hiddenEmails"></div>
        <span class="block text-[12.5px] text-slate-600 mt-1.5">Pisahkan dengan Enter, koma, atau titik koma.</span>
      </div>
    </section>

    {{-- ============ 3. DATA VARIABEL ============ --}}
    <section class="px-7 py-6 border-b border-slate-200">
      <div class="flex items-start gap-3 mb-[18px]">
        <div class="shrink-0 w-[26px] h-[26px] rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold text-xs">3</div>
        <div>
          <div class="text-[15px] font-bold text-slate-900">
            Data Variabel
            <span class="inline-block text-[11px] font-semibold text-slate-400 bg-slate-100 px-2 py-px rounded-full ml-1.5 align-middle uppercase">Opsional</span>
          </div>
          <div class="text-[13px] text-slate-600 mt-0.5">Download template → isi kolom variabel → upload kembali</div>
        </div>
      </div>

      <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-3">
        <div class="flex items-start gap-2">
          <svg class="w-4 h-4 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          <div class="text-[12.5px] text-blue-900 leading-relaxed">
            <b>Alur penggunaan:</b>
            <ol class="list-decimal ml-4 mt-1 space-y-0.5">
              <li>Isi <b>subjek</b> &amp; <b>body</b> terlebih dahulu (final).</li>
              <li>Klik <b>Download Template</b> — kolom variabel otomatis mengikuti <code class="font-mono bg-white px-1 rounded border border-blue-200">{variabel}</code> yang ada di subjek/body.</li>
              <li>Isi kolom variabel di Excel, lalu <b>upload kembali</b>.</li>
              <li>Submit — data Excel langsung jadi data variabel (tidak disimpan sebagai file).</li>
            </ol>
          </div>
        </div>
      </div>

      <div class="flex gap-2 flex-wrap mb-2">
        <input type="file" id="excelFile" accept=".xlsx,.xls,.csv" hidden>
        <button type="button" class="btn btn-primary btn-sm" id="btnUploadExcel">Upload Excel</button>
        <button type="button" class="btn btn-secondary btn-sm" id="btnTemplate" disabled>
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          Download Template
        </button>
        <button type="button" class="btn btn-danger btn-sm" id="btnClearExcel" hidden>Hapus Data</button>
      </div>
      <p class="text-[12.5px] mt-1.5" id="downloadHint">
        ⚠ Isi <b>subjek</b> &amp; <b>body</b> terlebih dahulu, lalu download template.
      </p>

      <div class="flex items-center gap-3.5 p-[18px] bg-slate-100 border border-dashed border-slate-300 rounded-[10px] mt-3" id="excelEmpty">
        <div class="w-10 h-10 rounded-[10px] bg-white border border-slate-200 flex items-center justify-center text-xl">📊</div>
        <div>
          <strong class="block text-[13.5px] font-semibold text-slate-900">Belum ada data variabel</strong>
          <p class="text-[12.5px] text-slate-600 m-0">Download template, isi, lalu upload kembali di sini.</p>
        </div>
      </div>

      <div class="bg-white border border-slate-200 rounded-[10px] overflow-hidden mt-3" id="excelLoaded" hidden>
        <div class="flex items-center gap-3 px-3.5 py-3 bg-green-50 border-b border-green-200 flex-wrap">
          <div class="w-[30px] h-[30px] rounded-md bg-green-600 text-white flex items-center justify-center text-sm font-bold shrink-0">✓</div>
          <div class="flex-1 min-w-0">
            <div class="text-[13px] font-semibold text-green-900 truncate" id="excelFileName">—</div>
            <div class="text-xs text-green-700 mt-px" id="excelFileSub">—</div>
          </div>
          <span class="text-[11.5px] font-semibold text-green-700 px-2.5 py-0.5 bg-white border border-green-200 rounded-full whitespace-nowrap" id="excelRowBadge">0 baris</span>
        </div>
        <div class="flex items-center gap-3.5 px-3.5 py-2.5 border-b border-slate-200 flex-wrap">
          <label id="sheetSelectorWrap" hidden class="flex items-center gap-1.5 text-[12.5px] font-medium text-slate-600">
            Sheet
            <select id="sheetSelect" class="field-input w-auto px-2 py-1 pr-7 text-[12.5px] min-w-[150px] appearance-none select-arrow"></select>
          </label>
          <label class="flex items-center gap-1.5 text-[12.5px] font-medium text-slate-600">
            Preview baris
            <select id="previewRowSelect" class="field-input w-auto px-2 py-1 pr-7 text-[12.5px] min-w-[150px] appearance-none select-arrow"></select>
          </label>
        </div>
        <div class="max-h-[220px] overflow-auto" id="excelPreviewTable"></div>
      </div>
    </section>

    {{-- ============ 4. KONTEN ============ --}}
    <section class="px-7 py-6 border-b border-slate-200">
      <div class="flex items-start gap-3 mb-[18px]">
        <div class="shrink-0 w-[26px] h-[26px] rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold text-xs">4</div>
        <div>
          <div class="text-[15px] font-bold text-slate-900">Konten Email</div>
          <div class="text-[13px] text-slate-600 mt-0.5">Tulis subjek dan isi pesan. Klik chip variabel untuk menyisipkan.</div>
        </div>
      </div>

      <div class="mb-4">
        <div class="flex justify-between items-center mb-1.5">
          <label class="text-[13.5px] font-semibold text-slate-900" for="subject">Subjek</label>
          <span class="text-xs text-slate-400 font-normal tabular-nums"><span id="subjectCount">0</span>/180</span>
        </div>
        <input type="text" id="subject" name="subject" placeholder="Contoh: Undangan Rapat — {nama}" maxlength="180"
               value="{{ old('subject') }}" class="field-input">
        <div class="flex flex-wrap gap-[5px] mt-2 empty:hidden" id="subjectVars"></div>
      </div>

      <div>
        <div class="flex justify-between items-center mb-1.5">
          <label class="text-[13.5px] font-semibold text-slate-900">Isi Pesan</label>
          <span class="text-xs text-slate-400 font-normal">gunakan toolbar untuk <b>B</b> / <i>I</i> / <u>U</u></span>
        </div>
        <div class="editor-toolbar">
          <button type="button" class="tool-btn" data-cmd="bold" title="Bold (Ctrl+B)"><b>B</b></button>
          <button type="button" class="tool-btn" data-cmd="italic" title="Italic (Ctrl+I)"><i>I</i></button>
          <button type="button" class="tool-btn" data-cmd="underline" title="Underline (Ctrl+U)"><u>U</u></button>
          <div class="tool-sep"></div>
          <button type="button" class="tool-btn" data-cmd="removeFormat" title="Hapus format" style="font-size:12px;">⌫</button>
        </div>
        <div id="bodyEditor"
             contenteditable="true"
             role="textbox"
             aria-multiline="true"
             data-placeholder="Tulis isi pesan di sini…"></div>
        <div class="flex flex-wrap gap-[5px] mt-2 empty:hidden" id="bodyVars"></div>
        <p class="text-[12.5px] text-slate-500 mt-2 leading-normal">
          Gunakan placeholder <code class="font-mono bg-slate-100 px-1 rounded text-[11.5px] border border-slate-200">{nama}</code> untuk variabel dari Excel.
        </p>
      </div>
    </section>

    {{-- ============ 5. LAMPIRAN ============ --}}
    <section class="px-7 py-6 border-b border-slate-200">
      <div class="flex items-start gap-3 mb-[18px]">
        <div class="shrink-0 w-[26px] h-[26px] rounded-full bg-blue-50 text-blue-600 border border-blue-200 flex items-center justify-center font-bold text-xs">5</div>
        <div>
          <div class="text-[15px] font-bold text-slate-900">Lampiran</div>
          <div class="text-[13px] text-slate-600 mt-0.5">Rekomendasi: gunakan link agar email lebih ringan</div>
        </div>
      </div>
      <div class="flex bg-slate-100 border border-slate-200 rounded-lg p-[3px] mb-3.5 gap-0.5">
        <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
          <input type="radio" name="attachment_type" value="none"
            {{ old('attachment_type', 'none') === 'none' ? 'checked' : '' }} class="hidden"><span>Tanpa</span>
        </label>
        <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
          <input type="radio" name="attachment_type" value="url"
            {{ old('attachment_type') === 'url' ? 'checked' : '' }} class="hidden"><span>Link</span>
        </label>
        <label class="flex-1 text-center px-2 py-[7px] text-[12.5px] font-medium text-slate-600 rounded-md cursor-pointer select-none transition-all">
          <input type="radio" name="attachment_type" value="file"
            {{ old('attachment_type') === 'file' ? 'checked' : '' }} class="hidden"><span>File</span>
        </label>
      </div>
      <div id="panelAttachUrl" hidden>
        <input type="text" id="attachmentUrl" name="attachment_url"
               value="{{ old('attachment_url') }}" placeholder="https://drive.google.com/…" class="field-input">
      </div>
      <div id="panelAttachFile" hidden>
        <input type="file" id="attachmentFile" name="attachment_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="file-input">
        <span class="block text-[12.5px] text-slate-600 mt-1.5">Maks. 5 MB. Format: PDF, DOC/DOCX, JPG, PNG.</span>
      </div>
    </section>

    <div class="flex justify-end gap-2.5 px-7 py-[18px] bg-slate-100 border-t border-slate-200 flex-wrap">
      <button type="button" class="btn btn-secondary px-5 py-2.5 text-sm" id="btnReset">Reset Form</button>
      <button type="button" class="btn btn-secondary px-5 py-2.5 text-sm" data-submit-action="draft">Simpan sebagai Draft</button>
      <button type="button" class="btn btn-primary px-5 py-2.5 text-sm" data-submit-action="send">Simpan & Kirim</button>
    </div>
  </x-form>

  {{-- ================= PREVIEW ================= --}}
  <aside class="sticky top-5 lg:static">
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
      <div class="px-[18px] py-3.5 flex justify-between items-center border-b border-slate-200 bg-slate-100">
        <h2 class="text-sm font-bold text-slate-900">Preview Email</h2>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-green-600 px-2 py-0.5 rounded-full bg-green-50 border border-green-200">
          <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span>Live
        </span>
      </div>
      <div class="px-[18px] py-4 border-b border-slate-200">
        <div class="mail-subject text-[15px] font-bold text-slate-900 mb-2.5 leading-snug break-words placeholder" id="pvSubject">(Belum ada subjek)</div>
        <div class="grid grid-cols-[68px_1fr] gap-2 text-[12.5px] py-[3px]">
          <span class="text-slate-400 font-medium">Dari</span>
          <div class="text-slate-900 break-words" id="pvFrom">—</div>
        </div>
        <div class="grid grid-cols-[68px_1fr] gap-2 text-[12.5px] py-[3px]">
          <span class="text-slate-400 font-medium">Kepada</span>
          <div class="text-slate-900 break-words" id="pvTo">—</div>
        </div>
        <div class="grid grid-cols-[68px_1fr] gap-2 text-[12.5px] py-[3px]">
          <span class="text-slate-400 font-medium">Lampiran</span>
          <div class="text-slate-900 break-words" id="pvAttach">—</div>
        </div>
      </div>
      <div class="mail-body max-h-[560px] overflow-auto" id="pvBody"></div>
      <div class="px-[18px] py-2.5 border-t border-slate-200 flex flex-wrap gap-3 text-[11.5px] text-slate-600 bg-slate-100">
        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full shrink-0 bg-green-200 border border-green-600"></span> Variabel terisi</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full shrink-0 bg-red-200 border border-red-600"></span> Variabel tidak ditemukan</span>
      </div>
    </div>
  </aside>
</main>

{{-- ================= MODALS ================= --}}
<div class="fixed inset-0 z-[100] flex items-center justify-center p-5 bg-slate-900/50" id="errorModal" hidden>
  <div class="w-[min(440px,100%)] bg-white rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 pt-6 pb-5">
      <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center text-2xl font-bold mx-auto mb-3.5 border-2 border-red-200">!</div>
      <h3 class="text-base font-bold text-center mb-1.5">Periksa Formulir</h3>
      <p class="text-[13.5px] text-slate-600 text-center mb-4">Ada beberapa hal yang perlu diperbaiki:</p>
      <ul class="error-list list-none p-0 m-0 mb-5 bg-red-50 border border-red-200 rounded-[10px] max-h-[200px] overflow-y-auto" id="errorList"></ul>
      <div class="flex justify-end"><button type="button" class="btn btn-primary" data-close-error>Mengerti</button></div>
    </div>
  </div>
</div>

<div class="fixed inset-0 z-[100] flex items-center justify-center p-5 bg-slate-900/50" id="confirmModal" hidden>
  <div class="w-[min(440px,100%)] bg-white rounded-xl shadow-2xl overflow-hidden">
    <div class="px-6 pt-6 pb-5">
      <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mx-auto mb-3.5 border-2 border-blue-200">✉</div>
      <h3 class="text-base font-bold text-center mb-1.5">Simpan & Kirim?</h3>
      <p class="text-[13.5px] text-slate-600 text-center mb-5">Email akan langsung dikirim ke seluruh penerima. Pastikan semua sudah benar.</p>
      <div class="flex justify-end gap-2">
        <button type="button" class="btn btn-secondary" data-close-confirm>Batal</button>
        <button type="button" class="btn btn-primary" id="btnConfirmSend">Ya, Simpan & Kirim</button>
      </div>
    </div>
  </div>
</div>

<script>
const EMAIL_WRAPPER = `<table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout:fixed;background-color:#f4f6f9;padding:40px 0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;color:#2d3748;line-height:1.6;">
    <tr>
        <td align="center">
            <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color:#ffffff;border-radius:8px;border-collapse:separate;">
                <tr>
                    <td align="center" bgcolor="#1e3a8a" style="background-color:#1e3a8a;background-image:linear-gradient(135deg,#0f172a 0%,#1e40af 100%);padding:35px 20px;border-radius:8px 8px 0 0;">
                        <h1 style="color:#ffffff;font-size:20px;font-weight:600;margin:0;letter-spacing:0.5px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">TELKOM UNIVERSITY SURABAYA</h1>
                        <p style="color:#93c5fd;font-size:14px;margin:8px 0 0 0;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">Tim Pengembangan Sumber Daya Manusia (SDM)</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:40px 35px;color:#2d3748;line-height:1.7;font-size:15px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
                        __BODY__
                    </td>
                </tr>
                <tr>
                    <td align="center" bgcolor="#f1f5f9" style="background-color:#f1f5f9;padding:20px;font-size:12px;color:#64748b;border-radius:0 0 8px 8px;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
                        <p style="margin:0;">Pesan ini dikirimkan secara otomatis oleh sistem Telkom University Surabaya. Mohon untuk tidak membalas langsung ke alamat email ini.</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>`;

const USERS = @json($people);

/* ============ RESTORE OLD STATE (data) ============ */
const OLD_STATE = {
    body:               @json(old('body', '')),
    user_ids:           @json(old('user_ids', [])),
    external_emails:    @json(old('external_emails', [])),
    variables:          @json(old('variables', '[]')),
    variable_headers:   @json(old('variable_headers', '[]')),
    user_email_targets: @json(old('user_email_targets', '{}')),
};

const state = {
  selectedUserIds: new Set(),
  externalEmails: [],
  internalEmailType: 'institusi',
  customDefault: 'institusi',
  userEmailTarget: {},
  fileName: '',
  excelSheets: [],
  activeSheetIndex: 0,
  previewRowIndex: 0,
  excelFileName: '',
  attachmentMode: 'none'
};

/* ============ APPLY OLD_STATE → state ============ */

// 1. Restore checkbox user
(OLD_STATE.user_ids || []).forEach(id => state.selectedUserIds.add(String(id)));

// 2. Restore external emails
state.externalEmails = OLD_STATE.external_emails || [];

// 3. Restore per-user email target
try {
    state.userEmailTarget = JSON.parse(OLD_STATE.user_email_targets || '{}');
} catch (e) {
    state.userEmailTarget = {};
}

// 4. Restore Excel (kalau sebelumnya upload & gagal validasi)
try {
    const vars    = JSON.parse(OLD_STATE.variables || '[]');
    const headers = JSON.parse(OLD_STATE.variable_headers || '[]');
    if (Array.isArray(vars) && vars.length > 0) {
        state.excelSheets = [{
            name: 'Data',
            rows: vars,
            headers: Array.isArray(headers) && headers.length > 0
                ? headers
                : Object.keys(vars[0] || {}),
        }];
        state.excelFileName = 'restored-from-previous-submit.xlsx';
    }
} catch (e) {
    console.warn('Failed to restore Excel state:', e);
}

const $  = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const isEmail = v => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);

const activeSheet   = () => state.excelSheets[state.activeSheetIndex] || null;
const activeRows    = () => activeSheet()?.rows || [];
const activeHeaders = () => activeSheet()?.headers || [];
const emailColName  = () => activeHeaders().find(h => h.toLowerCase() === 'email');
const idColName     = () => activeHeaders().find(h => ['user_id','userid','id'].includes(h.toLowerCase()));
const hasExcel      = () => activeRows().length > 0;
const modeIsInternal = () => ['internal','both'].includes($('input[name="recipient_type"]:checked').value);
const modeIsExternal = () => ['external','both'].includes($('input[name="recipient_type"]:checked').value);

function getFilteredUsers(filter = '') {
  const q = filter.toLowerCase().trim();
  return USERS.filter(u => {
    if (!q) return true;
    const hay = [u.name, u.email_institusi, u.email_pribadi, ...(u.units || [])].join(' ').toLowerCase();
    return hay.includes(q);
  });
}

function getUserTarget(u) {
  if (state.internalEmailType === 'institusi') return 'institusi';
  if (state.internalEmailType === 'pribadi')   return 'pribadi';
  return state.userEmailTarget[String(u.id)] || state.customDefault;
}

function getInternalRecipients() {
  const picked = USERS.filter(u => state.selectedUserIds.has(String(u.id)));
  const out = [];
  picked.forEach(u => {
    const t = getUserTarget(u);
    if (t === 'institusi' && u.email_institusi) {
      out.push({ id: u.id, name: u.name, email: u.email_institusi, target: 'institusi', raw: u });
    } else if (t === 'pribadi' && u.email_pribadi) {
      out.push({ id: u.id, name: u.name, email: u.email_pribadi, target: 'pribadi', raw: u });
    }
  });
  return out;
}
function countInternalEmails() { return getInternalRecipients().length; }

function insertTextAtCursor(editor, text) {
  editor.focus();
  const sel = window.getSelection();
  if (sel.rangeCount && editor.contains(sel.anchorNode)) {
    const range = sel.getRangeAt(0);
    range.deleteContents();
    const node = document.createTextNode(text);
    range.insertNode(node);
    range.setStartAfter(node);
    range.collapse(true);
    sel.removeAllRanges();
    sel.addRange(range);
  } else {
    editor.appendChild(document.createTextNode(text));
  }
  editor.dispatchEvent(new Event('input'));
}

function renderWithVars(html, row) {
  return String(html).replace(/\{(\w+)\}/g, (match, name) => {
    if (row && row[name] !== undefined && String(row[name]).trim() !== '') {
      return `<span class="var-resolved">${esc(String(row[name]))}</span>`;
    }
    return `<span class="var-missing" title="Variabel tidak ditemukan di Excel">${match}</span>`;
  });
}

/* ============ USER LIST ============ */
function renderUserList(filter = '') {
  const list = getFilteredUsers(filter);
  const el = $('#userList');
  if (!list.length) {
    el.innerHTML = '<div class="px-4 py-6 text-center text-[13px] text-slate-400">Tidak ada user yang cocok.</div>';
    updateSelectAllLabels();
    return;
  }
  const isCustom = state.internalEmailType === 'custom';
  el.innerHTML = list.map(u => {
    const units = (u.units || []).map(x =>
      `<span class="inline-block text-[10.5px] font-medium px-1.5 py-px rounded bg-slate-100 border border-slate-200 text-slate-600">${esc(x)}</span>`
    ).join(' ');
    const t = getUserTarget(u);
    const instActive = t === 'institusi';
    const pribActive = t === 'pribadi';
    const toggle = isCustom ? renderUserToggle(u) : '';
    return `
      <label class="user-item flex items-start gap-2.5 px-3.5 py-2.5 border-b border-slate-200 cursor-pointer last:border-b-0">
        <input type="checkbox" name="user_ids[]" value="${esc(u.id)}" class="mt-0.5 w-4 h-4 accent-blue-600 cursor-pointer shrink-0" ${state.selectedUserIds.has(String(u.id)) ? 'checked' : ''}>
        <div class="min-w-0 flex-1">
          <div class="flex items-start gap-2">
            <div class="flex-1 min-w-0">
              <div class="text-[13.5px] font-semibold text-slate-900 leading-tight">${esc(u.name)}</div>
              <div class="mt-1 space-y-0.5 text-[12px] leading-tight">
                <div class="flex items-center gap-1 ${instActive ? 'text-slate-700' : 'text-slate-400'}">
                  <span class="text-[10px] font-semibold uppercase px-1 rounded ${instActive ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500'} shrink-0">Inst</span>
                  <span class="truncate ${u.email_institusi ? '' : 'italic'}">${esc(u.email_institusi || 'tidak tersedia')}</span>
                  ${isCustom && instActive ? '<span class="text-[10px] font-bold text-blue-600 ml-auto shrink-0">←dipakai</span>' : ''}
                </div>
                <div class="flex items-center gap-1 ${pribActive ? 'text-slate-700' : 'text-slate-400'}">
                  <span class="text-[10px] font-semibold uppercase px-1 rounded ${pribActive ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-500'} shrink-0">Prib</span>
                  <span class="truncate ${u.email_pribadi ? '' : 'italic'}">${esc(u.email_pribadi || 'tidak tersedia')}</span>
                  ${isCustom && pribActive ? '<span class="text-[10px] font-bold text-blue-600 ml-auto shrink-0">←dipakai</span>' : ''}
                </div>
              </div>
              <div class="mt-1 flex flex-wrap gap-1">${units}</div>
            </div>
            ${toggle}
          </div>
        </div>
      </label>`;
  }).join('');
  updateSelectAllLabels();
}

function renderUserToggle(u) {
  const t = getUserTarget(u);
  const hasInst = !!u.email_institusi;
  const hasPrib = !!u.email_pribadi;
  const btnCls = (active, disabled) =>
    `px-2 py-0.5 text-[10.5px] font-semibold rounded transition-colors ${
      disabled ? 'text-slate-300 cursor-not-allowed'
      : active ? 'bg-blue-600 text-white'
      : 'text-slate-500 hover:bg-white'
    }`;
  return `
    <div class="shrink-0 flex gap-0.5 bg-slate-100 border border-slate-200 rounded p-0.5 mt-0.5" data-toggle-wrap>
      <button type="button" data-user-target="${esc(u.id)}" data-target="institusi"
              class="${btnCls(t==='institusi', !hasInst)}" ${!hasInst ? 'disabled' : ''}
              title="${hasInst ? 'Kirim ke email institusi' : 'Email institusi tidak tersedia'}">Inst</button>
      <button type="button" data-user-target="${esc(u.id)}" data-target="pribadi"
              class="${btnCls(t==='pribadi', !hasPrib)}" ${!hasPrib ? 'disabled' : ''}
              title="${hasPrib ? 'Kirim ke email pribadi' : 'Email pribadi tidak tersedia'}">Prib</button>
    </div>`;
}

function updateSelectAllLabels() {
  const filtered = getFilteredUsers($('#userSearch').value);
  const total = filtered.length;
  const selected = filtered.filter(u => state.selectedUserIds.has(String(u.id))).length;
  $('#selectAllCount').textContent = `(${total - selected})`;
  $('#unselectAllCount').textContent = `(${selected})`;
  $('#btnSelectAll').disabled = (total === selected) || total === 0;
  $('#btnUnselectAll').disabled = selected === 0;
}

/* ============ EXTERNAL EMAIL CHIPS ============ */
function renderChips() {
  const box = $('#chipsBox'), input = $('#emailInput');
  $$('.chip', box).forEach(c => c.remove());
  state.externalEmails.forEach(email => {
    const chip = document.createElement('span');
    chip.className = 'chip';
    chip.innerHTML = `${esc(email)}<button type="button" data-remove="${esc(email)}" class="chip-remove-btn">×</button>`;
    box.insertBefore(chip, input);
  });
  $('#hiddenEmails').innerHTML = state.externalEmails.map(e => `<input type="hidden" name="external_emails[]" value="${esc(e)}">`).join('');
  renderPreview();
}
function addEmail(raw) {
  const v = String(raw).trim().replace(/[,;]+$/, '');
  if (!v) return;
  if (!isEmail(v)) { showErrorPopup([`Format email tidak valid: "${v}"`]); return; }
  if (state.externalEmails.some(e => e.toLowerCase() === v.toLowerCase())) return;
  state.externalEmails.push(v);
  renderChips();
}

/* ============ EXCEL ============ */
async function parseExcelFile(file) {
  try {
    const buf = await file.arrayBuffer();
    const wb = XLSX.read(buf);
    state.excelSheets = wb.SheetNames.map(name => {
      const ws = wb.Sheets[name];
      const rows = XLSX.utils.sheet_to_json(ws, { defval: '', raw: false });
      const headers = rows.length ? Object.keys(rows[0]).filter(k => k && String(k).trim() !== '') : [];
      return { name, rows, headers };
    }).filter(s => s.rows.length > 0);
    if (!state.excelSheets.length) { showErrorPopup(['File Excel tidak memiliki baris data.']); return; }
    state.excelFileName = file.name;
    const needEmail = modeIsExternal();
    let idx = -1;
    if (needEmail) idx = state.excelSheets.findIndex(s => s.headers.some(h => h.toLowerCase() === 'email'));
    if (idx < 0) idx = 0;
    applySheet(idx);
  } catch (err) {
    console.error(err);
    showErrorPopup(['Gagal membaca file Excel: ' + err.message]);
  }
}
function applySheet(idx) {
  state.activeSheetIndex = idx;
  state.previewRowIndex = 0;
  if (modeIsExternal()) {
    const col = emailColName();
    if (col) {
      const emails = activeRows().map(r => String(r[col] || '').trim()).filter(isEmail);
      state.externalEmails = emails.filter((e, i, arr) => arr.findIndex(x => x.toLowerCase() === e.toLowerCase()) === i);
      renderChips();
    }
  }
  renderExcelInfo();
  renderVarInsertRows();
  renderPreview();
}
function renderExcelInfo() {
  const empty = $('#excelEmpty'), loaded = $('#excelLoaded'), clearBtn = $('#btnClearExcel');
  if (!hasExcel()) { empty.hidden = false; loaded.hidden = true; clearBtn.hidden = true; return; }
  empty.hidden = true; loaded.hidden = false; clearBtn.hidden = false;
  const sheet = activeSheet();
  $('#excelFileName').textContent = state.excelFileName || '—';
  $('#excelFileSub').textContent = `Sheet "${sheet.name}" · ${sheet.rows.length} baris`;
  $('#excelRowBadge').textContent = `${sheet.rows.length} baris`;
  if (state.excelSheets.length > 1) {
    $('#sheetSelectorWrap').hidden = false;
    $('#sheetSelect').innerHTML = state.excelSheets.map((s, i) => `<option value="${i}" ${i === state.activeSheetIndex ? 'selected' : ''}>${esc(s.name)} (${s.rows.length})</option>`).join('');
  } else { $('#sheetSelectorWrap').hidden = true; }
  $('#previewRowSelect').innerHTML = activeRows().map((r, i) => {
    const label = r.nama || r.name || r.email || `Baris ${i + 1}`;
    return `<option value="${i}" ${i === state.previewRowIndex ? 'selected' : ''}>${esc(String(label))}</option>`;
  }).join('');
  const headers = activeHeaders();
  $('#excelPreviewTable').innerHTML = `
    <table class="w-full border-collapse text-[12.5px]">
      <thead><tr>${headers.map(h => `<th class="px-3 py-2 text-left border-b border-slate-200 font-semibold text-[11.5px] text-slate-600 bg-slate-100 uppercase sticky top-0 z-[1]">${esc(h)}</th>`).join('')}</tr></thead>
      <tbody>${activeRows().slice(0, 5).map(r => `<tr>${headers.map(h => `<td class="px-3 py-2 border-b border-slate-200 font-mono text-xs text-slate-900 align-top">${esc(String(r[h] ?? ''))}</td>`).join('')}</tr>`).join('')}</tbody>
    </table>`;
}
function renderVarInsertRows() {
  const html = activeHeaders().map(h => `<button type="button" class="var-chip" data-var="${esc(h)}">{${esc(h)}}</button>`).join('');
  $('#subjectVars').innerHTML = html;
  $('#bodyVars').innerHTML = html;
}

/* ============ DETEKSI VARIABEL ============ */
function detectVariables() {
  const sources = [($('#subject')?.value || ''), (getBodyHtml() || '')];
  const vars = new Set();
  sources.forEach(src => {
    const matches = src.match(/\{(\w+)\}/g) || [];
    matches.forEach(m => {
      const name = m.slice(1, -1);
      if (name !== 'BODY') vars.add(name);
    });
  });
  return Array.from(vars);
}

/* ============ DOWNLOAD TEMPLATE ============ */
function downloadTemplate() {
  const detected = detectVariables();
  const identityCols = ['email', 'nama'];
  const variableCols = detected.filter(v => !identityCols.includes(v));
  const headers = [...identityCols, ...variableCols];

  const colIdx = {};
  headers.forEach((h, i) => colIdx[h] = i);

  const rows = [headers];

  if (modeIsInternal()) {
    getInternalRecipients().forEach(r => {
      const row = new Array(headers.length).fill('');
      row[colIdx.email] = r.email;
      row[colIdx.nama]  = r.name;
      rows.push(row);
    });
  }

  if (modeIsExternal()) {
    state.externalEmails.forEach(email => {
      const row = new Array(headers.length).fill('');
      row[colIdx.email] = email;
      rows.push(row);
    });
  }

  if (rows.length === 1) {
    rows.push(new Array(headers.length).fill(''));
  }

  const ws = XLSX.utils.aoa_to_sheet(rows);
  ws['!cols'] = headers.map(h => {
    if (h === 'email') return { wch: 36 };
    if (h === 'nama')  return { wch: 24 };
    if (h === 'link')  return { wch: 46 };
    if (h === 'password') return { wch: 18 };
    if (h === 'jenis_kelamin') return { wch: 14 };
    return { wch: 20 };
  });

  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'Data');

  const fname = `template-blast-${new Date().toISOString().slice(0,10)}.xlsx`;
  XLSX.writeFile(wb, fname);
}

/* ============ UPDATE DOWNLOAD BUTTON ============ */
function updateDownloadButton() {
  const subjectFilled = $('#subject').value.trim().length > 0;
  const bodyFilled = getBodyHtml().length > 0;
  const enabled = subjectFilled && bodyFilled;
  const btn = $('#btnTemplate');
  const hint = $('#downloadHint');

  btn.disabled = !enabled;

  if (enabled) {
    const vars = detectVariables();
    const hasVar = vars.length > 0;
    hint.className = 'text-[12.5px] mt-1.5 text-green-600 font-medium';
    hint.innerHTML = hasVar
      ? `✓ Siap download. Kolom: <b>email</b>, <b>nama</b> + ${vars.length} variabel (<code class="font-mono bg-green-50 px-1 rounded border border-green-200">${vars.map(v => '{' + v + '}').join('</code> <code class="font-mono bg-green-50 px-1 rounded border border-green-200">')}</code>).`
      : `✓ Siap download. Kolom: <b>email</b>, <b>nama</b> (tidak ada variabel di body — data variabel kosong, hanya penerima).`;
  } else {
    hint.className = 'text-[12.5px] mt-1.5 text-amber-600';
    hint.innerHTML = '⚠ Isi <b>subjek</b> &amp; <b>body</b> terlebih dahulu, lalu download template.';
  }
}

/* ============ PREVIEW ============ */
function getSenderLabel() {
  const sel = $('#fromKey');
  return sel.options[sel.selectedIndex].dataset.email;
}
function getRecipientPreview() {
  if (hasExcel()) {
    const row = activeRows()[state.previewRowIndex] || {};
    const parts = [];
    if (modeIsInternal()) {
      const idCol = idColName(), nameCol = activeHeaders().find(h => ['nama','name'].includes(h.toLowerCase()));
      if (idCol && row[idCol]) {
        const name = nameCol ? row[nameCol] : row[idCol];
        parts.push(`${esc(String(name))} <span class="text-slate-400">(ID ${esc(String(row[idCol]))})</span>`);
      }
    }
    if (modeIsExternal()) {
      const col = emailColName();
      if (col && row[col]) parts.push(`<strong>${esc(String(row[col]))}</strong>`);
    }
    if (parts.length) return parts.join(' · ') + ` <span class="text-slate-400">· ${activeRows().length} baris</span>`;
  }
  const parts = [];
  if (modeIsInternal()) {
    const recips = getInternalRecipients();
    if (recips.length) {
      const shown = recips.slice(0, 2).map(r => esc(r.email)).join(', ');
      const rest = recips.length > 2 ? ` +${recips.length - 2}` : '';
      parts.push(`${shown}${rest} <span class="text-slate-400">(${recips.length} email)</span>`);
    } else if (state.selectedUserIds.size) {
      parts.push(`<span class="text-red-600">Tidak ada email target untuk user terpilih</span>`);
    }
  }
  if (modeIsExternal() && state.externalEmails.length) {
    const list = state.externalEmails.slice(0, 2).map(esc).join(', ');
    const rest = state.externalEmails.length > 2 ? ` +${state.externalEmails.length - 2}` : '';
    parts.push(`${list}${rest} <span class="text-slate-400">(${state.externalEmails.length} email)</span>`);
  }
  return parts.length ? parts.join(' · ') : '—';
}
function getAttachmentPreview() {
  if (state.attachmentMode === 'url') {
    const url = $('#attachmentUrl').value.trim();
    return url ? `<a href="${esc(url)}" target="_blank" class="text-blue-600 no-underline break-all hover:underline">${esc(url)}</a>` : '—';
  }
  if (state.attachmentMode === 'file') return state.fileName ? `📎 ${esc(state.fileName)}` : '—';
  return '—';
}
function getBodyHtml() {
  const editor = $('#bodyEditor');
  if (!editor) return '';
  const text = (editor.innerText || '').trim();
  return text ? editor.innerHTML : '';
}
function renderPreview() {
  const row = activeRows()[state.previewRowIndex] || null;
  const subject = $('#subject').value.trim();
  const pvSubject = $('#pvSubject');
  if (subject) {
    pvSubject.innerHTML = renderWithVars(esc(subject), row);
    pvSubject.classList.remove('placeholder');
  } else {
    pvSubject.textContent = '(Belum ada subjek)';
    pvSubject.classList.add('placeholder');
  }
  $('#pvFrom').innerHTML = esc(getSenderLabel());
  $('#pvTo').innerHTML = getRecipientPreview();
  $('#pvAttach').innerHTML = getAttachmentPreview();
  const pvBody = $('#pvBody');
  const bodyHtml = getBodyHtml();
  if (!bodyHtml) {
    pvBody.innerHTML = '<div class="preview-placeholder">Isi pesan akan tampil di sini setelah Anda mengetik…</div>';
  } else {
    const renderedBody = renderWithVars(bodyHtml, row);
    const wrapped = EMAIL_WRAPPER ? EMAIL_WRAPPER.replace('__BODY__', renderedBody) : `<div style="padding:20px">${renderedBody}</div>`;
    pvBody.innerHTML = wrapped;
  }
  updateDownloadButton();
}

/* ============ ERROR POPUP ============ */
function showErrorPopup(errors) {
  $('#errorList').innerHTML = errors.map(e => `<li>${esc(e)}</li>`).join('');
  const modal = $('#errorModal');
  modal.hidden = false;
  const close = () => { modal.hidden = true; };
  $$('[data-close-error]').forEach(b => b.onclick = close);
  modal.onclick = e => { if (e.target === modal) close(); };
}

/* ============ VALIDATE ============ */
function validate() {
  const errs = [];
  const attachMode = $('input[name="attachment_type"]:checked').value;

  // 1. Penerima
  if (hasExcel()) {
    // Excel: cek kolom email
    if (!emailColName()) {
      errs.push('Excel wajib punya kolom "email".');
    }
  } else {
    // Manual: minimal 1 penerima valid
    const hasExternal = state.externalEmails.length > 0;
    const hasInternal = countInternalEmails() > 0;

    if (modeIsInternal() && state.selectedUserIds.size > 0 && !hasInternal) {
      const label = state.internalEmailType === 'pribadi' ? 'pribadi'
                  : state.internalEmailType === 'custom'  ? 'institusi/pribadi'
                  : 'institusi';
      errs.push(`Tidak ada user terpilih yang punya email ${label}.`);
    }

    // Matrix: minimal 1 (external atau internal)
    if (!hasExternal && !hasInternal) {
      errs.push('Minimal pilih satu penerima (external atau internal).');
    }
  }

  // 2. Konten wajib
  if (!$('#subject').value.trim()) errs.push('Subjek wajib diisi.');
  if (!getBodyHtml())               errs.push('Isi pesan wajib diisi.');

  // 3. Lampiran (opsional, tapi kalau dipilih harus diisi)
  if (attachMode === 'url'  && !$('#attachmentUrl').value.trim()) errs.push('Link lampiran masih kosong.');
  if (attachMode === 'file' && !$('#attachmentFile').files[0])    errs.push('File lampiran belum dipilih.');

  return errs;
}

/* ============ SUBMIT ============ */
function syncBodyInput() {
  $('#bodyInput').value = getBodyHtml();
  $('#customDefaultInput').value = state.customDefault;
  $('#userEmailTargetsInput').value = JSON.stringify(state.userEmailTarget);
  $('#internalEmailTypeInput').value = state.internalEmailType;
  $('#variablesInput').value = JSON.stringify(activeRows());
  $('#variableHeadersInput').value = JSON.stringify(activeHeaders());
  $('#hasExcelInput').value = hasExcel() ? '1' : '0';
}
function submitForm(action) {
  syncBodyInput();
  $('#formAction').value = action;
  $('#blastForm').submit();
}

/* ============ EVENTS ============ */
$('#userSearch').addEventListener('input', e => renderUserList(e.target.value));

$('#btnSelectAll').addEventListener('click', () => {
  const filtered = getFilteredUsers($('#userSearch').value);
  filtered.forEach(u => state.selectedUserIds.add(String(u.id)));
  $('#userCount').textContent = state.selectedUserIds.size;
  $('#emailCount').textContent = countInternalEmails();
  renderUserList($('#userSearch').value);
  renderPreview();
});
$('#btnUnselectAll').addEventListener('click', () => {
  const filtered = getFilteredUsers($('#userSearch').value);
  filtered.forEach(u => state.selectedUserIds.delete(String(u.id)));
  $('#userCount').textContent = state.selectedUserIds.size;
  $('#emailCount').textContent = countInternalEmails();
  renderUserList($('#userSearch').value);
  renderPreview();
});

$('#userList').addEventListener('mousedown', e => {
  if (e.target.closest('[data-user-target]')) e.preventDefault();
});
$('#userList').addEventListener('change', e => {
  if (!e.target.matches('input[type=checkbox]')) return;
  const id = String(e.target.value);
  e.target.checked ? state.selectedUserIds.add(id) : state.selectedUserIds.delete(id);
  $('#userCount').textContent = state.selectedUserIds.size;
  $('#emailCount').textContent = countInternalEmails();
  updateSelectAllLabels();
  renderPreview();
});
$('#userList').addEventListener('click', e => {
  const btn = e.target.closest('[data-user-target]');
  if (!btn || btn.disabled) return;
  e.preventDefault();
  e.stopPropagation();
  state.userEmailTarget[String(btn.dataset.userTarget)] = btn.dataset.target;
  renderUserList($('#userSearch').value);
  $('#emailCount').textContent = countInternalEmails();
  renderPreview();
});

$$('input[name="internal_email_type"]').forEach(r => {
  r.addEventListener('change', () => {
    state.internalEmailType = r.value;
    $('#internalEmailTypeInput').value = r.value;
    $('#customDefaultWrap').hidden = r.value !== 'custom';
    state.userEmailTarget = {};
    const hint = $('#emailTypeHint');
    if (r.value === 'institusi') hint.textContent = 'Semua user terpilih akan dikirimi ke email institusi.';
    else if (r.value === 'pribadi') hint.textContent = 'Semua user terpilih akan dikirimi ke email pribadi. User tanpa email pribadi otomatis dilewati.';
    else hint.textContent = 'Default mengikuti pilihan di atas. Anda bisa ubah per user dengan tombol Inst/Prib di kanan.';
    renderUserList($('#userSearch').value);
    $('#emailCount').textContent = countInternalEmails();
    renderPreview();
  });
});
$$('input[name="custom_default"]').forEach(r => {
  r.addEventListener('change', () => {
    state.customDefault = r.value;
    state.userEmailTarget = {};
    renderUserList($('#userSearch').value);
    $('#emailCount').textContent = countInternalEmails();
    renderPreview();
  });
});

$$('input[name="recipient_type"]').forEach(r => {
  r.addEventListener('change', () => {
    $('#panelInternal').hidden = !modeIsInternal();
    $('#panelExternal').hidden = !modeIsExternal();
    if (state.excelSheets.length) {
      applySheet(state.activeSheetIndex);
    }
    renderPreview();
  });
});

const emailInput = $('#emailInput');
emailInput.addEventListener('keydown', e => {
  if (['Enter', ',', ';'].includes(e.key)) {
    e.preventDefault();
    addEmail(emailInput.value);
    emailInput.value = '';
  } else if (e.key === 'Backspace' && !emailInput.value && state.externalEmails.length) {
    state.externalEmails.pop();
    renderChips();
  }
});
emailInput.addEventListener('blur', () => {
  if (emailInput.value.trim()) { addEmail(emailInput.value); emailInput.value = ''; }
});
emailInput.addEventListener('paste', e => {
  e.preventDefault();
  const t = (e.clipboardData || window.clipboardData).getData('text');
  t.split(/[\s,;]+/).filter(Boolean).forEach(addEmail);
  emailInput.value = '';
});
$('#chipsBox').addEventListener('click', e => {
  const btn = e.target.closest('[data-remove]');
  if (!btn) return;
  state.externalEmails = state.externalEmails.filter(x => x !== btn.dataset.remove);
  renderChips();
});

$('#btnUploadExcel').addEventListener('click', () => $('#excelFile').click());
$('#excelFile').addEventListener('change', e => { const f = e.target.files[0]; if (f) parseExcelFile(f); });

$('#btnTemplate').addEventListener('click', () => {
  if ($('#btnTemplate').disabled) return;
  const totalInternal = modeIsInternal() ? getInternalRecipients().length : 0;
  const totalExternal = modeIsExternal() ? state.externalEmails.length : 0;
  const total = totalInternal + totalExternal;
  downloadTemplate();
  const btn = $('#btnTemplate');
  const original = btn.innerHTML;
  btn.innerHTML = `✓ Terdownload (${total} baris)`;
  btn.disabled = true;
  setTimeout(() => { btn.innerHTML = original; updateDownloadButton(); }, 2200);
});

$('#btnClearExcel').addEventListener('click', () => {
  state.excelSheets = []; state.activeSheetIndex = 0; state.previewRowIndex = 0; state.excelFileName = '';
  $('#excelFile').value = '';
  renderExcelInfo(); renderVarInsertRows(); renderPreview();
});
$('#sheetSelect').addEventListener('change', e => applySheet(parseInt(e.target.value, 10)));
$('#previewRowSelect').addEventListener('change', e => { state.previewRowIndex = parseInt(e.target.value, 10) || 0; renderPreview(); });

/* Editor */
document.execCommand('defaultParagraphSeparator', false, 'p');
$$('[data-cmd]').forEach(btn => {
  btn.addEventListener('mousedown', e => e.preventDefault());
  btn.addEventListener('click', () => {
    $('#bodyEditor').focus();
    document.execCommand(btn.dataset.cmd, false, null);
    updateToolbarState();
  });
});
function updateToolbarState() {
  ['bold','italic','underline'].forEach(cmd => {
    const btn = $(`[data-cmd="${cmd}"]`);
    if (!btn) return;
    try {
      if (document.queryCommandState(cmd)) btn.classList.add('active');
      else btn.classList.remove('active');
    } catch { btn.classList.remove('active'); }
  });
}
const bodyEditor = $('#bodyEditor');
bodyEditor.addEventListener('input', () => { syncBodyInput(); updateToolbarState(); renderPreview(); });
bodyEditor.addEventListener('keyup', updateToolbarState);
bodyEditor.addEventListener('mouseup', updateToolbarState);
bodyEditor.addEventListener('focus', updateToolbarState);
bodyEditor.addEventListener('blur', () => { $$('.tool-btn').forEach(b => b.classList.remove('active')); });
bodyEditor.addEventListener('paste', e => {
  e.preventDefault();
  const text = (e.clipboardData || window.clipboardData).getData('text/plain');
  if (!text) return;
  document.execCommand('insertText', false, text);
});

$('#bodyVars').addEventListener('click', e => {
  const btn = e.target.closest('.var-chip');
  if (btn) insertTextAtCursor(bodyEditor, `{${btn.dataset.var}}`);
});
$('#subjectVars').addEventListener('click', e => {
  const btn = e.target.closest('.var-chip');
  if (btn) {
    const subj = $('#subject');
    const start = subj.selectionStart ?? subj.value.length;
    const end = subj.selectionEnd ?? subj.value.length;
    subj.value = subj.value.slice(0, start) + `{${btn.dataset.var}}` + subj.value.slice(end);
    subj.selectionStart = subj.selectionEnd = start + btn.dataset.var.length + 2;
    subj.focus();
    subj.dispatchEvent(new Event('input'));
  }
});

$$('input[name="attachment_type"]').forEach(r => {
  r.addEventListener('change', () => {
    state.attachmentMode = r.value;
    $('#panelAttachUrl').hidden  = r.value !== 'url';
    $('#panelAttachFile').hidden = r.value !== 'file';
    renderPreview();
  });
});
$('#attachmentUrl').addEventListener('input', renderPreview);
$('#attachmentFile').addEventListener('change', e => {
  state.fileName = e.target.files[0]?.name || '';
  renderPreview();
});
$('#subject').addEventListener('input', e => {
  $('#subjectCount').textContent = e.target.value.length;
  renderPreview();
});
$('#fromKey').addEventListener('change', () => {
  $('#fromEmailInput').value = getSenderLabel();
  renderPreview();
});

/* Submit — pakai event submit, jangan click, supaya Enter key juga tervalidasi */
$$('[data-submit-action]').forEach(btn => {
  btn.addEventListener('click', e => {
    e.preventDefault();
    const action = btn.dataset.submitAction;
    const errs = validate();
    if (errs.length) { showErrorPopup(errs); return; }
    if (action === 'send') {
      const modal = $('#confirmModal');
      modal.hidden = false;
      const close = () => { modal.hidden = true; };
      $$('[data-close-confirm]').forEach(b => b.onclick = close);
      modal.onclick = ev => { if (ev.target === modal) close(); };
      $('#btnConfirmSend').onclick = () => { close(); submitForm('send'); };
    } else {
      submitForm('draft');
    }
  });
});
$('#blastForm').addEventListener('submit', () => syncBodyInput());

$('#btnReset').addEventListener('click', () => {
  if (!confirm('Reset form? Semua input akan hilang.')) return;
  location.reload();
});

/* ============ INIT ============ */

// 5. Restore body contenteditable
if (OLD_STATE.body) {
    $('#bodyEditor').innerHTML = OLD_STATE.body;
}

// 6. Sync from_email sesuai option terpilih
$('#fromEmailInput').value = getSenderLabel();

// 7. Sync hidden input Excel
$('#hasExcelInput').value = hasExcel() ? '1' : '0';
$('#variablesInput').value = JSON.stringify(activeRows());
$('#variableHeadersInput').value = JSON.stringify(activeHeaders());

// 8. Update counter
$('#userCount').textContent = state.selectedUserIds.size;
$('#emailCount').textContent = countInternalEmails();
$('#subjectCount').textContent = $('#subject').value.length;

// 9. Sync tampilan panel sesuai old() (recipient_type / attachment_type)
$('#panelInternal').hidden  = !modeIsInternal();
$('#panelExternal').hidden  = !modeIsExternal();
$('#customDefaultWrap').hidden = state.internalEmailType !== 'custom';
{
    const attachVal = $('input[name="attachment_type"]:checked').value;
    state.attachmentMode = attachVal;
    $('#panelAttachUrl').hidden  = attachVal !== 'url';
    $('#panelAttachFile').hidden = attachVal !== 'file';
}
// Sync hint email type
{
    const hint = $('#emailTypeHint');
    if (state.internalEmailType === 'institusi') hint.textContent = 'Semua user terpilih akan dikirimi ke email institusi.';
    else if (state.internalEmailType === 'pribadi') hint.textContent = 'Semua user terpilih akan dikirimi ke email pribadi. User tanpa email pribadi otomatis dilewati.';
    else hint.textContent = 'Default mengikuti pilihan di atas. Anda bisa ubah per user dengan tombol Inst/Prib di kanan.';
}

// Render
renderExcelInfo();
renderUserList();
renderChips();
renderVarInsertRows();
renderPreview();

{{-- Tampilkan error server kalau ada --}}
@if ($errors->any())
    showErrorPopup(@json($errors->all()));
@endif
</script>

@endsection

@section('script-base')
    @include('kelola_data.pegawai.js.alert-success-from-controller')
@endsection
