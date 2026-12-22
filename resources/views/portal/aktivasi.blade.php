<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aktivasi Akun · BUBIDAN</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>
  tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } } }
</script>
<style>
  body { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>
</head>
<body class="bg-[#F4F7FB] text-slate-800 antialiased min-h-screen flex items-center justify-center px-4">

<div class="max-w-md w-full bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
  <div class="text-center mb-8">
    <div class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-extrabold text-2xl mx-auto mb-4">
      {{ strtoupper(substr($user?->name ?? 'P', 0, 1)) }}
    </div>
    <h2 class="text-xl font-extrabold text-slate-900">Aktivasi Akun</h2>
    <p class="text-slate-500 text-sm mt-2">Buat password untuk mengakses portal pasien.</p>
  </div>

  @if ($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm">
      <h4 class="font-bold mb-2">Mohon perbaiki kesalahan berikut:</h4>
      <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('portal.activate') }}" class="space-y-5">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <div>
      <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Password Baru <span class="text-rose-500">*</span></label>
      <input type="password" name="password" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
    </div>

    <div>
      <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Konfirmasi Password <span class="text-rose-500">*</span></label>
      <input type="password" name="password_confirmation" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
    </div>

    <div class="pt-4 flex items-center gap-3">
      <a href="{{ route('portal.login') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Kembali ke login</a>
      <button type="submit" class="ml-auto inline-flex items-center gap-2 bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        Aktifkan Akun
      </button>
    </div>
  </form>
</div>

</body>
</html>
