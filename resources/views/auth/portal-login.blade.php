<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Portal · BUBIDAN</title>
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
      B
    </div>
    <h2 class="text-xl font-extrabold text-slate-900">Masuk Portal</h2>
    <p class="text-slate-500 text-sm mt-2">Masuk dengan nomor HP dan password Anda.</p>
  </div>

  @if ($errors->any())
    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 text-sm">
      <h4 class="font-bold mb-2">{{ $errors->first() }}</h4>
    </div>
  @endif

  <form method="POST" action="{{ route('portal.login.post') }}" class="space-y-5">
    @csrf

    <div>
      <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Nomor HP <span class="text-rose-500">*</span></label>
      <input type="tel" name="phone" required placeholder="081234567890" class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
    </div>

    <div>
      <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Password <span class="text-rose-500">*</span></label>
      <input type="password" name="password" required class="w-full h-11 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500">
    </div>

    <button type="submit" class="w-full inline-flex items-center gap-2 justify-center bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200/40">
      Masuk
    </button>
  </form>

  <div class="mt-6 text-center">
    <p class="text-xs text-slate-500">Belum memiliki akun? Hubungi admin atau bidan untuk mendaftarkan akun portal Anda.</p>
  </div>
</div>

</body>
</html>
