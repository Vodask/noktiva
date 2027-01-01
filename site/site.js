const gz=document.getElementById("gz"),hb=document.getElementById("hb");
const BOL=["ANA SAYFA","GÜNDEM","TÜRKİYE","DÜNYA","EKONOMİ","SPOR","BİLİM","SAĞLIK","YAŞAM","KÜLTÜR"];
let V={haberler:[],guncelleme:0},bol=0;
const esc=s=>String(s).replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const https=u=>/^https:\/\//.test(u)?esc(u):"";
const tarih=(z,o)=>new Intl.DateTimeFormat("tr-TR",{timeZone:"Europe/Istanbul",...o}).format(new Date(z*1000));
const saat=z=>tarih(z,{hour:"2-digit",minute:"2-digit"});
const gun=z=>tarih(z,{day:"numeric",month:"long"});
const an=z=>gun(z)==gun(Date.now()/1000)?saat(z):tarih(z,{day:"numeric",month:"short"});
const img=h=>h.f&&https(h.f.url)?`<figure><img src="${https(h.f.url)}" alt="" loading="lazy" referrerpolicy="no-referrer" onerror="const f=this.parentNode;if(f.nextElementSibling&&f.nextElementSibling.tagName=='FIGCAPTION')f.nextElementSibling.remove();f.remove()"><i class="ars">Arşiv</i></figure>`:"";
const etiket=h=>esc(h.k)+(h.teyit?"":" · TEYİT BEKLİYOR");
const kart=(h,ozet=1,foto=1)=>`<button class="h" data-h="${h.id}">${foto?img(h):""}<span class="kt">${etiket(h)}</span><h3>${esc(h.b)}</h3>${ozet?`<p>${esc(h.o)}</p>`:""}</button>`;
const man=h=>`<button class="h man" data-h="${h.id}"><span class="kt">${etiket(h)} · MANŞET</span><h2>${h.b.split(" ").map((w,n)=>`<span style="animation-delay:${.15+n*.06}s">${esc(w)}</span>`).join(" ")}</h2>${img(h)}<p>${esc(h.o)}</p></button>`;
function sayfa(){
 const H=V.haberler,B=BOL[bol],L=bol?H.filter(h=>h.k==B):H;
 const ust=`<div class="ust"><span>${tarih(Date.now()/1000,{day:"numeric",month:"long",year:"numeric",weekday:"long"})}</span><span>${V.guncelleme?"Son güncelleme "+saat(V.guncelleme):""}</span></div><div class="ad">Noktiva</div><div class="alti">Günlük haber gazetesi</div>
 <nav>${BOL.map((b,n)=>`<button data-b="${n}" class="${n==bol?"on":""}">${b}</button>`).join("")}</nav>`;
 const dip=`<div class="dip">Haberler birden çok kaynaktan derlenip otomatik yazılır. Tek kaynağa dayananlar “teyit bekliyor” diye işaretlenir.</div>`;
 if(!L.length){gz.innerHTML=ust+`<div class="bos">${H.length?"Bu bölümde şu an haber yok.":"Haberlere şu an ulaşılamıyor. Birazdan yeniden denenecek."}</div>`+dip;return}
 const ilk=L.find(h=>h.teyit&&h.z>Date.now()/1000-12*3600)||L[0];
 const kalan=L.filter(h=>h!=ilk),orta=kalan.slice(0,6),sol=kalan.slice(6,11),akis=kalan.slice(11,25);
 const son=H.slice(0,6);
 gz.innerHTML=ust+`<div class="son"><b>SON HABERLER</b><div><span>${son.map(h=>esc(h.b)).join("  •  ")}</span></div></div>
 <div class="izgara"><div class="sol">${sol.map(h=>kart(h,0)).join("")}</div><div class="orta">${man(ilk)}<div class="iki">${orta.map(h=>kart(h)).join("")}</div></div>
 <div class="sag">${akis.length?`<div class="ak"><div class="ya">GÜN İÇİNDE</div>${akis.map(h=>`<button data-h="${h.id}"><b>${an(h.z)}</b><span>${esc(h.b)}</span></button>`).join("")}</div>`:""}</div></div>`+dip}
function bas(){gz.classList.add("bas");setTimeout(()=>gz.classList.remove("bas"),2400)}
function cevir(n){const y=document.createElement("div");y.className="yaprak kagit";const ic=document.createElement("div");ic.innerHTML=gz.innerHTML;ic.style.marginTop=-scrollY+"px";y.appendChild(ic);document.body.appendChild(y);bol=n;sayfa();scrollTo(0,0);bas();setTimeout(()=>y.remove(),1080)}
function haber(id){const h=V.haberler.find(x=>x.id==id);if(!h)return;
 const ilg=V.haberler.filter(x=>x.k==h.k&&x.id!=id).slice(0,3);
 hb.innerHTML=`<article class="kagit"><div class="hbas"><button class="geri">← Gazeteye dön</button><b>Noktiva</b><i class="iler"></i></div><span class="kt" style="margin-top:20px">${etiket(h)}</span><h1>${esc(h.b)}</h1><div class="spot">${esc(h.o)}</div><div class="kim"><span>Noktiva Haber Merkezi</span><span>${gun(h.z)} · ${saat(h.z)}</span></div>${img(h)}${h.f?`<figcaption>${esc(h.f.kunye)}</figcaption>`:""}${h.teyit?"":`<p class="uyari">Bu bilgi henüz tek kaynağa dayanıyor; doğrulanmış sayılmamalı.</p>`}<div class="metin">${h.p.map(t=>`<p>${esc(t)}</p>`).join("")}</div><div class="bitti">■ ■ ■</div>${ilg.length?`<aside class="ilgili"><h4>İLGİLİ HABERLER</h4>${ilg.map(j=>`<button data-h="${j.id}"><span>${esc(j.b)}</span></button>`).join("")}</aside>`:""}</article>`;
 hb.style.display="block";hb.scrollTop=0;hb.classList.remove("renk");document.body.classList.add("geride");document.body.style.overflow="hidden";
 hb.offsetWidth;hb.classList.add("ac");setTimeout(()=>hb.classList.add("renk"),750)}
function kapa(){hb.classList.remove("ac");document.body.classList.remove("geride");setTimeout(()=>{if(!hb.classList.contains("ac")){hb.style.display="none";hb.innerHTML="";document.body.style.overflow=""}},750)}
gz.onclick=e=>{const b=e.target.closest("[data-b]");if(b){if(+b.dataset.b!=bol)cevir(+b.dataset.b);return}const k=e.target.closest("[data-h]");if(k)haber(k.dataset.h)};
hb.onclick=e=>{if(e.target==hb||e.target.closest(".geri"))return kapa();const k=e.target.closest("[data-h]");if(k)haber(k.dataset.h)};
hb.onscroll=()=>{const b=hb.querySelector(".iler");if(b)b.style.width=100*hb.scrollTop/(hb.scrollHeight-hb.clientHeight)+"%"};
addEventListener("keydown",e=>{if(e.key=="Escape")kapa()});
async function cek(ilk){try{const r=await fetch("haber.json",{cache:"no-store"});const y=await r.json();const d=y.guncelleme!=V.guncelleme;V=y;if(ilk||(d&&!hb.classList.contains("ac"))){sayfa();if(ilk)bas()}}catch(e){if(ilk)sayfa()}}
cek(true);setInterval(()=>cek(false),300000);
