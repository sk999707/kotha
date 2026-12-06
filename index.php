<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>কথা</title>
<link rel="manifest" href="manifest.webmanifest">
<meta name="theme-color" content="#0e7c86">
<link rel="icon" href="icon-192.png">
<link rel="apple-touch-icon" href="icon-192.png">
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#eef2f4;--card:#fff;--tx:#12202b;--mut:#66788a;--pri:#0e7c86;--priTx:#fff;--in:#fff;--line:#d9e1e6}
@media(prefers-color-scheme:dark){:root{--bg:#0d1419;--card:#16202a;--tx:#e6edf2;--mut:#8aa0b2;--pri:#18a5b2;--priTx:#03181b;--in:#1d2a35;--line:#26343f}}
*{box-sizing:border-box}
html,body{height:100%;margin:0}
body{font:16px/1.5 "Hind Siliguri",system-ui,sans-serif;background:var(--bg);color:var(--tx)}
.view{display:none;height:100%;flex-direction:column;max-width:560px;margin:0 auto;background:var(--bg)}
.view.on{display:flex}
header{display:flex;align-items:center;gap:10px;padding:12px 14px;padding-top:max(12px,env(safe-area-inset-top));background:var(--card);border-bottom:1px solid var(--line)}
header h1{font-size:20px;margin:0;flex:1}
button{font:inherit;cursor:pointer;border:0;border-radius:10px;padding:10px 16px;background:var(--pri);color:var(--priTx);font-weight:600}
button.ghost{background:transparent;color:var(--mut);padding:8px 10px}
button:focus-visible,input:focus-visible{outline:2px solid var(--pri);outline-offset:2px}
input{font:inherit;width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:var(--card);color:var(--tx)}
#auth{justify-content:center;padding:24px}
#auth h1{font-size:34px;margin:0 0 4px}
#auth p{color:var(--mut);margin:0 0 20px}
#auth form{display:grid;gap:10px}
#err{color:#c0392b;min-height:22px;font-size:14px}
#sw{background:none;color:var(--pri);padding:6px 0;text-align:left}
#users,#msgs{flex:1;overflow-y:auto;padding:8px 0}
.u{display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid var(--line);cursor:pointer}
.av{width:42px;height:42px;border-radius:50%;background:var(--pri);color:var(--priTx);display:grid;place-items:center;font-weight:700}
.u small{color:var(--mut);display:block;line-height:1.2}
.empty{padding:32px 20px;color:var(--mut);text-align:center}
#msgs{display:flex;flex-direction:column;gap:6px;padding:12px}
.m{max-width:78%;padding:8px 12px;border-radius:16px;background:var(--in);border:1px solid var(--line);word-wrap:break-word;white-space:pre-wrap}
.m.me{align-self:flex-end;background:var(--pri);color:var(--priTx);border-color:transparent}
form.send{display:flex;gap:8px;padding:10px 12px;padding-bottom:max(10px,env(safe-area-inset-bottom));background:var(--card);border-top:1px solid var(--line)}
#callbox{position:fixed;inset:0;z-index:60;background:#000}
#incoming{position:fixed;inset:0;z-index:70;background:rgba(8,16,22,.92);display:grid;place-items:center;padding:24px}
#incoming[hidden],#callbox[hidden]{display:none}
.ic{text-align:center;color:#fff}
.ic .av{width:88px;height:88px;font-size:36px;margin:0 auto 14px}
.ic h2{margin:0 0 4px;font-size:26px}
.ic p{margin:0 0 28px;color:#a9bac6}
.ic .row{display:flex;gap:16px;justify-content:center}
.ic button{min-width:120px;padding:14px 18px}
.ic button.red{background:#d64545;color:#fff}
</style>
</head>
<body>

<section id="auth" class="view on">
  <h1>কথা</h1>
  <p>বন্ধুদের সাথে চ্যাট করুন।</p>
  <form id="authForm">
    <input id="name" placeholder="আপনার নাম" autocomplete="name" hidden>
    <input id="email" type="email" placeholder="ইমেইল" autocomplete="email" required>
    <input id="pass" type="password" placeholder="পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)" autocomplete="current-password" required>
    <div id="err"></div>
    <button id="go" type="submit">লগইন করুন</button>
    <button id="sw" type="button">নতুন অ্যাকাউন্ট খুলুন</button>
  </form>
</section>

<section id="list" class="view">
  <header><h1>কথা</h1><button class="ghost" id="notif" hidden aria-label="নোটিফিকেশন চালু করুন">🔔</button><button class="ghost" id="out">বের হন</button></header>
  <div id="users"></div>
</section>

<section id="chat" class="view">
  <header>
    <button class="ghost" id="back" aria-label="ফিরে যান">←</button>
    <div class="av" id="cav"></div>
    <h1 id="cname"></h1>
    <button class="ghost" id="vcall" aria-label="অডিও কল">📞</button>
    <button class="ghost" id="vvid" aria-label="ভিডিও কল">🎥</button>
  </header>
  <div id="msgs"></div>
  <form class="send" id="sendForm">
    <input id="text" placeholder="মেসেজ লিখুন" autocomplete="off">
    <button type="submit">পাঠান</button>
  </form>
</section>

<div id="incoming" hidden><div class="ic"><div class="av" id="iav"></div><h2 id="iname"></h2><p id="itype"></p><div class="row"><button id="decline" class="red">কেটে দিন</button><button id="accept">ধরুন</button></div></div></div>
<div id="callbox" hidden></div>
<script src="https://unpkg.com/@zegocloud/zego-uikit-prebuilt/zego-uikit-prebuilt.js"></script>
<script type="module">
import {initializeApp} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import {getAuth,createUserWithEmailAndPassword,signInWithEmailAndPassword,onAuthStateChanged,signOut,updateProfile} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import {getFirestore,collection,doc,setDoc,addDoc,deleteDoc,onSnapshot,query,orderBy,serverTimestamp} from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

const app = initializeApp({
  apiKey: "AIzaSyC0-npQqnZSJaE4N3zm7OS4PK54o-z9es8",
  authDomain: "kotha-f7df9.firebaseapp.com",
  projectId: "kotha-f7df9",
  storageBucket: "kotha-f7df9.firebasestorage.app",
  messagingSenderId: "3369531913",
  appId: "1:3369531913:web:db4447a8cede34bd2796d8"
});
const auth = getAuth(app), db = getFirestore(app);
const $ = id => document.getElementById(id);
let signup = false, unsubUsers = null, unsubMsgs = null, unsubCall = null, peer = null;

// ZegoCloud (টেস্টিংয়ের জন্য; আসল ব্যবহারে সিক্রেট সার্ভারে রাখতে হবে)
const ZEGO_APP_ID = 669332938;
const ZEGO_SECRET = "73e9fbddd895509aeaf852fbff5f457c";
let zp = null, inCall = false, curCall = null;

if ("serviceWorker" in navigator) navigator.serviceWorker.register("sw.js").catch(() => {});

function syncNotifBtn() { $("notif").hidden = !("Notification" in window) || Notification.permission !== "default"; }
$("notif").onclick = async () => { try { await Notification.requestPermission(); } catch (e) {} syncNotifBtn(); };
syncNotifBtn();

let ringTimer = null, actx = null;
function beep() {
  try {
    actx = actx || new (window.AudioContext || window.webkitAudioContext)();
    const o = actx.createOscillator(), g = actx.createGain();
    o.frequency.value = 660; o.connect(g); g.connect(actx.destination);
    g.gain.setValueAtTime(0.25, actx.currentTime);
    g.gain.exponentialRampToValueAtTime(0.001, actx.currentTime + 0.6);
    o.start(); o.stop(actx.currentTime + 0.6);
  } catch (e) {}
  try { navigator.vibrate && navigator.vibrate([400, 200, 400]); } catch (e) {}
}
function startRing(c) {
  stopRing();
  beep(); ringTimer = setInterval(beep, 2000);
  if (document.hidden && "Notification" in window && Notification.permission === "granted" && navigator.serviceWorker) {
    navigator.serviceWorker.ready.then(r => r.showNotification((c.fromName || "কেউ একজন") + (c.video ? " ভিডিও কল করছেন" : " অডিও কল করছেন"), {
      body: "ধরতে চাপুন", tag: "call", requireInteraction: true, renotify: true, vibrate: [300, 150, 300], icon: "icon-192.png"
    })).catch(() => {});
  }
}
function stopRing() {
  if (ringTimer) { clearInterval(ringTimer); ringTimer = null; }
  try { navigator.serviceWorker && navigator.serviceWorker.ready.then(r => r.getNotifications({tag: "call"}).then(ns => ns.forEach(n => n.close()))); } catch (e) {}
}

function joinCall(me, roomID, video) {
  inCall = true;
  const box = $("callbox");
  box.hidden = false;
  box.innerHTML = "";
  const token = ZegoUIKitPrebuilt.generateKitTokenForTest(ZEGO_APP_ID, ZEGO_SECRET, roomID, me.uid, me.displayName || "ব্যবহারকারী");
  zp = ZegoUIKitPrebuilt.create(token);
  zp.joinRoom({
    container: box,
    scenario: {mode: ZegoUIKitPrebuilt.OneONoneCall},
    turnOnMicrophoneWhenJoining: true,
    turnOnCameraWhenJoining: video,
    showMyCameraToggleButton: video,
    showScreenSharingButton: false,
    showPreJoinView: false,
    onLeaveRoom: endCall
  });
}

async function endCall() {
  if (zp) { try { zp.destroy(); } catch (e) {} zp = null; }
  $("callbox").hidden = true;
  $("callbox").innerHTML = "";
  inCall = false;
  if (curCall) {
    const id = curCall; curCall = null;
    try { await deleteDoc(doc(db, "calls", id)); } catch (e) {}
  }
}

async function startCall(me, other, video) {
  if (inCall) return;
  const roomID = [me.uid, other.id].sort().join("_");
  curCall = other.id;
  try {
    await setDoc(doc(db, "calls", other.id), {from: me.uid, fromName: me.displayName || "", roomID, video, ts: Date.now()});
  } catch (e) { curCall = null; alert("কল শুরু করা যায়নি।"); return; }
  joinCall(me, roomID, video);
}

function show(id){ document.querySelectorAll(".view").forEach(v => v.classList.toggle("on", v.id === id)); }

const ERR = {
  "auth/invalid-credential":"ইমেইল বা পাসওয়ার্ড ভুল।",
  "auth/email-already-in-use":"এই ইমেইল দিয়ে আগেই অ্যাকাউন্ট খোলা হয়েছে।",
  "auth/weak-password":"পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের দিন।",
  "auth/invalid-email":"ইমেইলটি সঠিক নয়।",
  "auth/network-request-failed":"ইন্টারনেট সংযোগ পরীক্ষা করুন।"
};

$("sw").onclick = () => {
  signup = !signup;
  $("name").hidden = !signup;
  $("name").required = signup;
  $("go").textContent = signup ? "অ্যাকাউন্ট খুলুন" : "লগইন করুন";
  $("sw").textContent = signup ? "আগে থেকেই অ্যাকাউন্ট আছে? লগইন করুন" : "নতুন অ্যাকাউন্ট খুলুন";
  $("err").textContent = "";
};

$("authForm").onsubmit = async e => {
  e.preventDefault();
  $("err").textContent = "";
  const email = $("email").value.trim(), pass = $("pass").value;
  try {
    if (signup) {
      const name = $("name").value.trim();
      const c = await createUserWithEmailAndPassword(auth, email, pass);
      await updateProfile(c.user, {displayName: name});
      await setDoc(doc(db, "users", c.user.uid), {name, email});
    } else {
      await signInWithEmailAndPassword(auth, email, pass);
    }
  } catch (x) {
    $("err").textContent = ERR[x.code] || ("সমস্যা হয়েছে: " + x.code);
  }
};

$("out").onclick = () => signOut(auth);

onAuthStateChanged(auth, user => {
  if (unsubUsers) unsubUsers();
  if (unsubMsgs) unsubMsgs();
  if (unsubCall) unsubCall();
  if (!user) { show("auth"); return; }
  show("list");
  unsubCall = onSnapshot(doc(db, "calls", user.uid), snap => {
    if (!snap.exists()) {
      $("incoming").hidden = true; stopRing();
      if (inCall && curCall === user.uid) endCall();
      return;
    }
    const c = snap.data();
    if (inCall || Date.now() - c.ts > 60000) return;
    $("iav").textContent = (c.fromName || "?")[0];
    $("iname").textContent = c.fromName || "কেউ একজন";
    $("itype").textContent = c.video ? "ভিডিও কল আসছে…" : "অডিও কল আসছে…";
    $("incoming").hidden = false;
    startRing(c);
    $("accept").onclick = () => { $("incoming").hidden = true; stopRing(); curCall = user.uid; joinCall(user, c.roomID, c.video); };
    $("decline").onclick = async () => { $("incoming").hidden = true; stopRing(); try { await deleteDoc(doc(db, "calls", user.uid)); } catch (e) {} };
  });
  unsubUsers = onSnapshot(collection(db, "users"), snap => {
    const box = $("users");
    box.innerHTML = "";
    const others = snap.docs.filter(d => d.id !== user.uid);
    if (!others.length) {
      box.innerHTML = '<div class="empty">এখনো কেউ নেই। বন্ধুকে এই ওয়েবসাইটে অ্যাকাউন্ট খুলতে বলুন।</div>';
      return;
    }
    others.forEach(d => {
      const u = d.data();
      const row = document.createElement("div");
      row.className = "u";
      row.innerHTML = '<div class="av"></div><div><strong></strong><small></small></div>';
      row.querySelector(".av").textContent = (u.name || "?")[0];
      row.querySelector("strong").textContent = u.name || "নামহীন";
      row.querySelector("small").textContent = u.email || "";
      row.onclick = () => openChat(user, {id: d.id, name: u.name || "নামহীন"});
      box.appendChild(row);
    });
  });
});

function openChat(me, other) {
  peer = other;
  $("cname").textContent = other.name;
  $("cav").textContent = other.name[0];
  $("msgs").innerHTML = "";
  show("chat");
  const chatId = [me.uid, other.id].sort().join("_");
  if (unsubMsgs) unsubMsgs();
  unsubMsgs = onSnapshot(query(collection(db, "chats", chatId, "messages"), orderBy("at")), snap => {
    const box = $("msgs");
    box.innerHTML = "";
    if (snap.empty) box.innerHTML = '<div class="empty">প্রথম মেসেজটা আপনিই পাঠান।</div>';
    snap.forEach(d => {
      const m = d.data();
      const el = document.createElement("div");
      el.className = "m" + (m.from === me.uid ? " me" : "");
      el.textContent = m.text;
      box.appendChild(el);
    });
    box.scrollTop = box.scrollHeight;
  });
  $("vcall").onclick = () => startCall(me, other, false);
  $("vvid").onclick = () => startCall(me, other, true);
  $("sendForm").onsubmit = async e => {
    e.preventDefault();
    const text = $("text").value.trim();
    if (!text) return;
    $("text").value = "";
    await addDoc(collection(db, "chats", chatId, "messages"), {text, from: me.uid, at: serverTimestamp()});
  };
}

$("back").onclick = () => { if (unsubMsgs) unsubMsgs(); show("list"); };

</script>
</body>
</html>
