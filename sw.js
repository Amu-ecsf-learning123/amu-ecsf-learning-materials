const CACHE='amuecsf-static-v1';
const STATIC=['./','./index.php','./assets/style.css','./assets/app.js','./offline.html'];
self.addEventListener('install',e=>e.waitUntil(caches.open(CACHE).then(c=>c.addAll(STATIC))));
self.addEventListener('activate',e=>e.waitUntil(caches.keys().then(keys=>Promise.all(keys.filter(k=>k!==CACHE).map(k=>caches.delete(k))))));
self.addEventListener('fetch',e=>{
 if(e.request.method!=='GET')return;
 const u=new URL(e.request.url);
 if(u.origin!==location.origin)return;
 if(e.request.mode==='navigate'){
  e.respondWith(fetch(e.request).catch(()=>caches.match('./offline.html')));return;
 }
 if(/\.(php)(\?|$)/i.test(u.pathname))return;
 e.respondWith(caches.match(e.request).then(c=>c||fetch(e.request)));
});
