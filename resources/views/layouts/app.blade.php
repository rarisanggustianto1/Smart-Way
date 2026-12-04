<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'WAY-SIGAP') | Smart City Bandar Lampung</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  @stack('head')
  <style>
    html,body{margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:#f1f5f9;color:#0f172a}
    .nav-link.active{background:#10b981;color:white;box-shadow:0 8px 18px rgba(16,185,129,.18)}
    .scroll-slim::-webkit-scrollbar{width:5px}.scroll-slim::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:999px}
    @media print{
      #topbar,#topbarSpacer,#appFooter,#toastNotif,.no-print{display:none!important}
      body{background:white!important}
    }
  </style>
</head>
<body class="min-h-screen">
  @php
    $initialAuthState = [
      'authenticated'=>auth()->check(),
      'isAdmin'=>auth()->check() && auth()->user()->isAdmin(),
      'user'=>auth()->check()?['id'=>auth()->id(),'name'=>auth()->user()->name,'email'=>auth()->user()->email,'role'=>auth()->user()->role]:null,
    ];
  @endphp

  <header id="topbar" class="sticky top-0 z-[1200] h-16 bg-slate-950/95 backdrop-blur border-b border-slate-800 text-white shadow-lg">
    <div class="h-full max-w-[1600px] mx-auto px-3 md:px-5 flex items-center gap-3">
      <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
        <div class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center font-black shadow-lg shadow-emerald-500/20">S</div>
        <div class="hidden sm:block leading-none">
          <div class="text-sm font-extrabold tracking-tight">WAY-SIGAP</div>
          <div class="text-[9px] text-slate-400 mt-1 tracking-widest">SMART CITY BANDAR LAMPUNG</div>
        </div>
      </a>
      <nav class="flex-1 flex items-center gap-1 overflow-x-auto scroll-slim px-1" aria-label="Menu utama">
        @php($menu=[
          ['Beranda','home','/'],
          ['Peta & Evakuasi','peta','/peta'],
          ['Lapor & Lacak','lapor','/lapor'],
          ['Posko & Logistik','posko','/posko'],
          ['Analitik & Tren','analitik','/analitik'],
          ['Command Center','command-center','/command-center'],
        ])
        @foreach($menu as [$label,$route,$path])
          <a href="{{ $path }}" class="nav-link shrink-0 px-2.5 py-2 rounded-lg text-[11px] font-bold text-slate-300 hover:text-white hover:bg-slate-800 transition {{ request()->routeIs($route) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
      </nav>
      <div id="topbarAlert" class="hidden md:flex shrink-0 items-center px-2.5 py-1.5 rounded-lg border text-[10px] font-bold"></div>
      <button id="btnLoginAdmin" onclick="bukaModalLoginAdmin()" class="shrink-0 px-3 py-2 rounded-lg border border-slate-700 text-[11px] font-bold text-slate-200 hover:bg-slate-800">Login Admin</button>
      <button id="adminStatus" onclick="bukaModalLogoutAdmin()" class="hidden shrink-0 items-center gap-2 px-3 py-2 rounded-lg bg-emerald-500/15 border border-emerald-400/30 text-[11px] font-bold text-emerald-300">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span><span id="adminName">Admin</span>
      </button>
    </div>
  </header>

  <main>@yield('content')</main>

  <footer id="appFooter" class="border-t border-slate-800 bg-slate-950 text-slate-300 mt-10">
    <div class="max-w-[1500px] mx-auto px-5 py-8 grid md:grid-cols-3 gap-6 text-xs">
      <div><div class="font-extrabold text-white">WAY-SIGAP</div><p class="mt-2 text-slate-400">Platform Smart City Ketahanan Banjir dan Dukungan Evakuasi Kota Bandar Lampung.</p></div>
      <div><div class="font-bold text-white">Sumber Data</div><p class="mt-2 text-slate-400">BIG · OSM · BPBD Kota Bandar Lampung · BMKG · CHIRPS</p></div>
      <div><div class="font-bold text-white">Navigasi</div><div class="mt-2 flex flex-wrap gap-3"><a href="/peta">Peta</a><a href="/lapor">Lapor</a><a href="/posko">Posko</a><a href="/analitik">Analitik</a><a href="/command-center">Command Center</a></div></div>
    </div>
  </footer>

  <div id="modalLoginAdmin" class="hidden fixed inset-0 z-[1300] bg-slate-950/70 backdrop-blur-sm items-center justify-center p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white shadow-2xl overflow-hidden">
      <div class="bg-slate-900 text-white px-5 py-4 flex justify-between"><b>Login Administrator</b><button onclick="tutupModalLoginAdmin()" class="text-xl">&times;</button></div>
      <form id="formLoginAdmin" onsubmit="submitLoginAdmin(event)" class="p-5 space-y-3">
        <div id="loginAdminAlert" class="hidden rounded-lg bg-rose-50 border border-rose-200 p-2.5 text-xs text-rose-700"></div>
        <label class="block text-xs font-bold text-slate-600">Email<input id="loginEmail" type="email" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></label>
        <label class="block text-xs font-bold text-slate-600">Password<input id="loginPassword" type="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm"></label>
        <button id="btnSubmitLoginAdmin" type="submit" class="w-full rounded-lg bg-emerald-600 hover:bg-emerald-700 py-2.5 text-sm font-bold text-white">Masuk Admin</button>
      </form>
    </div>
  </div>

  <div id="modalLogoutAdmin" class="hidden fixed inset-0 z-[1300] bg-slate-950/70 backdrop-blur-sm items-center justify-center p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-5 text-center shadow-2xl">
      <b class="text-slate-800">Keluar dari sesi Admin?</b>
      <div class="mt-4 flex gap-2"><button onclick="tutupModalLogoutAdmin()" class="flex-1 rounded-lg border py-2 text-xs font-bold">Batal</button><button onclick="logoutAdmin()" class="flex-1 rounded-lg bg-rose-600 py-2 text-xs font-bold text-white">Keluar</button></div>
    </div>
  </div>
  <div id="toastNotif" class="hidden fixed bottom-5 right-5 z-[1400] max-w-sm rounded-xl bg-slate-900 px-4 py-3 text-xs font-bold text-white shadow-2xl"></div>

  <script>
    let csrfToken=document.querySelector('meta[name="csrf-token"]')?.content||'';
    let authState=@json($initialAuthState);
    function tampilToast(pesan,t='info'){const el=document.getElementById('toastNotif');el.textContent=pesan;el.className='fixed bottom-5 right-5 z-[1400] max-w-sm rounded-xl px-4 py-3 text-xs font-bold text-white shadow-2xl '+(t==='error'?'bg-rose-700':t==='success'?'bg-emerald-700':'bg-slate-900');setTimeout(()=>el.classList.add('hidden'),4000)}
    function updateCsrfToken(t){if(t){csrfToken=t;document.querySelector('meta[name="csrf-token"]')?.setAttribute('content',t)}}
    async function apiFetch(url,options={}){const o={...options,credentials:'same-origin',headers:new Headers(options.headers||{})};o.headers.set('Accept','application/json');const method=(o.method||'GET').toUpperCase();if(method!=='GET'&&method!=='HEAD')o.headers.set('X-CSRF-TOKEN',csrfToken);return fetch(url,o)}
    async function fetchJsonSafe(url){const r=await fetch(url,{credentials:'same-origin'});if(!r.ok)throw new Error(`HTTP ${r.status} pada ${url}`);return r.json()}
    function terapkanTampilanAuth(){const a=!!authState.isAdmin;document.getElementById('btnLoginAdmin')?.classList.toggle('hidden',a);const s=document.getElementById('adminStatus');if(s){s.classList.toggle('hidden',!a);s.classList.toggle('flex',a)}document.getElementById('adminName').textContent=authState.user?.name||'Admin';document.querySelectorAll('[data-admin-only]').forEach(e=>e.classList.toggle('hidden',!a))}
    function bukaModalLoginAdmin(){document.getElementById('loginAdminAlert').classList.add('hidden');const m=document.getElementById('modalLoginAdmin');m.classList.remove('hidden');m.classList.add('flex');setTimeout(()=>document.getElementById('loginEmail')?.focus(),50)}
    function tutupModalLoginAdmin(){const m=document.getElementById('modalLoginAdmin');m.classList.add('hidden');m.classList.remove('flex');document.getElementById('loginPassword').value=''}
    async function submitLoginAdmin(e){e.preventDefault();const b=document.getElementById('btnSubmitLoginAdmin');b.disabled=true;b.textContent='Memeriksa...';try{const r=await apiFetch('/api/auth/login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:document.getElementById('loginEmail').value,password:document.getElementById('loginPassword').value})});const j=await r.json();if(j.csrf_token)updateCsrfToken(j.csrf_token);if(!r.ok||!j.is_admin){const a=document.getElementById('loginAdminAlert');a.textContent=j.message||'Login gagal';a.classList.remove('hidden');return}authState={authenticated:true,isAdmin:true,user:j.user};tutupModalLoginAdmin();terapkanTampilanAuth();tampilToast('Berhasil masuk sebagai Admin','success');window.dispatchEvent(new CustomEvent('admin-auth-changed'))}catch(x){const a=document.getElementById('loginAdminAlert');a.textContent='Kesalahan jaringan';a.classList.remove('hidden')}finally{b.disabled=false;b.textContent='Masuk Admin'}}
    function bukaModalLogoutAdmin(){const m=document.getElementById('modalLogoutAdmin');m.classList.remove('hidden');m.classList.add('flex')}
    function tutupModalLogoutAdmin(){const m=document.getElementById('modalLogoutAdmin');m.classList.add('hidden');m.classList.remove('flex')}
    async function logoutAdmin(){try{const r=await apiFetch('/api/auth/logout',{method:'POST'});const j=await r.json();if(j.csrf_token)updateCsrfToken(j.csrf_token)}catch(e){}authState={authenticated:false,isAdmin:false,user:null};tutupModalLogoutAdmin();terapkanTampilanAuth();tampilToast('Sesi Admin berakhir','info');window.dispatchEvent(new CustomEvent('admin-auth-changed'))}
    async function muatTopbarAlert(){try{const d=await fetchJsonSafe('/api/early-warning');const e=document.getElementById('topbarAlert');if(!e)return;const a=d.peringatan||[];if(!a.length){e.className='hidden md:flex shrink-0 items-center px-2.5 py-1.5 rounded-lg border border-emerald-400/30 bg-emerald-500/10 text-emerald-300 text-[10px] font-bold';e.textContent='STATUS: NORMAL'}else{const awas=a.some(x=>x.status==='AWAS');e.className='hidden md:flex shrink-0 items-center px-2.5 py-1.5 rounded-lg border text-[10px] font-bold '+(awas?'border-red-400/40 bg-red-500/15 text-red-300':'border-amber-400/40 bg-amber-500/15 text-amber-300');e.textContent=`${awas?'AWAS':'SIAGA'} • ${a.length} Wilayah`} }catch(e){}}
    terapkanTampilanAuth();muatTopbarAlert();
  </script>
  @stack('scripts')
</body>
</html>
