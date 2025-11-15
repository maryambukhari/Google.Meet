<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>MeetX — Jitsi Embed</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <style>
      :root{
        /* 5-color palette */
        --bg:#0b1220;        /* deep navy background */
        --card:#111827;      /* slate card */
        --text:#e5e7eb;      /* light text */
        --primary:#0ea5e9;   /* sky blue */
        --accent:#f59e0b;    /* amber */
        --muted:#94a3b8;     /* slate-400 for subtle text */
        --radius:16px;
        --shadow:0 10px 30px rgba(0,0,0,0.35);
        --focus:0 0 0 3px rgba(14,165,233,.3);
      }

      *{box-sizing:border-box}
      html,body{height:100%}
      body{
        margin:0;
        background:var(--bg);
        color:var(--text);
        font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial, "Apple Color Emoji","Segoe UI Emoji";
        line-height:1.55;
      }

      .app{
        min-height:100%;
        display:flex;
        flex-direction:column;
      }

      header{
        position:sticky; top:0; z-index:10;
        backdrop-filter:saturate(140%) blur(6px);
        background:rgba(17,24,39,.6);
        border-bottom:1px solid rgba(255,255,255,.06);
      }
      .nav{
        max-width:1200px; margin:0 auto; padding:14px 20px;
        display:flex; align-items:center; justify-content:space-between;
      }
      .brand{
        display:flex; align-items:center; gap:10px; font-weight:700; letter-spacing:.3px;
      }
      .logo{
        width:28px; height:28px; border-radius:8px; background:var(--primary);
        box-shadow:0 6px 14px rgba(14,165,233,.35);
        position:relative; overflow:hidden;
      }
      .logo::after{
        content:""; position:absolute; inset:0; background:linear-gradient(180deg, rgba(255,255,255,.15), transparent);
      }
      .brand span{ color:var(--text) }

      .status{
        padding:6px 10px; border-radius:999px; font-size:12px; color:#0b1220; background:var(--accent);
        box-shadow:0 6px 14px rgba(245,158,11,.25);
      }

      main{
        max-width:1200px; margin:24px auto; padding:0 20px 24px;
        display:flex; flex-direction:column; gap:16px;
        width:100%;
      }

      .panel{
        background:var(--card); border:1px solid rgba(255,255,255,.06);
        border-radius:var(--radius); box-shadow:var(--shadow);
      }

      .controls{
        display:flex; flex-wrap:wrap; gap:12px; align-items:end; padding:16px;
      }
      .field{
        display:flex; flex-direction:column; gap:8px; min-width:220px; flex:1;
      }
      label{ font-size:13px; color:var(--muted) }
      input[type="text"]{
        background:rgba(255,255,255,.04); color:var(--text);
        border:1px solid rgba(255,255,255,.12);
        border-radius:12px; padding:10px 12px; outline:none;
        transition:border-color .2s, box-shadow .2s, transform .06s ease;
      }
      input[type="text"]:focus{ border-color:var(--primary); box-shadow:var(--focus) }

      .btn-row{
        display:flex; flex-wrap:wrap; gap:10px; align-items:center;
      }
      .btn{
        appearance:none; border:1px solid transparent; outline:none; cursor:pointer;
        border-radius:12px; padding:10px 14px; font-weight:600;
        color:#0b1220; background:var(--primary);
        box-shadow:0 8px 18px rgba(14,165,233,.25);
        transition:transform .06s ease, filter .2s ease, box-shadow .2s ease, background-color .2s;
      }
      .btn:hover{ filter:brightness(1.07) }
      .btn:active{ transform:translateY(1px) }
      .btn.alt{
        color:var(--text); background:transparent; border-color:rgba(255,255,255,.14);
        box-shadow:none;
      }
      .btn.warn{
        background:var(--accent); color:#0b1220; box-shadow:0 8px 18px rgba(245,158,11,.25);
      }
      .btn.ghost{
        background:rgba(255,255,255,.04); color:var(--text);
        border:1px solid rgba(255,255,255,.12);
      }

      .meeting{
        display:grid; grid-template-rows:auto 1fr; gap:0; min-height:60vh;
      }
      .meeting-toolbar{
        display:flex; flex-wrap:wrap; gap:8px; padding:12px 16px; align-items:center;
        border-bottom:1px solid rgba(255,255,255,.06);
        background:linear-gradient(0deg, rgba(255,255,255,.02), transparent);
      }

      .canvas{
        position:relative; min-height:58vh; height:58vh;
      }
      .jitsi-wrap{
        position:absolute; inset:0; border-radius:0 0 var(--radius) var(--radius); overflow:hidden;
      }
      .notice{
        font-size:13px; color:var(--muted);
      }
      .pill{
        display:inline-flex; align-items:center; gap:8px;
        border-radius:999px; padding:6px 10px; font-size:12px;
        background:rgba(255,255,255,.06); color:var(--text);
        border:1px solid rgba(255,255,255,.1);
      }

      footer{
        max-width:1200px; margin:0 auto 26px; padding:0 20px; color:var(--muted); font-size:13px;
      }

      /* small screens */
      @media (max-width:640px){
        .field{ min-width:100% }
        .canvas{ height:62vh; min-height:62vh }
      }
    </style>
  </head>
  <body>
    <div class="app">
      <header>
        <div class="nav">
          <div class="brand" aria-label="MeetX">
            <div class="logo" aria-hidden="true"></div>
            <span>MeetX</span>
          </div>
          <div id="status-badge" class="status" role="status" aria-live="polite">Ready</div>
        </div>
      </header>

      <main>
         Setup Panel 
        <section class="panel">
          <div class="controls">
            <div class="field">
              <label for="room">Meeting ID</label>
              <div style="display:flex; gap:8px;">
                <input id="room" type="text" placeholder="e.g. team-sync-123" inputmode="latin" autocomplete="off" />
                <button class="btn alt" id="gen">Generate</button>
              </div>
            </div>

            <div class="field">
              <label for="name">Your Name</label>
              <input id="name" type="text" placeholder="e.g. Ayesha Khan" autocomplete="name" />
            </div>

            <div class="field">
              <label for="subject">Meeting Title (optional)</label>
              <input id="subject" type="text" placeholder="e.g. Weekly Standup" />
            </div>

            <div class="btn-row">
              <button class="btn" id="start">Start / Join</button>
              <button class="btn ghost" id="open-tab" title="Open in new tab if embed is blocked">Open in new tab</button>
              <button class="btn alt" id="copy-link" title="Copy invite link">Copy Link</button>
            </div>

            <div class="notice" id="env-tip">
              Tip: Use latest Chrome or Edge. For best results open over HTTPS or localhost. Allow camera and microphone when prompted.
            </div>
          </div>
        </section>

         Meeting Area 
        <section class="panel meeting" aria-label="Meeting Area">
          <div class="meeting-toolbar">
            <span class="pill">Controls</span>
            <div class="btn-row" role="toolbar" aria-label="Meeting controls">
              <button class="btn ghost" id="mic">Mic</button>
              <button class="btn ghost" id="cam">Camera</button>
              <button class="btn ghost" id="share">Screen</button>
              <button class="btn ghost" id="tile">Tile View</button>
              <button class="btn ghost" id="set-subject">Set Title</button>
              <button class="btn warn"  id="hangup">End</button>
            </div>
          </div>
          <div class="canvas" aria-live="polite">
            <div id="jitsi-container" class="jitsi-wrap" aria-label="Jitsi meeting embed"></div>
          </div>
        </section>
      </main>

      <footer>
        If your browser shows “not fully supported,” click “Open in new tab.” Some in‑app browsers or HTTP pages may restrict camera/mic.
      </footer>
    </div>

     Official Jitsi External API 
    <script>
      // Utility: promisified loader for the Jitsi External API
      function loadJitsiAPI(src = "https://meet.jit.si/external_api.js"){
        return new Promise((resolve, reject) => {
          if (window.JitsiMeetExternalAPI) return resolve();
          const s = document.createElement("script");
          s.src = src; s.async = true; s.onload = () => resolve();
          s.onerror = () => reject(new Error("Failed to load Jitsi External API"));
          document.head.appendChild(s);
        });
      }

      // Simple helpers
      const $ = (sel) => document.querySelector(sel);
      const statusBadge = $("#status-badge");
      function setStatus(msg, color="var(--accent)"){
        statusBadge.textContent = msg;
        statusBadge.style.background = color;
      }
      function sanitizeRoom(input){
        return (input || "").toString()
          .trim()
          .toLowerCase()
          .replace(/[^a-z0-9-_.]/g,"-")
          .replace(/-{2,}/g,"-")
          .slice(0, 60) || `meetx-${crypto.getRandomValues(new Uint32Array(1))[0].toString(36)}`;
      }
      function randomRoom(){
        return `meetx-${Math.random().toString(36).slice(2, 8)}-${Date.now().toString(36).slice(-4)}`;
      }
      function inviteURL(room){
        return `https://meet.jit.si/${encodeURIComponent(room)}`;
      }

      // State
      let api = null;
      let currentRoom = "";
      let currentName = "";

      // Environment checks to reduce "unsupported" issues
      function environmentWarnings(){
        const tips = [];
        if (!window.isSecureContext && location.hostname !== "localhost") {
          tips.push("Not HTTPS — some browsers block camera/mic on HTTP.");
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia){
          tips.push("Media devices API not available. Update your browser.");
        }
        if (tips.length){
          $("#env-tip").textContent = "Note: " + tips.join(" ");
        }
      }
      environmentWarnings();

      // Create or join a meeting
      async function startMeeting(){
        const roomInput = $("#room");
        const nameInput = $("#name");
        const subjectInput = $("#subject");
        const container = $("#jitsi-container");

        const desiredRoom = sanitizeRoom(roomInput.value);
        const displayName = (nameInput.value || "").trim();
        const subject = (subjectInput.value || "").trim();

        if (!desiredRoom){
          setStatus("Enter a meeting ID", "#ef4444"); // red-500
          roomInput.focus();
          return;
        }

        try{
          setStatus("Loading API…", "var(--primary)");
          await loadJitsiAPI();

          // Clean up existing meeting if any
          if (api){
            try{ api.dispose(); }catch(e){}
            api = null;
          }
          container.innerHTML = ""; // ensure a clean embed surface

          currentRoom = desiredRoom;
          currentName = displayName;

          const domain = "meet.jit.si";
          const options = {
            roomName: currentRoom,
            parentNode: container,
            userInfo: displayName ? { displayName } : undefined,
            configOverwrite: {
              disableDeepLinking: true,
              doNotStoreRoom: true,
              prejoinConfig: { enabled: true },
            },
            interfaceConfigOverwrite: {
              DISABLE_JOIN_LEAVE_NOTIFICATIONS: false,
            }
          };

          api = new window.JitsiMeetExternalAPI(domain, options);

          // Ensure the iframe has correct permissions for camera/mic/screen
          try{
            const iframe = api.getIFrame?.() || container.querySelector("iframe");
            if (iframe){
              iframe.setAttribute("allow", [
                "camera; microphone; display-capture; autoplay; clipboard-write;",
                "fullscreen;"
              ].join(" "));
              iframe.setAttribute("referrerpolicy", "no-referrer-when-downgrade");
              iframe.style.border = "0";
            }
          }catch(e){/* no-op */}

          // Set subject if provided
          if (subject){
            api.executeCommand("subject", subject);
          }

          // Events
          api.addEventListener("videoConferenceJoined", () => {
            setStatus("In call", "#22c55e"); // green-500
          });
          api.addEventListener("readyToClose", () => {
            setStatus("Call ended", "#ef4444");
          });
          api.addEventListener("participantJoined", () => {
            setStatus("Participant joined", "var(--accent)");
          });
          api.addEventListener("participantLeft", () => {
            setStatus("Participant left", "var(--accent)");
          });

          setStatus("Connecting…", "var(--primary)");

        }catch(err){
          console.error("[MeetX] Error starting meeting:", err);
          setStatus("Embed blocked. Use 'Open in new tab'.", "#ef4444");
        }
      }

      // Control actions
      function toggleMic(){ api?.executeCommand("toggleAudio"); }
      function toggleCam(){ api?.executeCommand("toggleVideo"); }
      function toggleScreen(){ api?.executeCommand("toggleShareScreen"); }
      function toggleTile(){ api?.executeCommand("toggleTileView"); }
      function setMeetingSubject(){
        const subject = ($("#subject").value || "").trim();
        if (!subject){ return; }
        api?.executeCommand("subject", subject);
        setStatus("Title updated", "var(--accent)");
      }
      function hangup(){
        api?.executeCommand("hangup");
        setStatus("Call ended", "#ef4444");
      }

      // Invite helpers
      async function copyLink(){
        const room = sanitizeRoom($("#room").value || currentRoom);
        const url = inviteURL(room);
        try{
          await navigator.clipboard.writeText(url);
          setStatus("Invite link copied", "var(--accent)");
        }catch{
          setStatus("Copy failed", "#ef4444");
        }
      }
      function openInNewTab(){
        const room = sanitizeRoom($("#room").value || currentRoom || randomRoom());
        window.open(inviteURL(room), "_blank", "noopener,noreferrer");
      }

      // Wire up UI
      $("#gen")?.addEventListener("click", (e)=>{ e.preventDefault(); $("#room").value = randomRoom(); });
      $("#start")?.addEventListener("click", (e)=>{ e.preventDefault(); startMeeting(); });
      $("#open-tab")?.addEventListener("click", (e)=>{ e.preventDefault(); openInNewTab(); });
      $("#copy-link")?.addEventListener("click", (e)=>{ e.preventDefault(); copyLink(); });

      $("#mic")?.addEventListener("click", (e)=>{ e.preventDefault(); toggleMic(); });
      $("#cam")?.addEventListener("click", (e)=>{ e.preventDefault(); toggleCam(); });
      $("#share")?.addEventListener("click", (e)=>{ e.preventDefault(); toggleScreen(); });
      $("#tile")?.addEventListener("click", (e)=>{ e.preventDefault(); toggleTile(); });
      $("#set-subject")?.addEventListener("click", (e)=>{ e.preventDefault(); setMeetingSubject(); });
      $("#hangup")?.addEventListener("click", (e)=>{ e.preventDefault(); hangup(); });

      // Prefill with a random room for convenience
      if (!$("#room").value) $("#room").value = randomRoom();
    </script>
  </body>
</html>
