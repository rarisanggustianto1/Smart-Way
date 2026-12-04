@extends('layouts.app')
@section('title','Lapor & Lacak')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush
@section('content')
<div class="max-w-[1500px] mx-auto px-5 py-8">
  <div class="mb-6"><div class="text-xs font-bold text-emerald-600">SMART GOVERNANCE</div><h1 class="mt-1 text-2xl font-black">Lapor &amp; Lacak Banjir</h1></div>
  <div class="grid lg:grid-cols-[1.05fr_.95fr] gap-5">
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <h2 class="font-extrabold">Kirim Laporan Warga</h2><p class="mt-1 text-xs text-slate-500">Klik titik genangan pada peta mini untuk mengisi koordinat.</p>
      <div id="miniMap" class="mt-3 h-72 rounded-xl border border-slate-200"></div>
      <form id="formLapor" onsubmit="submitLaporan(event)" class="mt-4 grid sm:grid-cols-2 gap-3">
        <input type="hidden" id="lat"><input type="hidden" id="lng">
        <label class="text-xs font-bold text-slate-600">Nama Lokasi<input id="namaLokasi" required class="mt-1 w-full rounded-lg border px-3 py-2.5 text-sm"></label>
        <label class="text-xs font-bold text-slate-600">Nama Pelapor<input id="namaPelapor" class="mt-1 w-full rounded-lg border px-3 py-2.5 text-sm"></label>
        <label class="text-xs font-bold text-slate-600">Tinggi Air (cm)<input id="tinggiAir" type="number" min="5" max="500" value="50" required class="mt-1 w-full rounded-lg border px-3 py-2.5 text-sm"></label>
        <label class="text-xs font-bold text-slate-600">Periode<input id="periode" value="2026-12" pattern="\d{4}-\d{2}" class="mt-1 w-full rounded-lg border px-3 py-2.5 text-sm"></label>
        <label class="sm:col-span-2 text-xs font-bold text-slate-600">Keterangan<textarea id="keterangan" rows="3" class="mt-1 w-full rounded-lg border px-3 py-2.5 text-sm"></textarea></label>
        <div class="sm:col-span-2 flex items-center justify-between gap-3"><div id="koordinatLabel" class="text-[11px] text-slate-500">Belum ada titik dipilih</div><button class="rounded-lg bg-crimson-600 bg-rose-600 px-4 py-2.5 text-xs font-bold text-white">Kirim Laporan</button></div>
      </form>
      <div id="kartuTiket" class="hidden mt-4 rounded-2xl border border-emerald-300 bg-emerald-50 p-4 text-center"><div class="text-xs font-bold text-emerald-700">BUKTI KODE TIKET</div><div id="kodeTiket" class="mt-2 text-xl font-black tracking-widest"></div><button onclick="salinTiket()" class="mt-3 rounded-lg bg-slate-900 px-3 py-2 text-xs font-bold text-white">Salin Kode</button></div>
    </section>
    <section class="space-y-4">
      <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <h2 class="font-extrabold">Lacak Tiket</h2>
        <div class="mt-3 flex gap-2"><input id="kodeCari" class="flex-1 rounded-lg border px-3 py-2.5 text-xs uppercase" placeholder="SIGAP-2026-0001"><button onclick="lacak()" class="rounded-lg bg-slate-900 px-4 text-xs font-bold text-white">Lacak</button></div>
        <div id="hasilLacak" class="mt-3 hidden rounded-xl border border-slate-200 p-3 text-xs"></div>
      </div>
      <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"><div class="flex justify-between"><h2 class="font-extrabold">Laporan Warga Terbaru</h2><button onclick="muatLaporanPublik()" class="text-xs font-bold text-emerald-700">Muat ulang</button></div><div id="daftarLaporan" class="mt-3 space-y-2"></div></div>
    </section>
  </div>
</div>
@endsection
@push('scripts')
<script>
const mini=L.map('miniMap').setView([-5.425,105.265],12);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(mini);let marker;
let kecamatanGeojson=null,detectedKecamatan='Bandar Lampung';
function titikDalamRing(lng,lat,ring){let inside=false;for(let i=0,j=ring.length-1;i<ring.length;j=i++){const xi=ring[i][0],yi=ring[i][1],xj=ring[j][0],yj=ring[j][1];const intersect=((yi>lat)!==(yj>lat))&&(lng<(xj-xi)*(lat-yi)/(yj-yi)+xi);if(intersect)inside=!inside}return inside}
function geometryMengandung(g,lng,lat){if(!g)return false;if(g.type==='Polygon')return g.coordinates.some(r=>titikDalamRing(lng,lat,r));if(g.type==='MultiPolygon')return g.coordinates.some(p=>p.some(r=>titikDalamRing(lng,lat,r)));return false}
function cekRumus(lat,lng){if(!kecamatanGeojson)return 'Bandar Lampung';for(const f of kecamatanGeojson.features||[]){if(geometryMengandung(f.geometry,lng,lat)){detectedKecamatan=f.properties.nama_kecamatan||'Bandar Lampung';return detectedKecamatan}}return 'Bandar Lampung'}
async function muatKecamatanMini(){kecamatanGeojson=await fetchJsonSafe('/api/layers/kecamatan');L.geoJSON(kecamatanGeojson,{style:{color:'#0f172a',weight:1,fillColor:'#10b981',fillOpacity:.08}}).addTo(mini)}
mini.on('click',e=>{document.getElementById('lat').value=e.latlng.lat;document.getElementById('lng').value=e.latlng.lng;document.getElementById('koordinatLabel').textContent=`Koordinat: ${e.latlng.lat.toFixed(5)}, ${e.latlng.lng.toFixed(5)} • ${cekRumus(e.latlng.lat,e.latlng.lng)}`;if(marker)mini.removeLayer(marker);marker=L.marker(e.latlng).addTo(mini)});
window.addEventListener('resize',()=>mini.invalidateSize());setTimeout(()=>mini.invalidateSize(),100);
async function submitLaporan(e){e.preventDefault();const lat=document.getElementById('lat').value,lng=document.getElementById('lng').value;if(!lat||!lng){tampilToast('Klik titik genangan pada peta terlebih dahulu','error');return}const r=await apiFetch('/api/laporan-banjir',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({lat:+lat,lng:+lng,nama_lokasi:document.getElementById('namaLokasi').value,nama_pelapor:document.getElementById('namaPelapor').value,tinggi_air_cm:+document.getElementById('tinggiAir').value,periode:document.getElementById('periode').value,keterangan:document.getElementById('keterangan').value,kecamatan:detectedKecamatan})});const d=await r.json();if(!r.ok){tampilToast(d.message||'Laporan gagal dikirim','error');return}document.getElementById('kodeTiket').textContent=d.kode_tiket;document.getElementById('kartuTiket').classList.remove('hidden');tampilToast('Laporan berhasil dikirim','success');muatLaporanPublik()}
function salinTiket(){navigator.clipboard.writeText(document.getElementById('kodeTiket').textContent);tampilToast('Kode tiket disalin','success')}
async function lacak(){const kode=document.getElementById('kodeCari').value.trim().toUpperCase();if(!kode)return;const r=await fetch(`/api/laporan-banjir/lacak/${encodeURIComponent(kode)}`);const d=await r.json();const b=document.getElementById('hasilLacak');b.classList.remove('hidden');if(!r.ok){b.innerHTML=`<span class="text-rose-700">${d.message}</span>`;return}const i=d.status_verifikasi==='Surut'?3:d.status_verifikasi==='Terverifikasi'?2:1;b.innerHTML=`<b class="text-sm">${d.kode_tiket}</b><div class="mt-2">${['Menunggu Verifikasi','Terverifikasi BPBD','Surut'].map((x,n)=>`<div class="flex items-center gap-2 py-1 ${n+1<=i?'text-emerald-700':'text-slate-400'}"><span class="w-5 h-5 rounded-full ${n+1<=i?'bg-emerald-600 text-white':'bg-slate-200'} flex items-center justify-center text-[9px]">${n+1<=i?'✓':n+1}</span><b>${x}</b></div>`).join('')}</div><div class="mt-2 border-t pt-2">Kec. ${d.kecamatan} • Tinggi ${d.tinggi_air_cm} cm • Konfirmasi ${d.jumlah_konfirmasi}</div>${d.catatan_tindak_lanjut?`<div class="mt-2 rounded-lg bg-slate-50 p-2"><b>Catatan tindak lanjut:</b> ${d.catatan_tindak_lanjut}</div>`:''}`}
async function muatLaporanPublik(){try{const d=await fetchJsonSafe('/api/layers/banjir');const rows=(d.features||[]).map(f=>f.properties).filter(p=>p.status_verifikasi==='Menunggu Verifikasi').slice(0,12);document.getElementById('daftarLaporan').innerHTML=rows.length?rows.map(p=>`<div class="rounded-xl border border-amber-200 bg-amber-50 p-3"><div class="flex justify-between gap-2"><b class="text-xs">${p.nama_lokasi}</b><span class="text-[9px] font-bold text-amber-800">${p.jumlah_konfirmasi||1} konfirmasi</span></div><div class="mt-1 text-[10px] text-slate-600">${p.kode_tiket||'-'} • ${p.kecamatan||'-'} • ${p.tinggi_air_cm||40} cm</div><button onclick="konfirmasi(${p.id})" class="mt-2 w-full rounded-lg bg-amber-500 py-1.5 text-[10px] font-bold text-white">Konfirmasi Kejadian (+1 Warga)</button></div>`).join(''):'<div class="rounded-xl border p-4 text-center text-xs text-slate-400">Tidak ada laporan menunggu verifikasi.</div>'}catch(e){}}
async function konfirmasi(id){const r=await apiFetch(`/api/laporan-banjir/${id}/konfirmasi`,{method:'POST'});const d=await r.json();tampilToast(d.message||'Konfirmasi diproses',r.ok?'success':'error');muatLaporanPublik()}
muatKecamatanMini();muatLaporanPublik();
</script>
@endpush
