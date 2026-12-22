<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Rujukan · BUBIDAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @page { size: A4; margin: 2cm; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased p-8">
    <div class="max-w-md mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-8 h-8 rounded bg-blue-600 flex items-center justify-center text-white font-bold">B</div>
                    <span class="font-extrabold text-lg tracking-tight">BUBIDAN</span>
                </div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">Tempat Praktik Mandiri Bidan</p>
            </div>
            <div class="text-right">
                <h1 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Surat Rujukan</h1>
                <p class="text-xs font-bold text-slate-700">No: {{ $referral->id }}</p>
            </div>
        </div>

        <!-- Patient Info -->
        <div class="grid grid-cols-2 gap-4 mb-6 p-4 rounded-xl bg-slate-50 border border-slate-100">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Pasien</p>
                <p class="text-sm font-bold">{{ $referral->visit->patient->full_name }}</p>
                <p class="text-[10px] text-slate-500">No. RM: {{ $referral->visit->patient->patient_number }}</p>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase">Tanggal Rujukan</p>
                <p class="text-sm font-bold">{{ $referral->referred_at?->format('d M Y') }}</p>
                <p class="text-[10px] text-slate-500">Layanan: {{ \App\Enums\ServiceType::tryFrom($referral->visit->service_type)?->label() ?? $referral->visit->service_type }}</p>
            </div>
        </div>

        <!-- Referral Details -->
        <div class="mb-6">
            <p class="text-[10px] font-bold text-slate-400 uppercase mb-3">Tujuan Rujukan</p>
            <p class="text-lg font-bold text-slate-900 mb-2">{{ $referral->destination }}</p>

            <p class="text-[10px] font-bold text-slate-400 uppercase mb-3">Alasan Rujukan</p>
            <p class="text-slate-700 mb-2">{{ $referral->reason }}</p>

            @if ($referral->findings)
                <p class="text-[10px] font-bold text-slate-400 uppercase mb-3">Temuan Pemeriksaan</p>
                <p class="text-slate-700 mb-2">{{ $referral->findings }}</p>
            @endif

            @if ($referral->action_taken)
                <p class="text-[10px] font-bold text-slate-400 uppercase mb-3">Tindakan yang Sudah Diberikan</p>
                <p class="text-slate-700 mb-2">{{ $referral->action_taken }}</p>
            @endif
        </div>

        <!-- Footer -->
        <div class="border-t border-slate-200 pt-6 mt-8">
            <div class="flex justify-between items-end">
                <div>
                    <p class="text-xs font-bold text-slate-900 uppercase">Diterbitkan oleh:</p>
                    <p class="text-sm text-slate-600">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-400">TPMB BUANA BIDAN</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-400 uppercase">Tanggal Cetak</p>
                    <p class="text-sm text-slate-600">{{ now()->format('d M Y') }}</p>
                </div>
            </div>
            <p class="text-[10px] text-slate-400 mt-4 italic">
                Surat rujukan ini merupakan dokumen rahasia medis dan hanya boleh digunakan untuk keperluan penanganan lanjut di fasilitas tujuan.
            </p>
        </div>
    </div>
</body>
</html>
