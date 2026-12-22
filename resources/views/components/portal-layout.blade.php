<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portal Pasien · BUBIDAN</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
  tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } } }
</script>
<style>
  body { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>
</head>
<body class="bg-slate-200/60 text-slate-800 antialiased">

<div class="mx-auto max-w-md min-h-screen bg-[#F4F7FB] relative pb-24 shadow-xl shadow-slate-300/40">

  <header class="sticky top-0 z-30 bg-[#F4F7FB]/90 backdrop-blur-md px-4 pt-5 pb-3 flex items-center justify-between">
    @php
      $patient = auth()->user()->patient;
    @endphp
    <div class="min-w-0">
      <p class="text-xs text-slate-400 font-medium">Assalamualaikum,</p>
      <h1 class="text-lg font-extrabold text-slate-900 leading-tight truncate">
        {{ $patient->full_name }}
      </h1>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50" onclick="event.preventDefault(); this.closest('form').submit();">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </button>
      </form>
      <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-sm font-extrabold">
        {{ strtoupper(substr($patient->full_name, 0, 1)) }}
      </div>
    </div>
  </header>

  <main class="px-4 space-y-5">
    {{ $slot }}
  </main>

  <nav class="fixed bottom-0 inset-x-0 mx-auto max-w-md z-40 bg-white border-t border-slate-100 px-2 py-2 flex items-center justify-around shadow-[0_-4px_20px_rgba(15,23,42,0.06)]">
    <a href="{{ route('portal.dashboard') }}" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl {{ request()->routeIs('portal.dashboard') ? 'text-blue-600' : 'text-slate-400' }}">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5M5 9.5V21h14V9.5"/></svg>
      <span class="text-[10px] font-bold">Beranda</span>
    </a>
    <a href="{{ route('portal.pemeriksaan') }}" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl {{ request()->routeIs('portal.pemeriksaan') ? 'text-blue-600' : 'text-slate-400' }}">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/></svg>
      <span class="text-[10px] font-bold">Riwayat</span>
    </a>
    <a href="{{ route('portal.kb-imunisasi') }}" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl {{ request()->routeIs('portal.kb-imunisasi') ? 'text-blue-600' : 'text-slate-400' }}">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/></svg>
      <span class="text-[10px] font-bold">Anak</span>
    </a>
    <a href="{{ route('portal.tagihan') }}" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl {{ request()->routeIs('portal.tagihan') ? 'text-blue-600' : 'text-slate-400' }}">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zm3 5h6M9 12h6M9 16h4"/></svg>
      <span class="text-[10px] font-bold">Tagihan</span>
    </a>
    <a href="{{ route('portal.kesehatan') }}" class="flex flex-col items-center gap-1 px-3 py-1 rounded-xl {{ request()->routeIs('portal.kesehatan') ? 'text-blue-600' : 'text-slate-400' }}">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" d="M4 20a8 8 0 0116 0"/></svg>
      <span class="text-[10px] font-bold">Profil</span>
    </a>
  </nav>

</div>

</body>
</html>
