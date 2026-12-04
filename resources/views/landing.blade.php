@extends('layouts.app')
@section('title','Beranda')
@section('content')
<section class="relative overflow-hidden bg-slate-950 text-white">
  <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 20% 20%,#10b981 0,transparent 28%),radial-gradient(circle at 80% 60%,#1d4ed8 0,transparent 25%)"></div>
  <div class="relative max-w-[1500px] mx-auto px-5 py-16 md:py-24 grid lg:grid-cols-[1.3fr_.7fr] gap-10 items-center">
    <div>
      <div id="liveAlertBadge" class="inline-flex rounded-full border border-slate-700 bg-slate-900/80 px-3 py-1.5 text-[10px] font-bold text-emerald-300">Memuat status kota...</div>
      <h1 class="mt-5 max-w-4xl text-3xl md:text-5xl font-black leading-tight">WAY-SIGAP: Platform Smart City Ketahanan Banjir &amp; Evakuasi Kota Bandar Lampung</h1>
      <p class="mt-5 max-w-2xl text-sm md:text-base leading-7 text-slate-300">Visualisasi risiko, pelaporan warga, logistik posko, dan rekomendasi evakuasi inklusif dalam satu command center berbasis data.</p>
      <div class="mt-7 flex flex-wrap gap-3"><a href="/peta" class="rounded-xl bg-emerald-500 px-5 py-3 text-sm font-extrabold text-slate-950 shadow-lg shadow-emerald-500/20">Buka Peta &amp; Rute Evakuasi</a><a href="/lapor" class="rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-extrabold">Lapor Banjir Sekarang</a></div>
    </div>
    <div id="heroAlertPanel" class="hidden rounded-2xl border border-amber-400/30 bg-amber-500/10 p-5">
      <div class="text-xs font-bold text-amber-300">PERINGATAN DINI DINAMIS</div><div id="heroAlertText" class="mt-2 text-sm font-bold"></div>
      <button onclick="salinInfoDarurat()" class="mt-4 rounded-lg bg-white px-3 py-2 text-xs font-extrabold text-slate-900">Salin Info Darurat WhatsApp</button>
    </div>
  </div>
</section>
<section class="max-w-[1500px] mx-auto px-5 -mt-7 relative z-10">
  <div id="kpiGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-3"></div>
</section>
<section class="max-w-[1500px] mx-auto px-5 py-14">
  <div class="grid md:grid-cols-3 gap-4">
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-black">SE</div><h2 class="mt-4 font-extrabold">Smart Environment</h2><p class="mt-2 text-xs leading-6 text-slate-500">Peringatan dini curah hujan, banjir aktif, dan analisis tren wilayah.</p></article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-black">SL</div><h2 class="mt-4 font-extrabold">Smart Living</h2><p class="mt-2 text-xs leading-6 text-slate-500">Kapasitas posko, logistik mendesak, dan rute evakuasi inklusif.</p></article>
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-black">SG</div><h2 class="mt-4 font-extrabold">Smart Governance</h2><p class="mt-2 text-xs leading-6 text-slate-500">Pelaporan warga, validasi massa, dan laporan situasi eksekutif.</p></article>
  </div>
  <h2 class="mt-12 text-xl font-extrabold">Cara Kerja Platform</h2>
  <div class="mt-4 grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach([['1','Pantau','Buka peta dan status peringatan terkini.'],['2','Laporkan','Kirim titik genangan beserta bukti kodenya.'],['3','Pastikan','Warga lain dapat mengonfirmasi kejadian.'],['4','Evakuasi','Ikuti rute dan pilih Posko TES yang sesuai.']] as [$n,$t,$d])
    <div class="rounded-xl border border-slate-200 bg-white p-4"><div class="w-7 h-7 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-black">{{ $n }}</div><b class="block mt-3 text-sm">{{ $t }}</b><p class="mt-1 text-xs text-slate-500">{{ $d }}</p></div>
    @endforeach
  </div>
</section>
@endsection
@push('scripts')
<script>
async function salinInfoDarurat(){try{const d=await fetchJsonSafe('/api/early-warning');const status=(d.peringatan||[]).map(w=>`${w.nama_kecamatan}: ${w.status}`).join(', ')||'Kondisi NORMAL';const banjir=(d.wilayah||[]).filter(w=>w.banjir_aktif>0).map(w=>`${w.nama_kecamatan} (${w.banjir_aktif} titik)`).join(', ')||'Belum ada titik aktif';const posko=(d.posko_tersedia||[]).slice(0,3).map(p=>`${p.nama_tes} (sisa ${p.sisa_kapasitas})`).join(', ')||'Tidak ada posko tersedia';await navigator.clipboard.writeText(`WAY-SIGAP: Peringatan Dini Bandar Lampung — ${status}. Lokasi aktif: ${banjir}. Posko tersedia: ${posko}. Ikuti arahan BPBD.`);tampilToast('Informasi darurat WhatsApp disalin','success')}catch(e){tampilToast('Tidak dapat menyalin informasi','error')}}
(async()=>{try{const w=await fetchJsonSafe('/api/early-warning');const a=w.peringatan||[];const badge=document.getElementById('liveAlertBadge');if(a.length){const awas=a.some(x=>x.status==='AWAS');badge.textContent=`${awas?'AWAS':'SIAGA'} • ${a.length} Wilayah Perlu Perhatian`;badge.className='inline-flex rounded-full border px-3 py-1.5 text-[10px] font-bold '+(awas?'border-red-400/40 bg-red-500/15 text-red-300':'border-amber-400/40 bg-amber-500/15 text-amber-300');document.getElementById('heroAlertText').textContent=a.map(x=>`${x.nama_kecamatan}: ${x.status} — hujan ${x.curah_hujan_mm} mm`).join(' • ');document.getElementById('heroAlertPanel').classList.remove('hidden')}else badge.textContent='STATUS KOTA: NORMAL'}catch(e){document.getElementById('liveAlertBadge').textContent='STATUS KOTA BELUM TERSEDIA'}})();
(async()=>{try{const d=await fetchJsonSafe('/api/executive-summary');const kpi=[['Kecamatan Terdampak Aktif',d.kecamatan_terdampak??0],['Kejadian Terverifikasi',d.total_laporan_terverifikasi??0],['Sisa Kapasitas Posko',Math.max(0,(d.total_kapasitas_posko||0)-(d.total_pengungsi_terisi||0))],['Laporan Warga Terverifikasi',d.total_laporan_terverifikasi||0]];document.getElementById('kpiGrid').innerHTML=kpi.map(([l,v])=>`<div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-lg shadow-slate-200/50"><div class="text-2xl font-black text-slate-900">${v}</div><div class="mt-1 text-[10px] font-bold text-slate-500">${l}</div></div>`).join('')}catch(e){}})();
</script>
@endpush
