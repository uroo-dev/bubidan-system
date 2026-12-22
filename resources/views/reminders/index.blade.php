<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-slate-900">Daftar Pengingat</h2>
        <p class="text-slate-500 text-sm mt-0.5">Pasien yang perlu dikontrol hari ini atau dalam 3 hari ke depan.</p>
    </x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @if (count($reminders) === 0)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 sm:p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-slate-200 mb-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h3 class="font-bold text-lg text-slate-900 mb-2">Tidak ada pasien yang perlu pengingat</h3>
                <p class="text-slate-500 text-sm">Semua pasien sudah datang untuk kunjungan mereka.</p>
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-5 sm:p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="font-bold text-lg text-slate-900">Pasien Perlu Pengingat</h3>
                        <p class="text-xs text-slate-400 mt-0.5">{{ count($reminders) }} pasien</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach ($reminders as $reminder)
                        <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-100 bg-white {{ $reminder['is_overdue'] ? 'bg-rose-50/50 border-rose-100' : 'bg-slate-50 border-slate-100' }}">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ substr($reminder['patient_number'], -3) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <p class="font-bold text-slate-900 text-sm">{{ $reminder['patient_name'] }}</p>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $reminder['is_overdue'] ? 'bg-rose-100 text-rose-600 border border-rose-200' : 'bg-blue-100 text-blue-600 border border-blue-200' }}">
                                            {{ $reminder['is_overdue'] ? 'Terlewat' : 'Jadwal' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500">
                                        {{ $reminder['service_type'] }} · {{ $reminder['next_visit_date'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $reminder['phone']) }}?text=Assalamualaikum%20Bapak/Ibu%20{{ urlencode($reminder['patient_name']) }}%2C%20ini%20pengingat%20dari%20TPMB%20untuk%20kunjungan%20{{ $reminder['service_type'] }}%20pada%20tanggal%20{{ $reminder['next_visit_date'] }}.%20Mohon%20datang%20tepat%20waktu." 
                                   class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-100 transition shrink-0" target="_blank" title="Kirim WhatsApp">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm4.4 12.2c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1l-.7.9c-.1.2-.3.2-.5.1a6.5 6.5 0 01-3.2-2.8c-.2-.4.2-.4.6-1.3.1-.2 0-.4 0-.5l-.7-1.7c-.2-.4-.4-.4-.5-.4h-.5a1 1 0 00-.7.3 3 3 0 00-.9 2.2c0 1.3.9 2.5 1 2.7.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3z"/></svg>
                                </a>
                                <a href="{{ route('visits.update-status', $reminder['visit_id']) }}" 
                                   onclick="event.preventDefault(); if(confirm('Tandai pasien sudah datang?')) { this.closest('form').submit(); }"
                                   class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center hover:bg-slate-200 transition shrink-0">
                                    <form method="POST" action="{{ route('visits.update-status', $reminder['visit_id']) }}" style="display: inline;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="w-9 h-9 flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
