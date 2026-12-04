@extends('layouts.app')
@section('title','Peta & Evakuasi')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush
@section('content')
<div class="h-[calc(100vh-64px)] min-h-[520px] flex">
  <aside class="w-[360px] shrink-0 bg-slate-50 border-r border-slate-200 overflow-y-auto scroll-slim p-3 hidden md:block">
    <div class="flex rounded-xl bg-slate-200 p-1">
      <button onclick="setTab('layer')" id="tabLayer" class="tab-btn flex-1 rounded-lg bg-white px-2 py-2 text-xs font-bold shadow">Layer &amp; Filter</button>
      <button onclick="setTab('dss')" id="tabDss" class="tab-btn flex-1 rounded-lg px-2 py-2 text-xs font-bold">DSS Evakuasi</button>
    </div>
    <div id="panelLayer" class="mt-3 space-y-3">
      <div class="rounded-xl border border-slate-200 bg-white p-3">
        <b class="text-xs">Layer Peta</b>
        <div id="layerChecks" class="mt-2 grid grid-cols-2 gap-2 text-[11px]">
          @foreach(['kecamatan'=>'Batas Kecamatan','jalan'=>'Jaringan Jalan','sungai'=>'Sungai','zona'=>'Zona Rawan','banjir'=>'Titik Banjir','tes'=>'Posko TES'] as $id=>$label)
          <label><input type="checkbox" checked data-layer="{{ $id }}" onchange="toggleLayer('{{ $id }}',this.checked)"> {{ $label }}</label>
          @endforeach
        </div>
        <label class="mt-3 block text-[11px] font-bold text-slate-600">Opasitas <input id="opacityRange" type="range" min="30" max="100" value="80" class="w-full"></label>
      </div>
      <div class="rounded-xl border border-slate-200 bg-white p-3 space-y-2">
        <b class="text-xs">Filter Historis Banjir</b>
        <select id="tahunFilter" onchange="muatBanjir()" class="w-full rounded-lg border px-2 py-2 text-xs"><option value="all">Semua Tahun</option><option>2026</option><option>2025</option><option>2024</option><option>2023</option></select>
        <select id="modeFilter" onchange="muatBanjir()" class="w-full rounded-lg border px-2 py-2 text-xs"><option value="kumulatif">Kumulatif</option><option value="exact">Exact / Tahun Terpilih</option></select>
      </div>
    </div>
    <div id="panelDss" class="hidden mt-3 space-y-3">
      <div class="rounded-xl border border-slate-200 bg-white p-3 space-y-2">
        <label class="block text-xs font-bold">Titik Awal<select id="selectAwal" class="mt-1 w-full rounded-lg border px-2 py-2"></select></label>
        <button onclick="modeKlikPeta=!modeKlikPeta;tampilToast(modeKlikPeta?'Klik titik awal pada peta':'Mode simulasi dipatikan',modeKlikPeta?'warning':'info')" class="w-full rounded-lg bg-slate-900 py-2 text-xs font-bold text-white">Simulasi Klik Peta</button>
        <label class="block text-xs font-bold">Jumlah Orang<input id="jumlahOrang" type="number" min="1" value="1" onchange="muatRekomendasi()" class="mt-1 w-full rounded-lg border px-2 py-2"></label>
        <label class="flex items-center gap-2 text-[11px] font-semibold"><input id="kelompokRentan" type="checkbox" onchange="muatRekomendasi()"> Membawa Kelompok Rentan</label>
        <button onclick="muatRekomendasi()" class="w-full rounded-lg bg-emerald-600 py-2 text-xs font-bold text-white">Terapkan Rekomendasi</button>
      </div>
      <div id="hasilRute" class="space-y-2"></div>
    </div>
  </aside>
  <div class="relative flex-1">
    <div id="map" class="h-full w-full"></div>
  </div>
</div>
@endsection
@push('scripts')
<script>
const map=L.map('map',{zoomControl:true}).setView([-5.425,105.265],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap'}).addTo(map);
L.control.scale({imperial:false}).addTo(map);
let layers={},modeKlikPeta=false,highlight=null;
function setTab(t){document.getElementById('panelLayer').classList.toggle('hidden',t!=='layer');document.getElementById('panelDss').classList.toggle('hidden',t!=='dss');document.getElementById('tabLayer').className='tab-btn flex-1 rounded-lg px-2 py-2 text-xs font-bold'+(t==='layer'?' bg-white shadow':'');document.getElementById('tabDss').className='tab-btn flex-1 rounded-lg px-2 py-2 text-xs font-bold'+(t==='dss'?' bg-white shadow':'');setTimeout(()=>map.invalidateSize(),50)}
async function muatLayer(k){if(layers[k])map.removeLayer(layers[k]);const d=await fetchJsonSafe('/api/layers/'+k);layers[k]=L.geoJSON(d,{style:f=>({color:k==='zona'?'#ef4444':k==='jalan'?'#334155':k==='sungai'?'#0ea5e9':'#059669',weight:k==='kecamatan'?1:k==='jalan'?2:k==='sungai'?2:1,fillOpacity:k==='kecamatan'?0.05:k==='zona'?0.18:.65}),pointToLayer:(f,ll)=>{if(k==='tes')return L.circleMarker(ll,{radius:8,color:'#fff',weight:2,fillColor:'#2563eb',fillOpacity:.95}).bindPopup(`<b>${f.properties.nama_tes}</b><br>Sisa: ${f.properties.sisa_kapasitas} jiwa<br>${f.properties.status_operasional}`);if(k==='banjir')return L.circleMarker(ll,{radius:f.properties.status_verifikasi==='Menunggu Verifikasi'?7:5,color:f.properties.status_verifikasi==='Menunggu Verifikasi'?'#78350f':'#fff',fillColor:f.properties.status_verifikasi==='Menunggu Verifikasi'?'#f59e0b':'#ef4444',fillOpacity:.9}).bindPopup(`<b>${f.properties.nama_lokasi}</b><br>${f.properties.status_verifikasi}<br>Tinggi: ${f.properties.tinggi_air_cm||40} cm`);return L.marker(ll)}}).addTo(map)}
async function muatBanjir(){if(layers.banjir)map.removeLayer(layers.banjir);const th=document.getElementById('tahunFilter').value;const mode=document.getElementById('modeFilter').value;const d=await fetchJsonSafe(`/api/layers/banjir?tahun=${th}&mode_tahun=${mode}`);layers.banjir=L.geoJSON(d,{pointToLayer:(f,ll)=>L.circleMarker(ll,{radius:f.properties.status_verifikasi==='Menunggu Verifikasi'?7:5,color:'#fff',weight:1.5,fillColor:f.properties.status_verifikasi==='Menunggu Verifikasi'?'#f59e0b':'#ef4444',fillOpacity:.9}).bindPopup(`<b>${f.properties.nama_lokasi}</b><br>${f.properties.status_verifikasi}`)}).addTo(map)}
function toggleLayer(k,on){if(k==='banjir')return;if(!on&&layers[k])map.removeLayer(layers[k]);else if(on&&!layers[k])muatLayer(k)}
async function muatAwal(){const d=await fetchJsonSafe('/api/layers/titik-awal');const s=document.getElementById('selectAwal');s.innerHTML=d.features.map(f=>`<option value="${f.properties.id}">${f.properties.nama_titik}</option>`).join('')}
async function muatRekomendasi(){const id=document.getElementById('selectAwal').value;if(!id)return;const j=document.getElementById('jumlahOrang').value||1;const rentan=document.getElementById('kelompokRentan').checked?'1':'0';const d=await fetchJsonSafe(`/api/rekomendasi/${id}?jumlah_orang=${j}&kelompok_rentan=${rentan}`);const box=document.getElementById('hasilRute');box.innerHTML=(d.alternatif||[]).slice(0,3).map((r,i)=>`<div class="rounded-xl border ${r.status_rekomendasi.includes('UTAMA')?'border-emerald-500 bg-emerald-50':'border-slate-200 bg-white'} p-3"><div class="flex justify-between gap-2"><b class="text-xs">${r.tujuan_tes}</b><span class="text-[9px] font-bold">${r.status_rekomendasi}</span></div><div class="mt-1 text-[10px] text-slate-600">${r.jarak_km} km • Sisa ${r.sisa_kapasitas} • ${r.jumlah_banjir_di_jalur} banjir di jalur</div>${r.ramah_disabilitas?' <span class="inline-block mt-2 rounded bg-blue-100 px-1.5 py-0.5 text-[9px] font-bold text-blue-800">Ramah Disabilitas & Medis</span>':''}<button onclick="pilihRute(${r.posko_tes_id},'${String(r.tujuan_tes).replace(/'/g,"\\'")}',${r.sisa_kapasitas})" class="mt-2 w-full rounded-lg bg-slate-900 py-1.5 text-[10px] font-bold text-white">Pilih &amp; Daftar</button></div>`).join('');if(d.alternatif?.[0]?.geometry){if(highlight)map.removeLayer(highlight);highlight=L.geoJSON(d.alternatif[0].geometry,{style:{color:'#059669',weight:5}}).addTo(map);map.fitBounds(highlight.getBounds(),{padding:[40,40]})}}
async function pilihRute(posko,nama,sisa){const j=parseInt(document.getElementById('jumlahOrang').value||'1');const r=await apiFetch('/api/evakuasi/pilih-rute',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({posko_tes_id:posko,tujuan_tes:nama,titik_awal_id:document.getElementById('selectAwal').value,jumlah_orang:j,nama_asal:'Pilihan dari Peta'})});const d=await r.json();tampilToast(d.message||'Pendaftaran diproses',r.ok?'success':'error')}
map.on('click',async e=>{if(!modeKlikPeta)return;modeKlikPeta=false;tampilToast(`Koordinat dipilih: ${e.latlng.lat.toFixed(5)}, ${e.latlng.lng.toFixed(5)}`,'success')});
window.addEventListener('resize',()=>map.invalidateSize());
setTimeout(()=>map.invalidateSize(),100);
(async()=>{await muatAwal();for(const k of ['kecamatan','jalan','sungai','zona','tes'])await muatLayer(k);await muatBanjir();const id=new URLSearchParams(location.search).get('posko_id');if(id)setTimeout(()=>{setTab('dss')},300)})();
</script>
@endpush
