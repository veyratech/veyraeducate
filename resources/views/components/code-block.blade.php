@props(['code', 'lang' => ''])

<div class="code-block" @if($lang) x-data="{ copied: false }" @endif>
    @if ($lang)
        <span class="cb-label">{{ $lang }}</span>
    @endif
    <pre>{{ $code }}</pre>
    @if ($lang)
        <button
            type="button"
            @click="navigator.clipboard.writeText($el.querySelector('pre').innerText).then(() => { copied = true; setTimeout(() => copied = false, 1500); })"
            class="cb-copy" :class="copied ? 'cb-copy-done' : ''"
        >
            <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
        </button>
    @endif
</div>
