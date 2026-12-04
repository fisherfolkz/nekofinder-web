<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="theme-color" content="#f6f7f2">
  <title>{{ $appName }} — Butuan cat sightings</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <style>
    :root {
      color-scheme: light;
      --ink: #172521;
      --muted: #788681;
      --paper: #f6f7f2;
      --white: #fff;
      --line: #e4e9e2;
      --green: #237b60;
      --green-dark: #185b48;
      --mint: #d7eee3;
      --coral: #f0785d;
      --yellow: #f5c955;
      --blue: #a9d8e6;
      --shadow: 0 18px 56px rgba(32, 54, 46, .10);
    }
    * { box-sizing: border-box; }
    html { width: 100%; height: 100%; overflow: hidden; }
    body {
      width: 100%;
      height: 100vh;
      height: 100dvh;
      margin: 0;
      overflow: hidden;
      background-color: #e6eee8;
      background-image: radial-gradient(rgba(35,123,96,.12) .8px, transparent .8px);
      background-size: 15px 15px;
      color: var(--ink);
      font: 14px/1.45 "DM Sans", sans-serif;
      display: grid;
      place-items: center;
    }
    button, input, textarea, select { font: inherit; }
    button { color: inherit; cursor: pointer; }
    .app-shell {
      width: min(100%, 470px);
      height: min(940px, 100vh);
      height: min(940px, 100dvh);
      min-height: 0;
      max-height: 100dvh;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      position: relative;
      background: var(--paper);
      box-shadow: var(--shadow);
    }
    .topbar {
      flex: 0 0 auto;
      min-height: 72px;
      padding: max(13px, env(safe-area-inset-top)) 21px 12px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255,255,255,.92);
      border-bottom: 1px solid var(--line);
      z-index: 3;
    }
    .brand { display: flex; align-items: center; gap: 10px; }
    .brand-mark {
      width: 38px; height: 38px; border-radius: 12px;
      display: grid; place-items: center; background: var(--green); color: white;
      transform: rotate(-4deg);
    }
    .brand-mark svg { width: 22px; height: 22px; }
    .brand-name { font: 700 20px/1 "Space Grotesk", sans-serif; letter-spacing: 0; }
    .brand-sub { margin-top: 4px; color: var(--muted); font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
    .area-switch {
      border: 1px solid var(--line); background: white; border-radius: 20px;
      padding: 8px 11px; display: flex; align-items: center; gap: 6px;
      font-size: 11px; font-weight: 700;
    }
    .area-switch svg { width: 14px; height: 14px; color: var(--green); }
    .account-actions { display: flex; align-items: center; gap: 7px; }
    .sign-out-button { padding: 8px 10px; border: 1px solid var(--line); border-radius: 20px; background: white; color: var(--ink); font-size: 11px; font-weight: 700; }
    main { flex: 1 1 auto; min-height: 0; overflow-x: hidden; overflow-y: auto; overscroll-behavior: contain; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    main::-webkit-scrollbar { display: none; }
    .screen { display: none; padding: 20px 19px 30px; animation: appear .22s ease-out; }
    .screen.active { display: block; }
    @keyframes appear { from { opacity: .45; transform: translateY(5px); } to { opacity: 1; transform: none; } }
    .eyebrow { color: var(--green); font: 500 10px/1.2 "DM Mono", monospace; letter-spacing: .12em; text-transform: uppercase; }
    h1, h2, h3, p { margin-top: 0; }
    h1 { margin-bottom: 5px; font: 700 26px/1.1 "Space Grotesk", sans-serif; letter-spacing: 0; }
    h2 { margin-bottom: 4px; font: 700 19px/1.2 "Space Grotesk", sans-serif; letter-spacing: 0; }
    h3 { margin-bottom: 4px; font-size: 13px; }
    .subcopy { margin: 0; color: var(--muted); font-size: 12px; }
    .section-heading { display: flex; justify-content: space-between; align-items: end; margin: 3px 1px 14px; }
    .text-action { border: 0; background: none; padding: 4px 0; color: var(--green); font-size: 11px; font-weight: 700; }
    .map-card {
      height: 318px; margin-top: 18px; border-radius: 17px; overflow: hidden;
      position: relative; border: 1px solid #d5e0d7; background: #e6eee1;
      box-shadow: 0 5px 16px rgba(41,76,58,.07);
    }
    .map-art, .map-street-label, #dynamicPins, .map-current { display: none; }
    #leafletMap { position: absolute; inset: 0; width: 100%; height: 100%; }
    .map-topline { position: absolute; inset: 12px 12px auto; z-index: 650; display: flex; justify-content: space-between; align-items: start; pointer-events: none; }
    .map-topline > * { pointer-events: auto; }
    .leaflet-map { position: absolute; inset: 0; z-index: 1; background: #e9efe2; }
    .leaflet-container { color: var(--ink); font: 11px "DM Sans", sans-serif; }
    .leaflet-tile { filter: saturate(.82); }
    .leaflet-cat-marker { width: 38px; height: 38px; overflow: hidden; border: 3px solid white; border-radius: 50% 50% 50% 8px; background: var(--coral); box-shadow: 0 3px 8px #24372d42; transform: rotate(-45deg); }
    .leaflet-cat-marker img { width: 100%; height: 100%; object-fit: cover; transform: rotate(45deg) scale(1.3); }
    .leaflet-missing-marker { width: 38px; height: 38px; display: grid; place-items: center; border: 3px solid white; border-radius: 50% 50% 50% 8px; outline: 2px solid #b93636; outline-offset: 1px; background: #d94343; color: white; box-shadow: 0 3px 8px #24372d55; transform: rotate(-45deg); }
    .leaflet-missing-marker span { transform: rotate(45deg); font: 800 20px/1 "Space Grotesk", sans-serif; }
    .map-label, .map-count {
      display: flex; align-items: center; gap: 6px; border: 1px solid rgba(224,232,224,.9);
      background: rgba(255,255,255,.93); border-radius: 8px; padding: 7px 9px;
      box-shadow: 0 2px 6px #35543b12; font-size: 10px; font-weight: 700;
    }
    .live-dot { width: 7px; height: 7px; border-radius: 50%; background: #40a879; box-shadow: 0 0 0 3px #40a87920; }
    .map-count { color: var(--green-dark); font-family: "DM Mono", monospace; }
    .map-pin {
      position: absolute; width: 37px; height: 37px; display: grid; place-items: center;
      border: 3px solid white; border-radius: 50% 50% 50% 8px; transform: rotate(-45deg);
      background: var(--coral); box-shadow: 0 3px 8px #24372d42; padding: 0; overflow: hidden;
    }
    .map-pin img { width: 100%; height: 100%; object-fit: cover; transform: rotate(45deg) scale(1.35); }
    .map-pin.p1 { left: 21%; top: 37%; }
    .map-pin.p2 { left: 51%; top: 55%; background: var(--yellow); }
    .map-pin.p3 { left: 71%; top: 28%; background: var(--green); }
    .map-pin.p4 { left: 35%; top: 72%; background: #64a7ba; }
    .map-current { display: none; position: absolute; width: 12px; height: 12px; border-radius: 50%; left: 59%; top: 35%; background: #367cea; border: 3px solid white; box-shadow: 0 0 0 6px #367cea2b; }
    .map-street-label { position: absolute; color: #788a7b; font: 9px "DM Mono", monospace; opacity: .85; }
    .map-legend { position: absolute; left: 12px; bottom: 12px; z-index: 650; padding: 6px 8px; border: 1px solid #e1e8e2; border-radius: 7px; background: #ffffffed; color: #53675b; font-size: 9px; font-weight: 600; }
    .map-controls { position: absolute; right: 12px; bottom: 12px; z-index: 650; display: grid; justify-items: end; gap: 5px; }
    .map-control { width: 31px; height: 31px; border: 1px solid #e1e8e2; border-radius: 8px; background: white; display: grid; place-items: center; box-shadow: 0 2px 6px #35543b12; }
    .map-control svg { width: 14px; height: 14px; }
    .google-maps-link { display: flex; width: auto; min-height: 31px; align-items: center; gap: 5px; padding: 0 9px; color: var(--green-dark); text-decoration: none; font-size: 9px; font-weight: 800; }
    .map-share-control { position: absolute; top: 51px; left: 12px; z-index: 650; }
    .map-share-toggle { display: flex; align-items: center; gap: 6px; min-height: 30px; padding: 0 9px; border: 1px solid #e1e8e2; border-radius: 8px; background: #ffffffed; color: #53675b; font-size: 9px; font-weight: 800; box-shadow: 0 2px 6px #35543b12; }
    .map-share-toggle[aria-checked="true"] { border-color: #8ebba0; background: #ecf7ef; color: var(--green-dark); }
    .map-share-toggle svg { width: 13px; height: 13px; }
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 9px; margin: 14px 0 22px; }
    .stat { border-radius: 12px; background: white; border: 1px solid var(--line); padding: 12px 11px; }
    .stat-value { font: 700 19px/1 "Space Grotesk", sans-serif; }
    .stat-label { margin-top: 5px; color: var(--muted); font-size: 9px; font-weight: 600; }
    .sightings { display: grid; gap: 9px; }
    .missing-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; gap: 9px; }
    .missing-card { display: grid; grid-template-columns: 54px minmax(0, 1fr); gap: 7px; min-width: 0; padding: 8px; border: 1px solid #edc8bd; border-radius: 12px; background: #fffaf8; transition: border-color .15s, box-shadow .15s; }
    .missing-card[data-missing-open] { cursor: pointer; }
    .missing-card[data-missing-open]:hover, .missing-card[data-missing-open]:focus-visible { border-color: #da9c8b; box-shadow: 0 0 0 3px #f0785d18; outline: none; }
    .missing-card[data-status="found"] { border-color: #a9cdb1; background: #f7fbf6; }
    .missing-poster-banner { grid-column: 1 / -1; display: flex; justify-content: space-between; gap: 5px; margin: -8px -8px 0; padding: 5px 8px; border-radius: 11px 11px 0 0; background: #b93636; color: white; font: 700 8px/1.2 "DM Mono", monospace; letter-spacing: .08em; text-transform: uppercase; }
    .missing-card[data-status="found"] .missing-poster-banner { background: #34724d; }
    .missing-photo { width: 54px; height: 54px; border-radius: 7px; object-fit: cover; background: #f3e7e2; }
    .missing-poster-info { min-width: 0; }
    .missing-name { font-size: 12px; font-weight: 800; }
    .missing-detail { margin-top: 3px; color: #707d76; font-size: 9px; line-height: 1.35; overflow-wrap: anywhere; }
    .missing-actions { grid-column: 1 / -1; display: flex; flex-wrap: wrap; align-items: center; gap: 4px 8px; min-width: 0; }
    .missing-contact { display: inline-flex; min-height: 29px; align-items: center; gap: 4px; padding: 0 7px; border: 1px solid #bfd8c6; border-radius: 7px; background: #eff8f0; color: var(--green-dark); font-size: 9px; font-weight: 800; text-decoration: none; overflow-wrap: anywhere; }
    .missing-contact svg { width: 13px; height: 13px; }
    .missing-contact:hover, .missing-contact:focus-visible { background: #deefe2; outline: 2px solid #7eae89; outline-offset: 1px; }
    .missing-reward { display: inline-block; margin-top: 5px; padding: 3px 6px; border-radius: 5px; background: #fff0d0; color: #8d6816; font-size: 8px; font-weight: 700; overflow-wrap: anywhere; }
    .missing-found-badge { display: inline-block; margin: 0 0 5px; padding: 4px 7px; border-radius: 5px; background: #e2f1e4; color: #286243; font-size: 9px; font-weight: 800; }
    .missing-thread { grid-column: 1 / -1; min-width: 0; margin-top: 1px; padding-top: 7px; border-top: 1px solid #f0ddd7; }
    .missing-thread-head { display: flex; justify-content: space-between; gap: 8px; color: #727e77; font-size: 9px; }
    .missing-reply { display: grid; grid-template-columns: 34px minmax(0, 1fr); gap: 6px; align-items: center; margin-top: 6px; padding: 6px; border-radius: 7px; background: white; }
    .missing-reply-photo { width: 34px; height: 34px; border-radius: 6px; object-fit: cover; }
    .missing-reply-title { font-size: 9px; font-weight: 800; overflow-wrap: anywhere; }
    .missing-reply-copy { margin-top: 2px; color: #77847c; font-size: 8px; line-height: 1.35; overflow-wrap: anywhere; }
    .missing-confirm-match { grid-column: 1 / -1; justify-self: start; border: 0; padding: 4px 0 0; background: none; color: #286243; font-size: 9px; font-weight: 800; }
    .missing-confirm-match:focus-visible { outline: 2px solid #78b592; outline-offset: 2px; }
    .missing-reunited { color: #286243; font-weight: 800; }
    .reply-source-tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 4px; padding: 3px; margin: 11px 0; border-radius: 8px; background: #edf1ec; }
    .reply-source-tab { border: 0; border-radius: 6px; padding: 8px 4px; background: transparent; color: #77847c; font-size: 10px; font-weight: 800; }
    .reply-source-tab.active { background: white; color: var(--green-dark); box-shadow: 0 1px 3px #17252112; }
    .reply-preview { width: 100%; height: 120px; display: none; margin-top: 8px; border-radius: 9px; object-fit: cover; }
    .reply-preview.visible { display: block; }
    .reply-confirm { display: flex; align-items: start; gap: 7px; margin-top: 12px; color: #53675b; font-size: 10px; }
    .reply-confirm input { margin: 2px 0 0; accent-color: var(--green); }
    .sighting { display: grid; grid-template-columns: 58px minmax(0, 1fr) auto; gap: 11px; align-items: center; background: white; border: 1px solid var(--line); border-radius: 12px; padding: 9px; }
    .sighting img { width: 58px; height: 58px; border-radius: 9px; object-fit: cover; }
    .sighting-name { font-size: 12px; font-weight: 800; }
    .sighting-meta { margin-top: 3px; color: var(--muted); font-size: 10px; }
    .sighting-time { align-self: start; white-space: nowrap; color: #91a099; font: 9px "DM Mono", monospace; }
    .tag-row { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px; }
    .tag { padding: 3px 6px; border-radius: 5px; background: #eef5ef; color: #557062; font-size: 9px; font-weight: 700; }
    .tag.coral { background: #fff0eb; color: #be644b; }
    .bottom-nav {
      flex: 0 0 auto; display: grid; grid-template-columns: 1fr 1fr 1.15fr 1fr 1fr;
      align-items: end; min-height: 73px; padding: 7px 10px max(8px, env(safe-area-inset-bottom));
      background: rgba(255,255,255,.97); border-top: 1px solid var(--line); z-index: 4;
    }
    .nav-item { display: flex; align-items: center; flex-direction: column; gap: 3px; border: 0; background: none; color: #99a59f; font-size: 9px; font-weight: 700; padding: 2px; }
    .nav-item svg { width: 20px; height: 20px; stroke-width: 1.8; }
    .nav-item.active { color: var(--green); }
    .nav-item.upload { margin-top: -22px; gap: 2px; color: var(--green-dark); }
    .upload-orb { width: 51px; height: 51px; display: grid; place-items: center; background: var(--coral); color: white; border: 4px solid var(--paper); border-radius: 50%; box-shadow: 0 4px 9px #b85e4538; }
    .upload-orb svg { width: 22px; height: 22px; }
    .collection-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
    .collection-filters { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; margin: 12px 0 8px; }
    .collection-filters .filter-wide { grid-column: 1 / -1; }
    .filter-count { margin: 0 2px 10px; color: var(--muted); font: 9px "DM Mono", monospace; }
    .cat-card { overflow: hidden; border: 1px solid var(--line); border-radius: 13px; background: white; }
    .unlock-guide { margin: 15px 0 20px; padding: 13px; border: 1px solid #dce7dc; border-radius: 12px; background: #f0f6f0; }
    .unlock-guide-head { display: flex; justify-content: space-between; align-items: start; gap: 8px; margin-bottom: 10px; }
    .unlock-guide-title { margin: 0; font: 700 14px/1.2 "Space Grotesk", sans-serif; }
    .unlock-guide-copy { margin: 4px 0 0; color: var(--muted); font-size: 9px; line-height: 1.4; }
    .coat-family-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; }
    .coat-family { display: block; width: 100%; min-width: 0; padding: 8px; border: 1px solid #e1e9e1; border-radius: 8px; background: white; color: inherit; font: inherit; text-align: left; cursor: pointer; }
    .coat-family:hover { border-color: #9cbea7; background: #fbfdfb; }
    .coat-family:focus-visible { outline: 3px solid #78b592; outline-offset: 2px; }
    .coat-family strong { display: block; font-size: 10px; }
    .coat-family-detail { display: flex; align-items: center; gap: 7px; margin-top: 3px; }
    .coat-family-thumb { flex: 0 0 26px; width: 26px; height: 26px; border-radius: 5px; object-fit: cover; background: #e4ece4; }
    .coat-family .coat-family-description { display: -webkit-box; min-width: 0; margin: 0; overflow: hidden; color: #788681; font-size: 9px; line-height: 1.35; -webkit-box-orient: vertical; -webkit-line-clamp: 4; }
    .coat-family small { display: block; margin-top: 5px; color: var(--green-dark); font-size: 9px; font-weight: 800; }
    .coat-detail-dialog { width: min(390px, calc(100vw - 32px)); max-width: calc(100vw - 32px); max-height: min(86dvh, 720px); overflow-y: auto; padding: 0; border: 0; border-radius: 18px; background: var(--paper); color: var(--ink); box-shadow: var(--shadow); }
    .coat-detail-dialog::backdrop { background: #17252199; backdrop-filter: blur(2px); }
    .coat-detail-dialog[open] { animation: coat-detail-in .18s ease-out; }
    @keyframes coat-detail-in { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }
    .coat-detail-content { padding: 15px; }
    .coat-detail-header { display: flex; align-items: start; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
    .coat-detail-title { margin: 0; font: 700 20px/1.15 "Space Grotesk", sans-serif; }
    .coat-detail-rarity { margin: 4px 0 0; color: var(--green-dark); font-size: 10px; font-weight: 800; }
    .coat-detail-close { flex: 0 0 auto; width: 32px; height: 32px; border: 0; border-radius: 50%; background: #e8eee8; font-size: 19px; line-height: 1; }
    .coat-detail-close:focus-visible { outline: 3px solid #78b592; outline-offset: 2px; }
    .coat-detail-image { display: block; width: 100%; height: 210px; border-radius: 12px; object-fit: cover; background: #e4ece4; }
    .coat-detail-description { margin: 11px 1px 0; color: #52635a; font-size: 11px; line-height: 1.5; }
    .coat-detail-fact { margin: 12px 0 0; padding: 11px; border: 1px solid #dce7dc; border-radius: 10px; background: white; }
    .coat-detail-fact strong { display: block; color: var(--green-dark); font-size: 11px; }
    .coat-detail-fact p { margin: 4px 0 0; color: #52635a; font-size: 10px; line-height: 1.45; }
    .coat-detail-source { margin: 11px 1px 0; color: var(--muted); font-size: 9px; line-height: 1.5; }
    .coat-detail-source a { color: var(--green); font-weight: 700; }
    .coat-color-guide { margin-top: 8px; padding: 8px; border: 1px solid #e1e9e1; border-radius: 8px; background: white; }
    .coat-color-guide strong { display: block; font-size: 10px; }
    .coat-color-guide span { display: block; margin-top: 3px; color: #788681; font-size: 9px; line-height: 1.4; }
    .coat-source { margin: 9px 0 0; padding-top: 8px; border-top: 1px solid #dce7dc; color: #53675b; font-size: 9px; line-height: 1.45; }
    .coat-source a { color: var(--green); font-weight: 700; }
    .cat-photo { width: 100%; height: 134px; object-fit: cover; display: block; background: #e4ece4; }
    .cat-info { padding: 10px; }
    .cat-location { display: flex; align-items: center; gap: 3px; margin: 5px 0 8px; color: var(--muted); font-size: 9px; }
    .cat-location svg { width: 12px; height: 12px; }
    .rating-line { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #edf0ec; padding-top: 7px; color: #6b7972; font-size: 9px; }
    .rating { color: var(--green-dark); font-weight: 800; }
    .tag.rarity-tag { background: #f0eef8; color: #685790; }
    .field-hint { grid-column: 1 / -1; margin: 0; color: #8b9790; font-size: 9px; line-height: 1.4; }
    .empty-state { text-align: center; padding: 40px 18px; color: var(--muted); background: white; border: 1px dashed #cbd9ce; border-radius: 12px; grid-column: 1/-1; }
    .leader-card { background: var(--green-dark); color: white; padding: 17px; border-radius: 14px; margin: 17px 0 21px; position: relative; overflow: hidden; }
    .leader-card:after { content: ""; position: absolute; right: -15px; top: -39px; width: 139px; height: 139px; border: 1px solid #ffffff25; border-radius: 50%; box-shadow: 0 0 0 17px #ffffff0a, 0 0 0 34px #ffffff08; }
    .leader-card .eyebrow { color: #b7dfc7; }
    .rank-line { display: flex; align-items: end; justify-content: space-between; position: relative; z-index: 1; margin-top: 14px; }
    .rank-number { font: 700 32px/1 "Space Grotesk", sans-serif; }
    .rank-caption { color: #c9ded1; font-size: 10px; }
    .rank-medal { width: 43px; height: 43px; display: grid; place-items: center; background: #ffffff1a; border-radius: 50%; font-size: 22px; }
    .leader-list { display: grid; gap: 8px; }
    .leader-row { display: grid; grid-template-columns: 25px 38px 1fr auto; gap: 9px; align-items: center; padding: 9px 10px; background: white; border: 1px solid var(--line); border-radius: 11px; }
    .leader-row.you { border-color: #86c3a1; background: #f0f8f2; }
    .leader-place { color: #8b9992; font: 11px "DM Mono", monospace; }
    .avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; background: var(--mint); }
    .leader-name { font-size: 11px; font-weight: 800; }
    .leader-title { color: var(--muted); font-size: 9px; }
    .leader-xp { color: var(--green-dark); font: 700 10px "DM Mono", monospace; }
    .quest-list { display: grid; gap: 9px; }
    .quest-list[hidden], .achievement-list[hidden] { display: none; }
    .quest-tabs { display: grid; grid-template-columns: repeat(4, 1fr); gap: 3px; padding: 3px; margin: 13px 0 11px; border: 1px solid var(--line); border-radius: 9px; background: #edf1ec; }
    .quest-tab { min-width: 0; border: 0; border-radius: 6px; padding: 8px 3px; background: transparent; color: #788681; font-size: 10px; font-weight: 800; }
    .quest-tab.active { background: white; color: var(--green-dark); box-shadow: 0 1px 3px #17252112; }
    .quest-progress { height: 5px; margin-top: 7px; overflow: hidden; border-radius: 8px; background: #edf1ec; }
    .quest-progress > span { display: block; height: 100%; border-radius: inherit; background: #76b58b; transition: width .25s ease; }
    .quest-progress-copy { margin-top: 4px; color: #89968e; font: 9px "DM Mono", monospace; }
    .quest-note { margin: 0 2px 10px; color: var(--muted); font-size: 10px; }
    .achievement-progress { height: 4px; margin-top: 6px; overflow: hidden; border-radius: 8px; background: #e8eee8; }
    .achievement-progress > span { display: block; height: 100%; border-radius: inherit; background: #75b58c; }
    .quest { display: grid; grid-template-columns: 35px 1fr auto; align-items: center; gap: 10px; background: white; border: 1px solid var(--line); border-radius: 12px; padding: 11px; }
    .quest-icon { width: 35px; height: 35px; display: grid; place-items: center; border-radius: 10px; background: #fff4d6; color: #9c7017; }
    .quest-icon svg { width: 17px; height: 17px; }
    .quest-title { font-size: 11px; font-weight: 800; }
    .quest-desc { margin-top: 2px; color: var(--muted); font-size: 9px; }
    .quest-reward { color: var(--green); font: 700 10px "DM Mono", monospace; white-space: nowrap; }
    .profile-head { display: flex; align-items: center; gap: 13px; margin: 18px 0 16px; }
    .profile-photo-wrap { flex: 0 0 auto; position: relative; }
    .profile-avatar { width: 66px; height: 66px; border-radius: 18px; object-fit: cover; border: 3px solid white; box-shadow: 0 2px 7px #263b2b1c; }
    .profile-photo-button { position: absolute; right: -5px; bottom: -5px; width: 25px; height: 25px; display: grid; place-items: center; border: 2px solid white; border-radius: 50%; background: var(--green); color: white; cursor: pointer; }
    .profile-photo-button svg { width: 12px; height: 12px; }
    .profile-photo-input { display: none; }
    .profile-name { font: 700 20px/1.1 "Space Grotesk", sans-serif; }
    .moniker { color: #a95d43; font-size: 11px; font-weight: 700; margin-top: 4px; }
    .profile-location { display: flex; align-items: center; gap: 5px; margin-top: 5px; color: var(--muted); font: 9px "DM Mono", monospace; }
    .profile-location svg { width: 12px; height: 12px; color: var(--green); }
    .collection-breakdown { margin: 3px 0 22px; }
    .breakdown-chart { display: grid; grid-template-columns: 116px 1fr; gap: 15px; align-items: center; padding: 14px; border: 1px solid var(--line); border-radius: 12px; background: white; }
    .pie-chart { width: 112px; aspect-ratio: 1; position: relative; display: grid; place-items: center; border-radius: 50%; background: conic-gradient(#e9eee9 0 100%); }
    .pie-chart:after { content: ""; position: absolute; width: 47%; aspect-ratio: 1; border-radius: 50%; background: white; }
    .pie-total { position: relative; z-index: 1; text-align: center; font: 700 17px/1 "Space Grotesk", sans-serif; }
    .pie-total small { display: block; margin-top: 4px; color: var(--muted); font: 8px "DM Mono", monospace; text-transform: uppercase; }
    .chart-legend { display: grid; gap: 9px; }
    .chart-legend-row { display: grid; grid-template-columns: 8px 1fr auto; gap: 7px; align-items: center; color: #617068; font-size: 10px; }
    .chart-swatch { width: 8px; height: 8px; border-radius: 2px; }
    .chart-legend-row strong { color: var(--ink); font: 700 10px "DM Mono", monospace; }
    .breakdown-note { margin: -8px 1px 10px; color: var(--muted); font-size: 10px; }
    .breakdown-note a { color: var(--green); font-weight: 700; }
    .field-guide-colors { margin-top: 10px; padding: 11px; border: 1px solid var(--line); border-radius: 12px; background: white; }
    .field-guide-colors h3 { margin-bottom: 8px; }
    .field-guide-color-list { display: flex; flex-wrap: wrap; gap: 5px; }
    .field-guide-color { padding: 4px 7px; border: 1px solid #e5ebe5; border-radius: 7px; color: #617068; font-size: 9px; }
    .field-guide-color strong { margin-left: 3px; color: var(--green-dark); }
    .coin-panel { display: flex; justify-content: space-between; align-items: center; margin: 2px 0 19px; padding: 13px 14px; border: 1px solid #eadcae; border-radius: 11px; background: #fff8df; }
    .coin-title { font-size: 11px; font-weight: 800; }
    .coin-copy { margin-top: 2px; color: #887a4d; font-size: 9px; }
    .coin-balance { display: flex; align-items: center; gap: 5px; color: #80600e; font: 700 18px "Space Grotesk", sans-serif; }
    .collectible-display { margin: 0 0 24px; }
    .collectible-shelf { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; min-height: 88px; padding: 8px; border-radius: 12px; }
    .collectible-shelf.has-collectibles { border: 1px solid #c9ab82; border-bottom: 8px solid #8e6744; background: linear-gradient(145deg, #f1e3cc, #dfc5a1); box-shadow: 0 3px 0 #755133; }
    .shelf-slot { min-width: 0; min-height: 70px; display: grid; align-content: center; justify-items: center; gap: 3px; padding: 7px 5px; border: 1px dashed #d8ded5; border-radius: 9px; background: #fffefa; text-align: center; }
    .shelf-slot.filled { border-style: solid; border-color: #e8e0d1; background: #fffdf7; box-shadow: 0 2px 5px #5b442219; }
    .shelf-icon { font-size: 22px; line-height: 1; }
    .shelf-slot strong { color: #405649; font-size: 9px; }
    .shelf-slot small { max-width: 100%; color: #7a8279; font-size: 8px; line-height: 1.25; overflow-wrap: anywhere; }
    .shelf-caption { margin: 9px 2px 0; color: var(--muted); font-size: 10px; }
    .shop-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .shop-item { display: grid; grid-template-columns: 34px 1fr; gap: 8px; align-items: center; padding: 9px; border: 1px solid var(--line); border-radius: 10px; background: white; }
    .shop-icon { width: 34px; height: 34px; display: grid; place-items: center; border-radius: 9px; background: #f3efe3; font-size: 19px; }
    .shop-name { font-size: 9px; font-weight: 800; }
    .shop-cost { margin-top: 2px; color: #8d6a11; font: 700 9px "DM Mono", monospace; }
    .shop-buy { grid-column: 1 / -1; width: 100%; padding: 6px; border: 0; border-radius: 6px; background: var(--green); color: white; font-size: 9px; font-weight: 800; }
    .shop-buy:disabled { background: #edf0ec; color: #8d9991; cursor: not-allowed; }
    .registered-lock { color: #92a098; font: 9px "DM Mono", monospace; }
    .profile-setup-card { margin: 0 0 16px; padding: 15px; border: 1px solid #dfe8df; border-radius: 13px; background: #f0f7f1; }
    .profile-setup-card[hidden] { display: none; }
    .setup-card { width: 100%; }
    .setup-photo { display: flex; align-items: center; gap: 11px; margin-top: 14px; }
    .setup-photo img { width: 52px; height: 52px; border-radius: 14px; object-fit: cover; background: var(--mint); }
    .setup-photo label { color: var(--green); font-size: 10px; font-weight: 800; cursor: pointer; }
    .setup-photo input { display: none; }
    .setup-note { margin: 12px 0 0; color: var(--muted); font-size: 9px; }
    .level-panel { background: white; border: 1px solid var(--line); border-radius: 13px; padding: 15px; }
    .level-top { display: flex; justify-content: space-between; align-items: center; }
    .level-badge { background: #fff1d1; color: #916b16; border-radius: 7px; padding: 5px 8px; font: 700 10px "DM Mono", monospace; }
    .xp-copy { color: var(--muted); font-size: 10px; }
    .xp-track { margin-top: 12px; height: 8px; border-radius: 10px; background: #ebf0eb; overflow: hidden; }
    .xp-fill { height: 100%; border-radius: inherit; background: linear-gradient(90deg, #51a67d, #a4ca6b); transition: width .3s ease; }
    .level-foot { display: flex; justify-content: space-between; margin-top: 6px; color: #84928a; font: 9px "DM Mono", monospace; }
    .level-catalog { margin-top: 12px; padding-top: 10px; border-top: 1px solid var(--line); }
    .level-catalog summary { color: var(--green-dark); font-size: 10px; font-weight: 800; cursor: pointer; }
    .level-catalog-list { display: grid; gap: 11px; margin-top: 10px; }
    .level-catalog-group { display: grid; gap: 4px; }
    .level-catalog-heading { margin: 0 0 2px; color: var(--green-dark); font: 700 10px "Space Grotesk", sans-serif; }
    .level-entry { display: grid; grid-template-columns: 58px minmax(0, 1fr) auto; gap: 6px; align-items: baseline; padding: 4px 5px; border-radius: 5px; color: #68766f; font-size: 9px; }
    .level-entry.reached { background: #f0f7f1; color: var(--green-dark); }
    .level-entry.current { outline: 1px solid #a9cdb1; font-weight: 800; }
    .level-entry-number, .level-entry-xp { font: 9px "DM Mono", monospace; white-space: nowrap; }
    .level-entry-name { min-width: 0; }
    .level-entry[data-level="100"] .level-entry-name { font-weight: 900; }
    .profile-stats { display: grid; grid-template-columns: repeat(3, 1fr); margin: 13px 0 22px; background: white; border: 1px solid var(--line); border-radius: 12px; }
    .profile-stat { text-align: center; padding: 12px 4px; }
    .profile-stat + .profile-stat { border-left: 1px solid var(--line); }
    .profile-stat strong { display: block; font: 700 17px "Space Grotesk", sans-serif; }
    .profile-stat span { color: var(--muted); font-size: 9px; }
    .achievement-list { display: grid; gap: 8px; margin-top: 10px; }
    .achievement { display: flex; align-items: center; gap: 10px; background: white; border: 1px solid var(--line); border-radius: 10px; padding: 10px; }
    .achievement-icon { width: 33px; height: 33px; display: grid; place-items: center; border-radius: 9px; background: #e4f2e7; font-size: 16px; }
    .achievement.locked { opacity: .53; filter: grayscale(1); }
    .achievement strong { display: block; font-size: 10px; }
    .achievement small { color: var(--muted); font-size: 9px; }
    .activity-panel { margin: 0 0 22px; padding: 14px; border: 1px solid var(--line); border-radius: 13px; background: #fff; }
    .activity-panel-heading { display: flex; justify-content: space-between; align-items: start; gap: 10px; }
    .activity-panel-heading h2 { margin: 4px 0 0; }
    .activity-panel-copy { margin: 5px 0 0; color: var(--muted); font-size: 10px; }
    .activity-list { display: grid; gap: 8px; margin-top: 12px; }
    .activity-item { display: grid; grid-template-columns: 32px minmax(0, 1fr); gap: 9px; padding: 10px; border: 1px solid var(--line); border-radius: 10px; background: white; }
    .activity-icon { width: 32px; height: 32px; display: grid; place-items: center; border-radius: 9px; background: #eef5ef; font-size: 15px; }
    .activity-title { font-size: 10px; font-weight: 800; }
    .activity-detail { margin-top: 3px; color: #64736a; font-size: 9px; line-height: 1.4; overflow-wrap: anywhere; }
    .activity-meta { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 4px 8px; margin-top: 6px; color: #8b9790; font: 8px "DM Mono", monospace; }
    .activity-reward { color: var(--green-dark); font-weight: 700; }
    .activity-more { width: 100%; display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 9px 10px; border: 1px solid #dce8dd; border-radius: 9px; background: #f0f7f1; color: var(--green-dark); font-size: 10px; font-weight: 800; }
    .activity-more span { color: var(--muted); font-size: 9px; font-weight: 600; }
    .profile-footer { margin-top: 20px; color: #4e5e56; text-align: center; font: 9px/1.45 "DM Mono", monospace; letter-spacing: .04em; }
    .profile-footer p { margin: 3px 0 0; }
    .profile-data-note { margin: 8px 0 0; color: #788681; font-size: 9px; text-align: center; }
    .field-hint a { color: var(--green); font-weight: 700; }
    .modal-backdrop { display: none; position: absolute; inset: 0; z-index: 10; background: #17252178; align-items: end; justify-content: center; }
    .modal-backdrop.open { display: flex; }
    .sheet { width: 100%; max-height: 91%; overflow-y: auto; border-radius: 20px 20px 0 0; background: var(--paper); padding: 10px 19px max(22px, env(safe-area-inset-bottom)); animation: sheet-in .2s ease-out; }
    @keyframes sheet-in { from { transform: translateY(30px); opacity: .5; } to { transform: none; opacity: 1; } }
    .sheet-handle { width: 37px; height: 4px; background: #d3ddd4; border-radius: 9px; margin: 0 auto 15px; }
    .sheet-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px; }
    .close-sheet { border: 0; background: #e8eee8; width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center; }
    .close-sheet svg { width: 15px; height: 15px; }
    .photo-picker { width: 100%; height: 174px; border: 1.5px dashed #a9c5b2; border-radius: 13px; background: #ecf4ed; display: grid; place-items: center; position: relative; overflow: hidden; color: var(--green); }
    .photo-picker input { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .photo-picker img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: none; }
    .photo-empty { text-align: center; }
    .photo-empty svg { display: block; width: 27px; height: 27px; margin: 0 auto 6px; }
    .photo-empty strong { display: block; color: var(--ink); font-size: 11px; }
    .photo-empty small { color: var(--muted); font-size: 9px; }
    .field-label { display: block; margin: 13px 0 5px; color: #586860; font-size: 10px; font-weight: 800; }
    .field { width: 100%; height: 39px; border: 1px solid #dce5dc; background: white; border-radius: 8px; padding: 0 10px; color: var(--ink); outline: none; font-size: 11px; }
    .field:focus { border-color: #75ad8e; box-shadow: 0 0 0 3px #78b59220; }
    select.field { appearance: auto; }
    textarea.field { height: 61px; padding: 9px 10px; resize: vertical; }
    .gps-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; background: white; border: 1px solid var(--line); border-radius: 9px; padding: 9px 10px; }
    .gps-actions { display: flex; flex: 0 0 auto; gap: 5px; }
    .gps-copy { min-width: 0; flex: 1; }
    .gps-title { font-size: 10px; font-weight: 800; }
    .gps-status { color: #586860; font: 9px/1.5 "DM Mono", monospace; overflow-wrap: anywhere; }
    .pin-button { flex: 0 0 auto; display: flex; align-items: center; gap: 5px; padding: 7px 9px; border: 0; border-radius: 7px; background: var(--mint); color: var(--green-dark); font-size: 9px; font-weight: 800; }
    .pin-button svg { width: 13px; height: 13px; }
    .pin-button.secondary { background: #f0f3ef; color: #52665a; }
    .pin-picker { height: 145px; margin-top: 8px; overflow: hidden; position: relative; border: 1px solid #d5e0d7; border-radius: 10px; background: #e7efe2; cursor: crosshair; }
    .pin-picker[hidden] { display: none; }
    .pin-picker svg { width: 100%; height: 100%; }
    .pin-picker-marker { position: absolute; width: 23px; height: 23px; transform: translate(-50%,-100%); border: 2px solid white; border-radius: 50% 50% 50% 5px; background: var(--coral); box-shadow: 0 2px 6px #263b2b55; pointer-events: none; }
    .pin-picker-marker:after { content: ""; position: absolute; inset: 5px; border-radius: 50%; background: white; }
    .pin-picker-hint { position: absolute; left: 8px; top: 8px; padding: 5px 7px; border-radius: 6px; background: #ffffffeb; color: #52665a; font-size: 9px; font-weight: 700; pointer-events: none; }
    .rating-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 9px; }
    .star-rating { position: relative; display: flex; width: min(100%, 150px); height: 34px; align-items: center; }
    .star-display { display: flex; gap: 3px; font-size: 26px; line-height: 1; }
    .star-display span { color: transparent; background: linear-gradient(90deg, var(--green) var(--star-fill), #b8c2c9 var(--star-fill)); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .star-range { position: absolute; inset: 0; width: 100%; height: 100%; margin: 0; opacity: 0; cursor: pointer; }
    .star-rating:focus-within .star-display { border-radius: 4px; outline: 2px solid #75ad8e; outline-offset: 3px; }
    .submit-button { width: 100%; margin-top: 16px; min-height: 45px; border: 0; border-radius: 9px; background: var(--green); color: white; font-size: 12px; font-weight: 800; }
    .submit-button:disabled { opacity: .45; cursor: not-allowed; }
    .notice { position: absolute; z-index: 15; left: 50%; bottom: 88px; transform: translate(-50%, 10px); opacity: 0; pointer-events: none; padding: 10px 13px; background: var(--ink); color: white; border-radius: 9px; font-size: 10px; font-weight: 700; white-space: nowrap; transition: .2s; }
    .notice.show { opacity: 1; transform: translate(-50%, 0); }
    .subtle-line { display: flex; align-items: center; gap: 8px; margin: 14px 0 10px; color: #89968e; font: 9px "DM Mono", monospace; }
    .subtle-line:after { content: ""; height: 1px; background: var(--line); flex: 1; }
    @media (min-width: 600px) {
      .app-shell { height: min(900px, calc(100dvh - 44px)); min-height: 0; max-height: calc(100dvh - 44px); border: 5px solid white; border-radius: 29px; }
      .topbar { border-radius: 23px 23px 0 0; }
      .bottom-nav { border-radius: 0 0 23px 23px; }
      .map-card { height: 334px; }
    }
    @media (max-width: 380px) {
      .screen { padding-right: 14px; padding-left: 14px; }
      .activity-panel { padding: 11px; }
      .collectible-shelf { gap: 5px; padding: 6px; }
      .shelf-slot { padding-right: 3px; padding-left: 3px; }
    }
    @media (max-height: 720px) {
      .topbar { min-height: 63px; }
      .map-card { height: 270px; }
      .screen { padding-top: 15px; }
    }
  </style>
</head>
<body>
  <div class="app-shell">
    <header class="topbar">
      <div class="brand">
        <div class="brand-mark" style="background:linear-gradient(135deg,#1d6b53 0%,#2b8a6b 55%,#e06c4f 100%);box-shadow:0 6px 16px rgba(29,107,83,.28)"><svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 4C11.2 4 7.5 7.4 7.5 12.1c0 5.3 6.2 12.4 7.9 14.3.3.3.9.3 1.2 0 1.7-1.9 7.9-9 7.9-14.3C24.5 7.4 20.8 4 16 4Z" fill="rgba(255,255,255,0.18)" stroke="#fff" stroke-width="1.8"/><path d="M10.5 11.2 11.4 7.5l3 2.1a5.2 5.2 0 0 1 3.2 0l3-2.1.9 3.7a5.3 5.3 0 0 1-11 0Z" fill="#fff"/><circle cx="14" cy="12.2" r="1" fill="#1d6b53"/><circle cx="18" cy="12.2" r="1" fill="#1d6b53"/><path d="M15 14.2c.6.6 1.4.6 2 0" stroke="#1d6b53" stroke-width="1.3" stroke-linecap="round"/><circle cx="24.5" cy="7.5" r="2.2" fill="#ffd166"/></svg></div>
        <div><div class="brand-name" style="letter-spacing:.04em;font-weight:800">NEKOFINDER</div><div class="brand-sub">your neighborhood cats</div></div>
      </div>
      <div class="account-actions">
        <div class="area-switch" aria-live="polite"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span id="locationLabel">Locating…</span></div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="sign-out-button" type="submit">Log out</button>
        </form>
      </div>
    </header>
    <main id="mainContent">
      <section class="screen active" id="screen-map" aria-label="Map">
        <div class="eyebrow">Tuesday, neighborhood watch</div>
        <div class="section-heading" style="margin-top:5px;margin-bottom:0"><div><h1>Cat spots near you</h1><p class="subcopy">The locals are out and about.</p></div></div>
        <div class="map-card" id="homeMap">
          <div id="leafletMap" aria-label="Street map centered on your current location"></div>
          <svg class="map-art" viewBox="0 0 440 330" preserveAspectRatio="none" aria-label="Illustrated map of Butuan City">
            <rect width="440" height="330" fill="#e9efe2"/>
            <path d="M0 48 95 36l46 17 74-23 74 17 68-16 83 21v53l-72 14-57-15-72 21-69-16-67 22-103-17Z" fill="#d5e8cf"/>
            <path d="M0 241 74 218l69 21 50-16 88 25 76-20 83 17v85H0Z" fill="#d9e8d0"/>
            <path d="M-24 191c81-31 125 15 195-7 69-22 115-19 154-54s90-23 144-42" fill="none" stroke="#9fd6dc" stroke-width="25" opacity=".8"/>
            <path d="M-24 191c81-31 125 15 195-7 69-22 115-19 154-54s90-23 144-42" fill="none" stroke="#bde5e5" stroke-width="3"/>
            <g fill="none" stroke="#fffdf5" stroke-width="7" stroke-linecap="round">
              <path d="M-15 80 466 281"/><path d="M17 329 325-15"/><path d="M-10 280 450 100"/><path d="M94-10 203 344"/><path d="M358-10 270 344"/><path d="M-5 138 444 169"/>
            </g>
            <g fill="none" stroke="#d7cdb5" stroke-width="1.2" stroke-linecap="round">
              <path d="M-15 80 466 281"/><path d="M17 329 325-15"/><path d="M-10 280 450 100"/><path d="M94-10 203 344"/><path d="M358-10 270 344"/><path d="M-5 138 444 169"/>
            </g>
            <g fill="#d3e2ca"><rect x="26" y="91" width="40" height="20" rx="4"/><rect x="153" y="79" width="55" height="22" rx="4"/><rect x="324" y="206" width="57" height="20" rx="4"/><rect x="299" y="60" width="31" height="24" rx="4"/><rect x="62" y="246" width="55" height="18" rx="4"/></g>
          </svg>
          <span class="map-street-label" style="left:10%;top:51%;transform:rotate(-20deg)">Agusan River</span>
          <span class="map-street-label" style="left:60%;top:74%;transform:rotate(22deg)">J.C. Aquino Ave</span>
          <span class="map-street-label" style="left:43%;top:19%;transform:rotate(-8deg)">Montilla Blvd</span>
          <span class="map-street-label" style="left:71%;top:49%">Guingona Park</span>
          <div class="map-topline"><div class="map-label"><span class="live-dot"></span> BUTUAN CITY</div><div class="map-count" id="mapCount">04 SPOTS</div></div>
          <div class="map-share-control"><button type="button" class="map-share-toggle" id="sharePinsToggle" role="switch" aria-checked="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 0 8m-8 0a6 6 0 0 1 0-8"/><path d="M8 12h8"/><circle cx="12" cy="12" r="9"/></svg><span id="sharePinsLabel">My pins private</span></button></div>
          <div id="dynamicPins" aria-label="Cat sighting locations"></div>
          <div class="map-current" title="Your location"></div>
          <div class="map-legend">Blue dot: you · Cat pins: sightings · Red !: missing cat</div>
          <div class="map-controls"><button class="map-control" id="locateButton" aria-label="Find my location"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="2"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg></button><a class="map-control google-maps-link" id="googleMapsLink" href="https://www.google.com/maps/search/?api=1&query=Butuan+City" target="_blank" rel="noreferrer" aria-label="Open current area in Google Maps">Google Maps</a></div>
        </div>
        <div class="stats-row"><div class="stat"><div class="stat-value" id="statCats">04</div><div class="stat-label">CATS SPOTTED</div></div><div class="stat"><div class="stat-value" id="statArea">03</div><div class="stat-label">NEIGHBORHOODS</div></div><div class="stat"><div class="stat-value" id="statLevel">01</div><div class="stat-label">YOUR LEVEL</div></div></div>
        <div class="section-heading"><div><div class="eyebrow">Within 10 km</div><h2 style="margin-top:4px">Recent sightings</h2></div><button class="text-action" data-screen="cats">See all →</button></div>
        <div class="sightings" id="recentSightings"></div>
        <div class="section-heading" style="margin-top:24px"><div><div class="eyebrow">Neighborhood bulletin</div><h2 style="margin-top:4px">Missing cats</h2></div><button class="text-action" id="missingCatOpen">＋ Post a notice</button></div>
        <div class="missing-list" id="missingCatList"></div>
      </section>
      <section class="screen" id="screen-cats" aria-label="Cat collection">
        <div class="eyebrow">Your field notes</div><h1 style="margin-top:5px">Cat collection</h1><p class="subcopy">Every face has a place in the neighborhood.</p>
        <section class="unlock-guide" aria-labelledby="unlockGuideTitle">
          <div class="unlock-guide-head"><div><h2 class="unlock-guide-title" id="unlockGuideTitle">Coat pattern & color guide</h2><p class="unlock-guide-copy">Collect three matching coat finds for a themed shelf item. Patterns and colors follow the Cats.com fur guide; rarity tiers are Catster gameplay estimates.</p></div></div>
          <div class="coat-family-grid" id="coatFamilyGrid"></div>
          <div class="coat-color-guide"><strong>Fur colors in this guide</strong><span id="coatColorGuide"></span></div>
          <p class="coat-source">Coat descriptions and color names are summarized from <a href="https://cats.com/guide-to-cat-fur" target="_blank" rel="noreferrer">Cats.com’s guide to cat fur</a>. It does not publish population rarity rates; rarity labels and XP are collection-game estimates, not breed or pedigree identification.</p>
        </section>
        <div class="stats-row" style="margin-top:16px;margin-bottom:18px"><div class="stat"><div class="stat-value" id="collectionCount">04</div><div class="stat-label">AREA CATS</div></div><div class="stat"><div class="stat-value" id="colorCount">03</div><div class="stat-label">COAT PATTERNS</div></div><div class="stat"><div class="stat-value">★ <span id="avgRating">6.0</span></div><div class="stat-label">AVG. GANGSTER</div></div></div>
        <div class="collection-filters" aria-label="Filter cat photos">
          <input class="field filter-wide" id="catFilterText" type="search" placeholder="Search cat, marks, or area" aria-label="Search cat photos">
          <select class="field" id="catFilterPattern"><option value="">All coat patterns</option></select>
          <select class="field" id="catFilterColor"><option value="">All fur colors</option></select>
          <select class="field" id="catFilterRarity"><option value="">Any rarity</option><option value="2">Uncommon or rarer</option><option value="3">Rare or rarer</option><option value="4">Very rare or rarer</option><option value="5">Exceptional only</option></select>
          <select class="field" id="catFilterHistory"><option value="">Any cat history</option><option value="new">New to archive</option><option value="returning">Returning / recurring</option></select>
          <select class="field" id="catFilterPlace"><option value="">All GPS-mapped place types</option></select>
          <select class="field filter-wide" id="catFilterArea" aria-label="Filter by GPS-mapped area"><option value="">All GPS-mapped areas</option><option value="__map_bounds__">Inside current map view</option></select>
        </div>
        <div class="filter-count" id="collectionFilterCount"></div>
        <div class="section-heading"><div><div class="eyebrow">Un-hidden, unbothered</div><h2 style="margin-top:4px">Unlocked cats</h2></div><button class="text-action" id="sortCats">Newest ↓</button></div>
        <div class="collection-grid" id="collectionGrid"></div>
      </section>
      <section class="screen" id="screen-leaderboard" aria-label="Leaderboard and quests">
        <div class="eyebrow">Friendly neighborhood rivalry</div><h1 style="margin-top:5px">Top cat-spotters</h1><p class="subcopy">Butuan City · today · local midnight reset</p>
        <div class="leader-card"><div class="eyebrow">Your current standing</div><div class="rank-line"><div><div class="rank-number" id="myRank">#4</div><div class="rank-caption">Keep exploring, you're on the board.</div></div><div class="rank-medal">🏅</div></div></div>
        <div class="section-heading"><div><div class="eyebrow">The usual suspects</div><h2 style="margin-top:4px">Leaderboard</h2></div><button class="text-action" id="leaderPeriod">Today⌄</button></div>
        <div class="leader-list" id="leaderList"></div>
        <p class="quest-note">Your daily XP is based on this device’s activity log. Other standings are demo entries and refresh each local day.</p>
        <div class="subtle-line">FIELDWORK CHALLENGES</div>
        <div class="section-heading" style="margin-bottom:0"><div><h2>Quests & milestones</h2><p class="subcopy">Go a little further. Meet a new face.</p></div></div>
        <div class="quest-tabs" role="tablist" aria-label="Accomplishment period">
          <button type="button" class="quest-tab active" data-quest-period="daily" role="tab" aria-selected="true">Daily</button>
          <button type="button" class="quest-tab" data-quest-period="weekly" role="tab" aria-selected="false">Weekly</button>
          <button type="button" class="quest-tab" data-quest-period="monthly" role="tab" aria-selected="false">Monthly</button>
          <button type="button" class="quest-tab" data-quest-period="lifetime" role="tab" aria-selected="false">Lifetime</button>
        </div>
        <p class="quest-note" id="questPeriodNote"></p>
        <div class="quest-list" id="questList"></div>
        <div class="subtle-line" id="achievementHeading">ONE-TIME CAT CAREER ACHIEVEMENTS</div>
        <div class="achievement-list" id="achievementList"></div>
      </section>
      <section class="screen" id="screen-profile" aria-label="Your account">
        <div class="eyebrow">Your little corner of the internet</div>
        <div class="profile-setup-card" id="profileSetup" hidden>
          <form class="setup-card" id="profileSetupForm">
            <div class="eyebrow">First things first</div><h2 id="setupTitle" style="margin-top:5px">Make your NekoFinder profile</h2><p class="subcopy">Choose a name for your neighborhood field notes.</p>
            <label class="field-label" for="registeredName">REGISTERED NAME</label><input class="field" id="registeredName" maxlength="100" readonly value="{{ $account['name'] }}" autocomplete="name">
            <div class="setup-photo"><img id="setupPhotoPreview" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80" alt="Profile photo preview"><label for="setupPhotoInput">Add a profile photo<input id="setupPhotoInput" type="file" accept="image/*"></label></div>
            <p class="setup-note">Your registered name is fixed after setup. You can update your profile photo later.</p>
            <button class="submit-button" type="submit" style="margin-top:16px">Create profile</button>
          </form>
        </div>
        <div class="profile-head"><div class="profile-photo-wrap"><img class="profile-avatar" id="profileAvatar" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=85" alt="Profile portrait"><label class="profile-photo-button" for="profilePhotoInput" title="Change profile photo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 4h-4L8 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-4z"/><circle cx="12" cy="13" r="3"/></svg></label><input class="profile-photo-input" id="profilePhotoInput" type="file" accept="image/*" aria-label="Choose profile photo"></div><div><div class="profile-name" id="profileName">{{ $account['name'] }}</div><div class="moniker" id="profileMoniker">🍊 Orange Cat Enthusiast</div><div class="profile-location"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span id="profileLocation">Location permission needed</span></div></div></div>
        <div class="level-panel"><div class="level-top"><div><div class="eyebrow">Neighborhood explorer</div><h2 id="levelName" style="margin-top:4px">Level 1 · Cat Curious</h2></div><span class="level-badge" id="levelBadge">LVL 01</span></div><div class="xp-copy" id="xpCopy" style="margin-top:12px">0 / 100 XP to next level</div><div class="xp-track"><div class="xp-fill" id="xpFill" style="width:0%"></div></div><div class="level-foot"><span id="levelBand">LEVELS 1–10</span><span id="nextLevel">LEVEL 2</span></div><details class="level-catalog" id="levelCatalogDisclosure"><summary>Browse all 100 levels & XP targets</summary><div class="level-catalog-list" id="levelCatalog"></div></details></div>
        <div class="profile-stats"><div class="profile-stat"><strong id="profileCats">0</strong><span>cats found</span></div><div class="profile-stat"><strong id="profileXp">0</strong><span>total XP</span></div><div class="profile-stat"><strong id="profileAreas">0</strong><span>areas visited</span></div></div>
        <section class="activity-panel" aria-labelledby="activityTitle">
          <div class="activity-panel-heading"><div><div class="eyebrow">Your account history</div><h2 id="activityTitle">Notifications</h2></div></div>
          <p class="activity-panel-copy">Latest updates first. Click more to see older notifications.</p>
          <div class="activity-list" id="activityList" aria-live="polite"></div>
        </section>
        <div class="collection-breakdown"><div class="section-heading"><div><div class="eyebrow">Your field guide</div><h2 style="margin-top:4px">Cat collection</h2></div></div><p class="breakdown-note">Your posted cats, grouped by the <a href="https://cats.com/guide-to-cat-fur" target="_blank" rel="noreferrer">Cats.com coat-pattern guide</a>.</p><div class="breakdown-chart"><div class="pie-chart" id="catPieChart" role="img" aria-label="Your cat collection breakdown"><div class="pie-total"><span id="pieTotal">0</span><small>spotted</small></div></div><div class="chart-legend" id="catBreakdownLegend"></div></div></div>
        <div class="section-heading"><div><div class="eyebrow">Little treasures</div><h2 style="margin-top:4px">Profile shelf</h2></div></div>
        <div class="coin-panel"><div><div class="coin-title">Neighborhood coins</div><div class="coin-copy">New cats and completed challenges pay out.</div></div><div class="coin-balance">🪙 <span id="coinBalance">0</span></div></div>
        <div class="collectible-display">
          <div class="collectible-shelf" id="collectibleShelf" aria-label="Beds, scratchers, and toys collected"></div>
          <p class="shelf-caption" id="shelfCaption"></p>
        </div>
        <details class="level-catalog" id="shopDisclosure" style="margin-top:16px">
          <summary style="cursor:pointer;list-style:none;display:flex;align-items:center;justify-content:space-between"><div><div class="eyebrow">Beds, scratchers & toys</div><h2 style="margin-top:4px">Cat corner shop</h2></div><span class="text-action">Open shop ▾</span></summary>
          <div class="shop-grid" id="shopGrid" style="margin-top:12px"></div>
        </details>
        <div class="profile-footer">NEKOFINDER: YOUR NEIGHBORHOOD CATS SYSTEM<p>MADE FOR CAT LOVERS, BY CAT LOVERS</p></div>
        <p class="profile-data-note">Photos and profile items are saved on this device. GPS is refreshed for each sighting.</p>
      </section>
    </main>
    <nav class="bottom-nav" aria-label="Main navigation">
      <button class="nav-item" data-screen="profile" aria-label="Profile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg><span>Me</span></button>
      <button class="nav-item active" data-screen="map" aria-label="Map"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3z"/><path d="M9 3v15m6-12v15"/></svg><span>Map</span></button>
      <button class="nav-item upload" id="openUpload" aria-label="Add a cat sighting"><span class="upload-orb"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg></span><span>Spot a cat</span></button>
      <button class="nav-item" data-screen="cats" aria-label="Cat collection"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 10 5 4l5 3a8 8 0 0 1 4 0l5-3 1 6a8 8 0 1 1-16 0Z"/><path d="M9 12h.01M15 12h.01M9 16c1.7 1.3 4.3 1.3 6 0"/></svg><span>Cats</span></button>
      <button class="nav-item" data-screen="leaderboard" aria-label="Leaderboard and quests"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 21h8m-4-4v4M7 4h10v5a5 5 0 0 1-10 0z"/><path d="M7 7H4v2a4 4 0 0 0 4 4m9-6h3v2a4 4 0 0 1-4 4"/></svg><span>Ranks</span></button>
    </nav>
    <div class="modal-backdrop" id="uploadModal" role="dialog" aria-modal="true" aria-labelledby="uploadTitle">
      <form class="sheet" id="uploadForm">
        <div class="sheet-handle"></div>
        <div class="sheet-header"><div><div class="eyebrow">Add to the neighborhood</div><h2 id="uploadTitle" style="margin-top:4px">You found a cat!</h2></div><button type="button" class="close-sheet" id="closeUpload" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 6-12 12M6 6l12 12"/></svg></button></div>
        <label class="photo-picker" id="photoPicker"><input id="photoInput" type="file" accept="image/*" capture="environment" required><img id="photoPreview" alt="Selected cat photo"><span class="photo-empty" id="photoEmpty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 4h-4L8 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-4z"/><circle cx="12" cy="13" r="3"/></svg><strong>Tap to take or choose a photo</strong><small>Camera opens on supported phones</small></span></label>
        <label class="field-label" for="catName">CAT NICKNAME <span style="font-weight:500;color:#96a19a">(optional)</span></label><input class="field" id="catName" maxlength="28" placeholder="e.g. Mayor Whiskers">
        <div class="rating-fields"><div><label class="field-label" for="catPattern">COAT PATTERN</label><select class="field" id="catPattern"></select></div><div><label class="field-label" for="catColor">FUR COLOR</label><select class="field" id="catColor"></select></div></div>
        <div class="rating-fields"><div><label class="field-label" for="catArea">NEIGHBORHOOD</label><input class="field" id="catArea" maxlength="35" placeholder="e.g. downtown"></div><div><label class="field-label" for="catFreshness">CAT RECORD</label><select class="field" id="catFreshness"><option value="new">New face to the archive</option><option value="known">Already spotted here</option></select></div></div>
        <p class="field-hint" id="catExperienceHint"></p>
        <div><label class="field-label" for="catPlace">WHERE DID YOU FIND THEM?</label><select class="field" id="catPlace"><option value="Everyday street">Everyday street</option><option value="City hall plaza">City hall public plaza</option><option value="Shopping mall common area">Shopping mall common area</option><option value="Public market lane">Public market lane</option><option value="Transit terminal">Transit terminal</option><option value="Public library">Public library</option><option value="Hospital public area">Hospital public area</option><option value="Fire station frontage">Fire station frontage</option><option value="Campus public grounds">Campus public grounds</option><option value="Public park">Public park</option><option value="Public footbridge">Public footbridge</option><option value="Underpass">Public underpass</option><option value="Riverside path">Riverside path</option><option value="Old-town lane">Old-town lane</option><option value="Other public corner">Other public corner</option></select></div>
        <label class="field-label" for="catMoment">PHOTO MOMENT <span style="font-weight:500;color:#96a19a">(optional)</span></label>
        <select class="field" id="catMoment"><option value="">No special pose / unsure</option><option value="curled">Curled-up nap</option><option value="belly-up">Belly-up nap</option><option value="sideways">Sideways sleeper</option><option value="contortion">Contortionist nap</option><option value="paw-face">Paw over face</option><option value="tucked-in">Tucked-in snooze</option><option value="social-nap">Social group nap</option><option value="box">Box or container cat</option><option value="blep">Blep (tongue peek)</option><option value="sploot">Sploot (back legs stretched)</option><option value="odd-spot">Unusual but safe public spot</option></select>
        <p class="field-hint">Playful tags, not a popularity ranking or health assessment. Sleeping-pose examples follow <a href="https://cats.com/cat-sleeping-positions-meaning" target="_blank" rel="noreferrer">Cats.com’s common cat sleeping positions</a>.</p>
        <p style="margin:7px 1px 0;color:#8b9790;font-size:9px">Only photograph in areas open to the public. Respect site rules and leave cats undisturbed.</p>
        <div class="rating-fields">
          <div><label class="field-label" for="fatness">FATNESS · <span id="fatnessValue">2.5</span>/5</label><div class="star-rating"><div class="star-display" id="fatnessStars" aria-hidden="true"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><input class="star-range" id="fatness" type="range" min="0.5" max="5" step="0.5" value="2.5" aria-valuetext="2.5 out of 5 stars"></div></div>
          <div><label class="field-label" for="gangster">GANGSTER · <span id="gangsterValue">2.5</span>/5</label><div class="star-rating"><div class="star-display" id="gangsterStars" aria-hidden="true"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div><input class="star-range" id="gangster" type="range" min="0.5" max="5" step="0.5" value="2.5" aria-valuetext="2.5 out of 5 stars"></div></div>
        </div>
        <label class="field-label" for="catNote">SIGHTING NOTE</label><textarea class="field" id="catNote" maxlength="120" placeholder="What was this little legend up to?"></textarea>
        <label class="field-label">PHOTO LOCATION · REQUIRED</label><div class="gps-row"><div class="gps-copy"><div class="gps-title">📍 Device GPS fix</div><div class="gps-status" id="gpsStatus">Allow location access to post</div></div><button type="button" class="pin-button" id="gpsButton"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Refresh GPS</button></div>
        <p style="margin:7px 1px 0;color:#8b9790;font-size:9px">A fresh device location is attached automatically. Browser location access must be enabled while using the app.</p>
        <button class="submit-button" type="submit" id="submitCat" disabled>Post sighting · earn XP + coins</button>
      </form>
    </div>
    <div class="modal-backdrop" id="missingCatModal" role="dialog" aria-modal="true" aria-labelledby="missingTitle">
      <form class="sheet" id="missingCatForm">
        <div class="sheet-handle"></div>
        <div class="sheet-header"><div><div class="eyebrow">Neighborhood bulletin</div><h2 id="missingTitle" style="margin-top:4px">Report a missing cat</h2></div><button type="button" class="close-sheet" id="missingCatClose" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 6-12 12M6 6l12 12"/></svg></button></div>
        <label class="photo-picker"><input id="missingPhotoInput" type="file" accept="image/*" capture="environment" required><img id="missingPhotoPreview" alt="Missing cat photo"><span class="photo-empty" id="missingPhotoEmpty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 4h-4L8 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-4z"/><circle cx="12" cy="13" r="3"/></svg><strong>Add a clear photo of your cat</strong><small>Include visible markings if possible</small></span></label>
        <label class="field-label" for="missingName">CAT NAME</label><input class="field" id="missingName" maxlength="35" required placeholder="Name your cat answers to">
        <div class="rating-fields"><div><label class="field-label" for="missingPattern">COAT PATTERN</label><select class="field" id="missingPattern"></select></div><div><label class="field-label" for="missingColor">FUR COLOR</label><select class="field" id="missingColor"></select></div></div>
        <label class="field-label" for="missingContact">CONTACT NUMBER</label><input class="field" id="missingContact" type="tel" inputmode="tel" autocomplete="tel" maxlength="24" required placeholder="Phone number">
        <label class="field-label" for="missingMarks">DISTINGUISHING MARKS</label><textarea class="field" id="missingMarks" maxlength="180" placeholder="Birthmarks, scars, collar, eye color, unique patches"></textarea>
        <div class="rating-fields"><div><label class="field-label" for="missingArea">LAST SEEN AREA (PIN ONLY)</label><input class="field" id="missingArea" maxlength="60" required readonly placeholder="Pin last seen location on map"></div><div><label class="field-label" for="missingDate">APPROX. DATE LAST SEEN</label><input class="field" id="missingDate" type="date" required></div></div>
        <div class="gps-row" style="margin-top:9px"><div class="gps-copy"><div class="gps-title">📍 Optional last-seen pin</div><div class="gps-status" id="missingGpsStatus">Area text only</div></div><button class="pin-button secondary" id="missingGpsButton" type="button">Pin current GPS</button></div>
        <p class="field-hint">Use GPS only if you are at the last-seen spot. Only pinned notices get a red ! map alert; text locations are never guessed.</p>
        <label class="field-label" for="missingReward">OPTIONAL REWARD</label><input class="field" id="missingReward" maxlength="90" placeholder="e.g. Reward offered, contact for details">
        <p style="margin:8px 1px 0;color:#8b9790;font-size:9px">Your phone number appears on this bulletin so neighbors can reach you. Posts are saved on this device in this demo.</p>
        <button class="submit-button" type="submit" id="missingSubmit" disabled>Post missing-cat notice</button>
      </form>
    </div>
    <div class="modal-backdrop" id="matchReplyModal" role="dialog" aria-modal="true" aria-labelledby="matchReplyTitle">
      <form class="sheet" id="matchReplyForm">
        <div class="sheet-handle"></div>
        <div class="sheet-header"><div><div class="eyebrow">Possible sighting reply</div><h2 id="matchReplyTitle" style="margin-top:4px">Add a photo to the thread</h2><p class="subcopy" id="matchReplySubcopy"></p></div><button type="button" class="close-sheet" id="matchReplyClose" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 6-12 12M6 6l12 12"/></svg></button></div>
        <input id="matchReplyPostId" type="hidden">
        <div class="reply-source-tabs" role="tablist" aria-label="Choose a sighting photo source"><button class="reply-source-tab active" id="replySavedTab" type="button" role="tab" aria-selected="true">My cat photos</button><button class="reply-source-tab" id="replyCameraTab" type="button" role="tab" aria-selected="false">Take a new photo</button></div>
        <div id="replySavedPanel"><label class="field-label" for="replyCatSelect">CHOOSE A PHOTO FROM YOUR COLLECTION</label><select class="field" id="replyCatSelect"></select><img class="reply-preview" id="replySavedPreview" alt="Selected cat sighting"></div>
        <div id="replyCameraPanel" hidden><label class="photo-picker" style="height:130px"><input id="replyPhotoInput" type="file" accept="image/*" capture="environment"><span class="photo-empty" id="replyPhotoEmpty"><strong>Take or choose a possible match photo</strong><small>Location is required for a fresh reply</small></span><img id="replyPhotoPreview" alt="Possible matching cat photo"></label><div class="gps-row" style="margin-top:8px"><div class="gps-copy"><div class="gps-title">📍 Reply photo GPS</div><div class="gps-status" id="replyGpsStatus">Waiting for a fresh fix</div></div><button class="pin-button secondary" id="replyGpsButton" type="button">Refresh GPS</button></div><div class="rating-fields"><div><label class="field-label" for="replyPhotoPattern">COAT PATTERN</label><select class="field" id="replyPhotoPattern"></select></div><div><label class="field-label" for="replyPhotoColor">FUR COLOR</label><select class="field" id="replyPhotoColor"></select></div></div></div>
        <label class="field-label" for="replyArea">AREA WHERE YOU SAW THIS CAT</label><input class="field" id="replyArea" maxlength="60" required placeholder="Match the missing notice area if it has no pin">
        <label class="reply-confirm"><input id="replyLooksSimilar" type="checkbox"><span>I compared the photo with the missing cat’s identifying marks and think it may be a match.</span></label>
        <p class="quest-note" id="matchReplyHint">Choose a nearby photo and confirm the visual match.</p>
        <p class="field-hint">If the owner confirms this as the reunion, the reporter earns 50 XP and 15 coins once for this notice.</p>
        <label class="field-label" for="replyNote">REPLY NOTE</label><textarea class="field" id="replyNote" maxlength="180" placeholder="Describe the cat and where you saw it"></textarea>
        <p style="margin:8px 1px 0;color:#8b9790;font-size:9px">Replies are attributed to your profile. Fresh photos need GPS within 5 km of a pinned report, or the same named area if no pin is available.</p>
        <button class="submit-button" type="submit" id="matchReplySubmit" disabled>Post possible match</button>
      </form>
    </div>
    <dialog class="coat-detail-dialog" id="coatDetailDialog" aria-labelledby="coatDetailTitle" aria-describedby="coatDetailDescription">
      <div class="coat-detail-content">
        <div class="coat-detail-header">
          <div><h2 class="coat-detail-title" id="coatDetailTitle"></h2><p class="coat-detail-rarity" id="coatDetailRarity"></p></div>
          <button type="button" class="coat-detail-close" id="closeCoatDetail" aria-label="Close coat guide details">×</button>
        </div>
        <img class="coat-detail-image" id="coatDetailImage" alt="">
        <p class="coat-detail-description" id="coatDetailDescription"></p>
        <div class="coat-detail-fact"><strong>Did you know?</strong><p id="coatDetailFact"></p><p id="coatDetailFactSource"></p></div>
        <p class="coat-detail-source">Photo creator and reuse license are listed on the <a id="coatDetailSource" target="_blank" rel="noreferrer">Wikimedia Commons file page</a>. Coat notes follow the <a href="https://cats.com/guide-to-cat-fur" target="_blank" rel="noreferrer">Cats.com fur guide</a>.</p>
      </div>
    </dialog>
    <div class="notice" id="notice" role="status"></div>
  </div>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    const starterCats = [
      { id: 'seed-1', name: 'Satsuma', pattern: 'Solid', color: 'Orange (red)', area: 'Guingona Park', image: 'https://images.unsplash.com/photo-1596854407944-bf87f6fdd49e?auto=format&fit=crop&w=480&q=85', fat: 4, gangster: 3, ratingScale: 5, note: 'Surveying the benches like she owns the place.', time: '12 min ago', lat: 8.9492, lng: 125.5431, seeded: true },
      { id: 'seed-2', name: 'Tito Tabs', pattern: 'Tabby', color: 'Brown (chocolate)', area: 'J.C. Aquino Ave', image: 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=480&q=85', fat: 3, gangster: 4, ratingScale: 5, note: 'Very serious about the fishball stand.', time: '1 hr ago', lat: 8.9511, lng: 125.5384, seeded: true },
      { id: 'seed-3', name: 'Miso', pattern: 'Bicolor', color: 'Black', area: 'Montilla Blvd', image: 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=480&q=85', fat: 2, gangster: 5, ratingScale: 5, note: 'One ear notch. Absolute street legend.', time: '3 hrs ago', lat: 8.9475, lng: 125.5502, seeded: true },
      { id: 'seed-4', name: 'Cloud', pattern: 'Solid', color: 'Blue (cool gray)', area: 'Agusan Riverwalk', image: 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?auto=format&fit=crop&w=480&q=85', fat: 3, gangster: 2, ratingScale: 5, note: 'Napping in a sunbeam, as one should.', time: 'Yesterday', lat: 8.9436, lng: 125.5450, seeded: true }
    ];
    const levelGroups = [
      { title: 'The Cat Curious', names: ['Cat Curious', 'Paw Newbie', 'Kitten Admirer', 'Feline Fan', 'Paw Photographer', 'Cat Spotter', 'Whisker Watcher', 'Meow Enthusiast', 'Amateur Catnapper', 'Certified Cat Lover'] },
      { title: 'The Paw Enthusiast', names: ['Paw Collector', 'Whisker Hunter', 'Kitten Keeper', 'Purrfect Observer', 'Feline Follower', 'Meow Mastermind', 'Cat Pic Addict', 'Purrfectionist', 'Paw-some Collector', 'Feline Devotee'] },
      { title: 'The Cat Connoisseur', names: ['Whisker Connoisseur', 'Purr Curator', 'Catnip Enthusiast', 'Fluffy Archivist', 'The Pawparazzi', 'Meow Collector', 'Feline Aficionado', 'Cat Portrait Hunter', 'The Purrfect Hoarder', 'Grand Cat Curator'] },
      { title: 'The Feline Specialist', names: ['Whisker Specialist', 'Master Pawtographer', 'Keeper of Kittens', 'The Meowthographer', 'Catnip Connoisseur', 'Feline Archivist', 'The Fluffologist', 'Purrfessional Collector', 'Lord of the Whiskers', 'Supreme Cat Enthusiast'] },
      { title: 'The Royal Cat Society', names: ['Paw Royalty', 'Duke of Meow', 'Countess of Cats', 'Baron of Whiskers', 'Royal Pawkeeper', 'The Feline Aristocrat', 'Monarch of Meow', 'Crowned Cat Collector', 'The Purr Majesty', 'Emperor of Cats'] },
      { title: 'The Legendary Cat Hunter', names: ['Whisker Wanderer', 'Feline Treasure Hunter', 'The Great Cat Seeker', 'Purrsuit Specialist', 'Legendary Pawtographer', 'Guardian of the Fluff', 'The Nine-Lives Collector', 'Master of Meow', 'The Eternal Catnapper', 'Mythical Cat Keeper'] },
      { title: 'The Divine Feline Order', names: ['Celestial Whisker', 'Divine Pawkeeper', 'Seraph of Cats', 'The Purr Oracle', 'Feline High Priest', 'Guardian of Nine Lives', 'The Sacred Paw', 'Archduke of Meow', 'The Immortal Cat Lover', 'Divine Cat Collector'] },
      { title: 'The Cosmic Cat Kingdom', names: ['Cosmic Cat Seeker', 'Galactic Pawtographer', 'Starborn Whisker', 'Nebula of Meows', 'Intergalactic Catlord', 'The Astral Purr', 'Cosmic Feline Monarch', 'Universal Catkeeper', 'The Celestial Cat Emperor', 'Supreme Being of Meow'] },
      { title: 'The Mythical Cat Legends', names: ['Ancient Whisker Sage', 'The Purr Immortal', 'Legendary Cat Sovereign', 'Eternal Paw Guardian', 'The Nine-Lives Deity', 'Omniscient Cat Collector', 'Supreme Feline Overlord', 'The Eternal Meow', 'God of All Cats', 'Ascended Catlord'] },
      { title: 'The Ultimate Cat Obsession', names: ['The All-Seeing Whisker', 'Supreme Paw Deity', 'The Infinite Catkeeper', 'Omnipurrent One', 'The Grand Meowster', 'Eternal Guardian of Cats', 'The Feline Omniverse', 'Absolute Cat Authority', 'The One True Cat Lover', 'The Supreme Purrfection'] }
    ];
    const levels = levelGroups.flatMap((group, groupIndex) => group.names.map((name, nameIndex) => {
      const number = groupIndex * 10 + nameIndex + 1;
      const progress = number - 1;
      const xp = Math.round(40 * progress + 0.6 * progress * progress);
      const coins = number === 1 ? 0 : Math.max(2, Math.floor(number / 4) + 2);
      return { number, name, xp, coins, group: group.title };
    }));
    const shopItems = [
      { id: 'bronze-bed', name: 'Bronze Cozy Bed', icon: '🛏️', category: 'bed', tier: 'Bronze', cost: 8 },
      { id: 'silver-bed', name: 'Silver Plush Bed', icon: '🛏️', category: 'bed', tier: 'Silver', cost: 18, requires: 'bronze-bed' },
      { id: 'gold-bed', name: 'Gold Velvet Bed', icon: '🛏️', category: 'bed', tier: 'Gold', cost: 35, requires: 'silver-bed' },
      { id: 'platinum-bed', name: 'Platinum Royal Bed', icon: '🛏️', category: 'bed', tier: 'Platinum', cost: 60, requires: 'gold-bed' },
      { id: 'bronze-scratcher', name: 'Bronze Sisal Scratcher', icon: '🪵', category: 'scratcher', tier: 'Bronze', cost: 10 },
      { id: 'silver-scratcher', name: 'Silver Tower Scratcher', icon: '🪵', category: 'scratcher', tier: 'Silver', cost: 20, requires: 'bronze-scratcher' },
      { id: 'gold-scratcher', name: 'Gold Cedar Scratcher', icon: '🪵', category: 'scratcher', tier: 'Gold', cost: 38, requires: 'silver-scratcher' },
      { id: 'platinum-scratcher', name: 'Platinum Cat Tree', icon: '🪵', category: 'scratcher', tier: 'Platinum', cost: 65, requires: 'gold-scratcher' },
      { id: 'bronze-toy', name: 'Bronze Catnip Pouch', icon: '🌿', category: 'toy', tier: 'Bronze', cost: 6 },
      { id: 'silver-toy', name: 'Silver Feather Wand', icon: '🪶', category: 'toy', tier: 'Silver', cost: 15, requires: 'bronze-toy' },
      { id: 'gold-toy', name: 'Gold Plush Mouse', icon: '🐭', category: 'toy', tier: 'Gold', cost: 30, requires: 'silver-toy' },
      { id: 'platinum-toy', name: 'Platinum Play Tunnel', icon: '🎪', category: 'toy', tier: 'Platinum', cost: 55, requires: 'gold-toy' },
      { id: 'yarn-ball', name: 'Cozy Yarn Ball', icon: '🧶', category: 'toy', tier: 'Bronze', cost: 7 },
      { id: 'kicker-fish', name: 'Catnip Kicker Fish', icon: '🐟', category: 'toy', tier: 'Silver', cost: 14, requires: 'yarn-ball' },
      { id: 'bell-collar', name: 'Jingle Bell Collar', icon: '🔔', category: 'toy', tier: 'Gold', cost: 24, requires: 'kicker-fish' },
      { id: 'ceramic-bowl', name: 'Ceramic Whisker Bowl', icon: '🥣', category: 'bed', tier: 'Bronze', cost: 9 },
      { id: 'grooming-brush', name: 'Soft Grooming Brush', icon: '🧴', category: 'scratcher', tier: 'Bronze', cost: 11 }
    ];
    const shelfCategories = [
      { id: 'bed', label: 'Beds', icon: '🛏️' },
      { id: 'scratcher', label: 'Scratchers', icon: '🪵' },
      { id: 'toy', label: 'Toys', icon: '🧸' }
    ];
    const coatPatterns = [
      { name: 'Solid', rarity: 'Common', level: 1, xp: 25, color: '#55b6cf', description: 'One consistent coat color; small white patches may still appear.', imageFile: 'The Bombay Cat.jpg', fact: 'A solid-looking cat can still have a few white hairs or a small white patch.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Bicolor', rarity: 'Common', level: 1, xp: 25, color: '#d78558', description: 'At least one-third white plus another color; includes tuxedo, mask-and-mantle, cap-and-saddle, harlequin, and Van patterns.', imageFile: 'Bicolor tuxedo cat Matias.jpg', fact: 'Bicolor describes white spotting with another color; the white areas can form several different patterns.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Tabby', rarity: 'Common', level: 1, xp: 25, color: '#f39a50', description: 'The guide’s most common pattern: classic, mackerel, spotted, rosetted, patched, ticked, or grizzled.', imageFile: 'Cat November 2010-1a.jpg', fact: 'Tabby is a family of patterns, including classic, mackerel, spotted, and ticked.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Tortoiseshell', rarity: 'Uncommon', level: 2, xp: 40, color: '#a95d43', description: 'Mottled black and orange; dilute coats can blend blue and cream.', imageFile: 'Tortoiseshell cat in blankets.jpg', fact: 'Most tortoiseshell cats are female because the genes for orange and black fur are linked to the X chromosome.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Calico', rarity: 'Uncommon', level: 2, xp: 40, color: '#e98969', description: 'Distinct patches of black, orange, and white; dilute coats use blue, cream, and white.', imageFile: 'Calico cat, - Assisi, Italy.jpg', fact: 'A dilute calico has blue and cream patches in place of black and orange, while keeping white.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Colorpoint', rarity: 'Uncommon', level: 2, xp: 40, color: '#8479ae', description: 'A pale body with darker face, ear, leg, and tail points; classic shades include seal, chocolate, blue, and lilac.', imageFile: 'Siamese cat, female.jpg', fact: 'In pointed coats, cooler body areas develop darker color than the warmer torso.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Mink', rarity: 'Rare', level: 3, xp: 60, color: '#6aa5a0', description: 'A softer-contrast pointed coat; the guide notes aqua eyes.', imageFile: 'Tonkinese Cat - Leo.jpg', fact: 'Mink coloring has softer contrast than classic colorpoint, and aqua eyes are commonly associated with it.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Sepia', rarity: 'Rare', level: 3, xp: 60, color: '#a68b69', description: 'An even, low-contrast coat related to the colorpoint pattern.', imageFile: 'Burmese Cat House.jpg', fact: 'Sepia is the darkest, least-contrasting member of the colorpoint family.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Smoke', rarity: 'Rare', level: 3, xp: 60, color: '#70818a', description: 'Parted fur shows a pale undercoat; about 50–80% of each hair shaft is colored.', imageFile: 'Egyptian Mau Kitten.jpg', fact: 'A smoke coat can look solid until the fur is parted, revealing a pale band near the roots.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Shaded', rarity: 'Rare', level: 3, xp: 60, color: '#a8a6a0', description: 'A pale, graded coat with about 25–50% of each hair shaft colored.', imageFile: 'Shaded silver Persian Cat Missionhill Cosmic Rainstorm.jpg', fact: 'Shaded coats have more pigment along the hair tips, creating a graduated look across the coat.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Chinchilla', rarity: 'Very rare', level: 4, xp: 80, color: '#c4b57f', description: 'A light, frosted look from color on only about one-eighth of each hair tip.', imageFile: 'Persian cat chinchilla golden male and silver female.jpg', fact: 'In a chinchilla coat, only a small fraction of each hair tip is colored, giving the fur a light, frosted appearance.', factSource: 'Cats.com guide to cat fur' },
      { name: 'Salmiak', rarity: 'Exceptional', level: 5, xp: 100, color: '#242c2b', description: 'A dark coat with white hair tips, giving a salt-dusted or grey-tuxedo look.', imageFile: 'Salmiak colouring in cats.jpg', fact: 'Salmiak coloring is recognized by white-tipped hairs over a darker coat, creating a salt-dusted effect.', factSource: 'Animal Genetics research cited in the Commons file description' },
      { name: 'Other / unsure', rarity: 'Unclassified', level: 1, xp: 25, color: '#9a82c6', description: 'Use when the pattern is unclear or does not fit a listed guide pattern.', imageFile: 'Felis catus-cat on snow.jpg', fact: 'Coat patterns can be hard to identify from one photo; use this option rather than guessing.', factSource: 'Catster field-guide note' }
    ];
    const coatColors = [
      'White', 'Black', 'Blue (cool gray)', 'Brown (chocolate)', 'Silver', 'Golden',
      'Cream', 'Fawn', 'Isabella', 'Seal', 'Sable', 'Champagne', 'Platinum',
      'Lilac', 'Cinnamon', 'Orange (red)', 'Blue-Cream', 'Mixed / multicolor', 'Other / unsure'
    ];
    const placeProfiles = {
      'City hall plaza': { moniker: 'Mayor Cat', name: 'Mayor Whiskers' },
      'Shopping mall common area': { moniker: 'Mall Walker', name: 'Mall Walker' },
      'Public market lane': { moniker: 'Market Inspector', name: 'Fishball Inspector' },
      'Transit terminal': { moniker: 'Platform Pouncer', name: 'Platform Pouncer' },
      'Public library': { moniker: 'Library Lounger', name: 'Book Nook' },
      'Hospital public area': { moniker: 'Lobby Cat', name: 'Waiting-Room Whiskers' },
      'Fire station frontage': { moniker: 'Station Captain', name: 'Station Captain' },
      'Campus public grounds': { moniker: 'Campus Cat', name: 'Campus Cat' },
      'Public park': { moniker: 'Park Ranger', name: 'Park Ranger' },
      'Public footbridge': { moniker: 'Bridge Patrol', name: 'Bridge Patrol' },
      Underpass: { moniker: 'Underpass Regular', name: 'Underpass Regular' },
      'Riverside path': { moniker: 'Riverwalk Regular', name: 'Riverwalk Regular' },
      'Old-town lane': { moniker: 'Old-Town Local', name: 'Old-Town Local' },
      'Other public corner': { moniker: 'Corner Regular', name: 'Corner Regular' }
    };
    const account = {{ Illuminate\Support\Js::from($account) }};
    const initialCats = {{ Illuminate\Support\Js::from($initialCats ?? []) }};
    const initialAchievements = {{ Illuminate\Support\Js::from($initialAchievements ?? []) }};
    const csrfToken = {{ Illuminate\Support\Js::from(csrf_token()) }};
    const storageKey = `catster-state:${account.id}`;
    const defaultState = { cats: initialCats, missingCats: [], activities: [], xp: 0, coins: 0, name: account.name, profileCreated: true, profilePhoto: '', sharePins: false, ownedCollectibles: [], completed: [], claimed: [], customArea: '' };
    let state = { ...defaultState };
    let database = null;
    let hasActivityHistory = false;
    let visibleActivityCount = 4;
    if (!Array.isArray(state.cats)) state.cats = [];
    if (!Array.isArray(state.completed)) state.completed = [];
    let pendingImage = '';
    let pendingProfileImage = '';
    let pendingMissingImage = '';
    let pendingReplyImage = '';
    let pendingMissingLocation = null;
    let replyPhotoMode = 'saved';
    let currentLocation = null;
    let locationRequestPending = false;
    let activeQuestPeriod = 'daily';
    const questShowAll = { daily: false, weekly: false, monthly: false, lifetime: false };
    let leafletMap = null;
    let catMarkerLayer = null;
    let publicMapPins = [];
    function refreshPublicMapPins() {
      const lat = currentLocation?.lat ?? 8.9475;
      const lng = currentLocation?.lng ?? 125.5406;
      fetch(`/api/map-pins?lat=${encodeURIComponent(lat)}&lng=${encodeURIComponent(lng)}`, {
        headers: { 'Accept': 'application/json' }
      })
        .then((res) => (res.ok ? res.json() : null))
        .then((data) => {
          if (data && Array.isArray(data.pins)) {
            publicMapPins = data.pins;
            renderMapPins();
          }
        })
        .catch(() => {});
    }
    let userLocationMarker = null;
    let centeredOnUser = false;
    const $ = (selector) => document.querySelector(selector);
    const esc = (value) => String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
    const catMomentLabels = {
      curled: 'Curled-up nap', 'belly-up': 'Belly-up nap', sideways: 'Sideways sleeper',
      contortion: 'Contortionist nap', 'paw-face': 'Paw over face', 'tucked-in': 'Tucked-in snooze',
      'social-nap': 'Social group nap', box: 'Box or container cat', blep: 'Blep',
      sploot: 'Sploot', 'odd-spot': 'Unusual but safe public spot'
    };
    const activityIcons = { cat: '🐈', quest: '🎯', achievement: '🏅', missing: '📍', reply: '🔎', reunion: '💚', profile: '👤', shop: '🪙' };
    function momentLabel(moment) { return catMomentLabels[moment] || ''; }
    function recordActivity(kind, title, detail, xp = 0, coins = 0, occurredAt = new Date().toISOString()) {
      if (!Array.isArray(state.activities)) state.activities = [];
      state.activities.unshift({
        id: crypto.randomUUID ? crypto.randomUUID() : `activity-${Date.now()}-${Math.random().toString(36).slice(2)}`,
        kind, title: String(title), detail: String(detail),
        xp: Number.isFinite(Number(xp)) ? Number(xp) : 0,
        coins: Number.isFinite(Number(coins)) ? Number(coins) : 0,
        occurredAt
      });
    }
    function activityTimeLabel(activity) {
      if (!activity.occurredAt) return 'Date not recorded';
      const date = new Date(activity.occurredAt);
      return Number.isNaN(date.getTime()) ? 'Date not recorded' : date.toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
    }
    function renderActivities() {
      const activities = [...state.activities].sort((first, second) =>
        (Date.parse(second.occurredAt || '') || 0) - (Date.parse(first.occurredAt || '') || 0)
      );
      if (!activities.length) {
        $('#activityList').innerHTML = '<div class="empty-state">Your activity history will appear here as you post cats and earn achievements.</div>';
        return;
      }

      const visibleActivities = activities.slice(0, visibleActivityCount);
      const activityMarkup = visibleActivities.map((activity) => {
        const rewards = [
          Number(activity.xp) > 0 ? `+${Number(activity.xp)} XP` : '',
          Number(activity.coins) > 0 ? `+${Number(activity.coins)} coins` : ''
        ].filter(Boolean).join(' · ');
        return `<article class="activity-item"><div class="activity-icon" aria-hidden="true">${activityIcons[activity.kind] || '🐾'}</div><div><div class="activity-title">${esc(activity.title)}</div><div class="activity-detail">${esc(activity.detail)}</div><div class="activity-meta"><time>${esc(activityTimeLabel(activity))}</time>${rewards ? `<span class="activity-reward">${esc(rewards)}</span>` : ''}</div></div></article>`;
      });
      const olderCount = activities.length - visibleActivities.length;
      if (olderCount > 0) {
        activityMarkup.push(`<button class="activity-more" type="button" data-activity-more aria-label="Show older notifications">See more<span>${olderCount} older</span></button>`);
      }
      $('#activityList').innerHTML = activityMarkup.join('');
    }
    function coatPhotoUrl(file, width) {
      return `https://commons.wikimedia.org/wiki/Special:FilePath/${encodeURIComponent(file)}?width=${width}`;
    }
    function coatFilePageUrl(file) {
      return `https://commons.wikimedia.org/wiki/File:${encodeURIComponent(file)}`;
    }
    const legacyCoatMap = {
      Orange: { pattern: 'Solid', color: 'Orange (red)' },
      Red: { pattern: 'Solid', color: 'Orange (red)' },
      Tilapia: { pattern: 'Tabby', color: 'Brown (chocolate)' },
      Calico: { pattern: 'Calico', color: 'Mixed / multicolor' },
      Tortoiseshell: { pattern: 'Tortoiseshell', color: 'Mixed / multicolor' },
      'Blue-Cream': { pattern: 'Tortoiseshell', color: 'Blue-Cream' },
      Tabby: { pattern: 'Tabby', color: 'Brown (chocolate)' },
      'Silver Tabby': { pattern: 'Tabby', color: 'Silver' },
      Smoke: { pattern: 'Smoke', color: 'Black' },
      Black: { pattern: 'Solid', color: 'Black' },
      Blue: { pattern: 'Solid', color: 'Blue (cool gray)' },
      Cream: { pattern: 'Solid', color: 'Cream' },
      White: { pattern: 'Solid', color: 'White' },
      Gray: { pattern: 'Solid', color: 'Blue (cool gray)' },
      Tuxedo: { pattern: 'Bicolor', color: 'Black' },
      Bicolor: { pattern: 'Bicolor', color: 'Mixed / multicolor' },
      'Mixed / unsure': { pattern: 'Other / unsure', color: 'Other / unsure' },
      'Other / unsure': { pattern: 'Other / unsure', color: 'Other / unsure' }
    };
    function normalizeCoatRecord(record) {
      if (coatPatterns.some((pattern) => pattern.name === record.pattern)) {
        if (!coatColors.includes(record.color)) record.color = 'Other / unsure';
        return;
      }
      const legacy = legacyCoatMap[String(record.color || '').trim()] || legacyCoatMap['Other / unsure'];
      record.pattern = legacy.pattern;
      record.color = legacy.color;
    }
    function populateCoatInputs() {
      const patternOptions = coatPatterns.map(({ name }) => `<option>${esc(name)}</option>`).join('');
      const colorOptions = coatColors.map((name) => `<option>${esc(name)}</option>`).join('');
      $('#catPattern').innerHTML = patternOptions;
      $('#missingPattern').innerHTML = patternOptions;
      $('#replyPhotoPattern').innerHTML = patternOptions;
      $('#catFilterPattern').innerHTML = '<option value="">All coat patterns</option>' + patternOptions;
      $('#catColor').innerHTML = colorOptions;
      $('#missingColor').innerHTML = colorOptions;
      $('#replyPhotoColor').innerHTML = colorOptions;
      $('#catFilterColor').innerHTML = '<option value="">All fur colors</option>' + colorOptions;
      $('#coatColorGuide').textContent = coatColors.join(' · ');
      $('#catPattern').value = 'Solid';
      $('#catColor').value = 'Orange (red)';
      $('#missingPattern').value = 'Other / unsure';
      $('#missingColor').value = 'Other / unsure';
      $('#replyPhotoPattern').value = 'Other / unsure';
      $('#replyPhotoColor').value = 'Other / unsure';
      updateUploadExperienceHint();
    }
    function updateUploadExperienceHint() {
      const pattern = coatPatterns.find((entry) => entry.name === $('#catPattern').value) || coatPatterns[coatPatterns.length - 1];
      $('#catExperienceHint').textContent = `${pattern.rarity} pattern · ${pattern.xp} XP for a new cat photo. Exact repeat photos from the same area halve cat XP each time (minimum 1). Rarity is a game estimate, not a population statistic.`;
    }
    function openDatabase() {
      return new Promise((resolve, reject) => {
        const request = indexedDB.open(`catster-local:${account.id}`, 1);
        request.onupgradeneeded = () => request.result.createObjectStore('app');
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
      });
    }
    function readDatabase() {
      return new Promise((resolve, reject) => {
        const request = database.transaction('app', 'readonly').objectStore('app').get('state');
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
      });
    }
    const save = () => {
      try { localStorage.setItem(storageKey, JSON.stringify(state)); } catch {}
      if (database) {
        try { database.transaction('app', 'readwrite').objectStore('app').put(state, 'state'); } catch {}
      }
    };
    async function initialize() {
      try {
        database = await openDatabase();
        const stored = await readDatabase();
        if (stored) {
          state = { ...defaultState, ...stored };
          hasActivityHistory = Array.isArray(stored.activities);
          if (stored.profileCreated === undefined) state.profileCreated = true;
        }
        else {
          try {
            const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
            if (saved) {
              state = { ...defaultState, ...saved };
              hasActivityHistory = Array.isArray(saved.activities);
              if (saved.profileCreated === undefined) state.profileCreated = true;
            }
          } catch {}
          save();
        }
      } catch {
        try {
          const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
          state = { ...defaultState, ...saved };
          hasActivityHistory = Array.isArray(saved.activities);
        } catch {}
      }
      // The authenticated SQLite user record owns the account identity and uploaded cats.
      state.name = account.name;
      state.profileCreated = true;
      state.cats = Array.isArray(initialCats) ? initialCats.map((cat) => ({ ...cat })) : [];
      if (!Array.isArray(state.claimed)) state.claimed = [];
      if (Array.isArray(initialAchievements)) {
        for (const item of initialAchievements) {
          if (item.achievementKey && !state.claimed.includes(item.achievementKey)) {
            state.claimed.push(item.achievementKey);
          }
        }
      }
      for (const cat of state.cats) {
        normalizeCoatRecord(cat);
        if (!Object.prototype.hasOwnProperty.call(catMomentLabels, cat.moment)) cat.moment = '';
        delete cat.breedClue;
        delete cat.special;
        const oldFat = Number(cat.fat);
        const oldGangster = Number(cat.gangster ?? cat.angas ?? 2.5);
        const toFiveStarScale = (value) => ratingValue(cat.ratingScale === 10 ? value / 2 : value > 5 ? value / 2 : value);
        cat.fat = toFiveStarScale(oldFat);
        cat.gangster = toFiveStarScale(oldGangster);
        cat.ratingScale = 5;
        delete cat.angas;
      }
      if (!Array.isArray(state.completed)) state.completed = [];
      if (!Array.isArray(state.claimed)) state.claimed = [];
      if (!Array.isArray(state.activities)) state.activities = [];
      state.activities = state.activities.filter((entry) => entry && typeof entry === 'object');
      if (!Array.isArray(state.ownedCollectibles)) state.ownedCollectibles = [];
      if (!Array.isArray(state.missingCats)) state.missingCats = [];
      for (const post of state.missingCats) normalizeCoatRecord(post);
      if (!hasActivityHistory) {
        state.activities = [
          ...userCats().map((cat) => ({
            id: `legacy-cat-${cat.id}`, kind: 'cat', title: 'Archived cat sighting',
            detail: `${cat.name || 'Unnamed cat'} · ${cat.pattern} · ${cat.color} · ${cat.area || 'Area not recorded'}; reward details unavailable`,
            xp: 0, coins: 0, occurredAt: cat.capturedAt || null
          })),
          ...state.missingCats.map((post) => ({
            id: `legacy-missing-${post.id}`, kind: 'missing', title: 'Archived missing-cat notice',
            detail: `${post.name || 'Unnamed cat'} · ${post.area || 'Area not recorded'}; original post time unavailable`,
            xp: 0, coins: 0, occurredAt: post.postedAt || null
          })),
          ...state.claimed.map((claim, index) => ({
            id: `legacy-claim-${index}-${claim}`,
            kind: String(claim).startsWith('lifetime-') ? 'achievement' : 'quest',
            title: String(claim).startsWith('lifetime-') ? 'Archived lifetime achievement' : 'Archived challenge completion',
            detail: `${String(claim).replace(/-/g, ' ')} · historical reward amount and exact time were not stored`,
            xp: 0, coins: 0, occurredAt: null
          }))
        ].sort((first, second) => (Date.parse(second.occurredAt || '') || 0) - (Date.parse(first.occurredAt || '') || 0));
      }
      const currentShopIds = new Set(shopItems.map((item) => item.id));
      state.ownedCollectibles = state.ownedCollectibles.filter((id) => currentShopIds.has(id));
      state.sharePins = Boolean(state.sharePins);
      populateCoatInputs();
      save();
      initializeMap();
      render();
      $('#missingDate').value = dateKey(new Date());
      updateLocationDisplay();
      requestCurrentLocation();
      if (!locationAccessError() && navigator.geolocation?.watchPosition) navigator.geolocation.watchPosition(setLocation, () => {}, { enableHighAccuracy: true, maximumAge: 10000, timeout: 20000 });
      scheduleDailyRefresh();
    }
    const initials = (name) => name.split(/\s+/).map((part) => part[0] || '').join('').slice(0, 2).toUpperCase();
    function currentTier() {
      let index = 0;
      while (index + 1 < levels.length && state.xp >= levels[index + 1].xp) index++;
      return { index, ...levels[index], next: levels[index + 1] };
    }
    function ratingValue(value) {
      const numeric = Number(value);
      if (!Number.isFinite(numeric)) return 2.5;
      return Math.round(Math.max(0.5, Math.min(5, numeric)) * 2) / 2;
    }
    function rarityForCat(cat) {
      const pattern = coatPatterns.find((entry) => entry.name === cat.pattern) || coatPatterns[coatPatterns.length - 1];
      return { ...pattern, pattern: pattern.name, name: pattern.rarity };
    }
    function repeatedPhotoCount(image, area) {
      if (!image) return 0;
      const normalizedArea = String(area || 'Butuan City').trim().toLowerCase();
      return userCats().filter((cat) =>
        cat.image === image && String(cat.area || 'Butuan City').trim().toLowerCase() === normalizedArea
      ).length;
    }
    function catExperience(cat, repeatCount) {
      return Math.max(1, Math.floor(rarityForCat(cat).xp * (0.5 ** repeatCount)));
    }
    function renderLevelCatalog(currentLevel) {
      $('#levelCatalog').innerHTML = levelGroups.map((group, groupIndex) => {
        const firstLevel = groupIndex * 10 + 1;
        const groupLevels = levels.slice(firstLevel - 1, firstLevel + 9);
        const entries = groupLevels.map((level) => {
          const reached = level.number <= currentLevel;
          const current = level.number === currentLevel;
          return `<div class="level-entry${reached ? ' reached' : ''}${current ? ' current' : ''}" data-level="${level.number}"${current ? ' aria-current="step"' : ''}><span class="level-entry-number">Level ${level.number}</span><span class="level-entry-name">${esc(level.name)}</span><span class="level-entry-xp">${level.xp.toLocaleString()} XP · +${level.coins} 🪙</span></div>`;
        }).join('');
        return `<section class="level-catalog-group"><h3 class="level-catalog-heading">Levels ${firstLevel}-${firstLevel + 9}: ${group.title}</h3>${entries}</section>`;
      }).join('');
    }
    function dateKey(date) {
      return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
    }
    function dailyActivityXp(now = new Date()) {
      const today = dateKey(now);
      return state.activities.reduce((total, activity) => {
        if (!activity.occurredAt) return total;
        const occurredAt = new Date(activity.occurredAt);
        return !Number.isNaN(occurredAt.getTime()) && dateKey(occurredAt) === today
          ? total + Math.max(0, Number(activity.xp) || 0)
          : total;
      }, 0);
    }
    function captureDate(cat) {
      if (!cat.capturedAt) return '';
      const date = new Date(cat.capturedAt);
      return Number.isNaN(date.getTime()) ? '' : dateKey(date);
    }
    function weekKey(date) {
      const monday = new Date(date);
      monday.setDate(monday.getDate() - (monday.getDay() + 6) % 7);
      return dateKey(monday);
    }
    function userCats() { return state.cats.filter((cat) => !cat.seeded); }
    function newFaceCats(cats = userCats()) { return cats.filter((cat) => cat.newFace !== false); }
    function distanceKm(cats) {
      const tagged = cats.filter((cat) => cat.locationSource === 'gps' && Number.isFinite(Number(cat.lat)) && Number.isFinite(Number(cat.lng)) && cat.capturedAt).sort((a, b) => new Date(a.capturedAt) - new Date(b.capturedAt));
      let total = 0;
      for (let index = 1; index < tagged.length; index++) {
        const previous = tagged[index - 1]; const current = tagged[index];
        const radians = (value) => value * Math.PI / 180;
        const latitudeDelta = radians(current.lat - previous.lat);
        const longitudeDelta = radians(current.lng - previous.lng);
        const arc = Math.sin(latitudeDelta / 2) ** 2 + Math.cos(radians(previous.lat)) * Math.cos(radians(current.lat)) * Math.sin(longitudeDelta / 2) ** 2;
        total += 6371 * 2 * Math.atan2(Math.sqrt(arc), Math.sqrt(1 - arc));
      }
      return total;
    }
    function coordinateDistanceKm(first, second) {
      const radians = (value) => value * Math.PI / 180;
      const latitudeDelta = radians(Number(second.lat) - Number(first.lat));
      const longitudeDelta = radians(Number(second.lng) - Number(first.lng));
      const arc = Math.sin(latitudeDelta / 2) ** 2 + Math.cos(radians(Number(first.lat))) * Math.cos(radians(Number(second.lat))) * Math.sin(longitudeDelta / 2) ** 2;
      return 6371 * 2 * Math.atan2(Math.sqrt(arc), Math.sqrt(1 - arc));
    }
    function areasMatch(first, second) {
      const normalize = (value) => String(value || '').trim().toLowerCase().replace(/[^a-z0-9 ]/g, '').replace(/\s+/g, ' ');
      const firstArea = normalize(first); const secondArea = normalize(second);
      return Boolean(firstArea && secondArea && (firstArea === secondArea || firstArea.includes(secondArea) || secondArea.includes(firstArea)));
    }
    function isNearMissingPost(post, candidate) {
      const postPinned = post.lastSeenLat != null && post.lastSeenLng != null && Number.isFinite(Number(post.lastSeenLat)) && Number.isFinite(Number(post.lastSeenLng));
      const candidatePinned = candidate.lat != null && candidate.lng != null && Number.isFinite(Number(candidate.lat)) && Number.isFinite(Number(candidate.lng));
      if (postPinned) return candidatePinned && coordinateDistanceKm({ lat: post.lastSeenLat, lng: post.lastSeenLng }, candidate) <= 5;
      return areasMatch(post.area, candidate.area);
    }
    function currentChallenges(period, now = new Date()) {
      const all = userCats();
      const today = dateKey(now);
      const thisWeek = weekKey(now);
      const dayCats = all.filter((cat) => captureDate(cat) === today);
      const weekCats = all.filter((cat) => cat.capturedAt && weekKey(new Date(cat.capturedAt)) === thisWeek);
      const areas = (cats) => new Set(cats.map((cat) => cat.area).filter(Boolean));
      const uniqueDays = (cats) => new Set(cats.map(captureDate).filter(Boolean));
      const daysSinceEpoch = Math.floor(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()) / 86400000);
      if (period === 'daily') {
        const fresh = newFaceCats(dayCats);
        const definitions = [
          { id: 'fresh-face', icon: '📷', title: 'Fresh Face', desc: 'Archive a cat you have not logged before.', progress: fresh.length, goal: 1, reward: 10, coins: 3 },
          { id: 'double-take', icon: '👀', title: 'Double Take', desc: 'Meet two different new cats today.', progress: fresh.length, goal: 2, reward: 15, coins: 3 },
          { id: 'color-pair', icon: '🎨', title: 'Color Pair', desc: 'Find new cats in two different fur colors.', progress: new Set(fresh.map((cat) => cat.color)).size, goal: 2, reward: 15, coins: 3 },
          { id: 'neighborhood-hop', icon: '🧭', title: 'Neighborhood Hop', desc: 'Walk to two neighborhoods and find a new face in each.', progress: areas(fresh).size, goal: 2, reward: 15, coins: 3 },
          { id: 'three-new-faces', icon: '🐾', title: 'Three New Faces', desc: 'Add three first-time cats to the archive.', progress: fresh.length, goal: 3, reward: 20, coins: 4 },
          { id: 'rare-peek', icon: '✨', title: 'Rare Pattern Peek', desc: 'Log a cat in a Rare or higher coat-pattern tier.', progress: fresh.filter((cat) => rarityForCat(cat).level >= 3).length, goal: 1, reward: 20, coins: 3 },
          { id: 'public-corner', icon: '📍', title: 'Public Corner Cat', desc: 'Find a new face somewhere beyond the usual street.', progress: fresh.filter((cat) => cat.placeType && cat.placeType !== 'Everyday street').length, goal: 1, reward: 15, coins: 3 },
          { id: 'mayors-visit', icon: '🏛️', title: 'The Mayor’s Visitor', desc: 'Meet a new cat at a City Hall public plaza.', progress: fresh.filter((cat) => cat.placeType === 'City hall plaza').length, goal: 1, reward: 15, coins: 3 },
          { id: 'mall-walker', icon: '🛍️', title: 'Mall Walker', desc: 'Spot a new cat in a mall common area.', progress: fresh.filter((cat) => cat.placeType === 'Shopping mall common area').length, goal: 1, reward: 15, coins: 3 }
        ];
        return [definitions[((daysSinceEpoch % definitions.length) + definitions.length) % definitions.length]];
      }
      if (period === 'weekly') {
        const fresh = newFaceCats(weekCats);
        const activeDays = uniqueDays(fresh).size;
        const walkDistance = distanceKm(weekCats);
        return [
          { id: 'three-neighborhoods', icon: '🗺️', title: 'The Neighborhood Circuit', desc: 'Find new cats in three different neighborhoods.', progress: areas(fresh).size, goal: 3, reward: 35, coins: 6 },
          { id: 'four-active-days', icon: '🌤️', title: 'Back Out There', desc: 'Find a new-to-the-archive cat on four different days this week.', progress: activeDays, goal: 4, reward: 40, coins: 8 },
          { id: 'gps-photo-walk', icon: '🥾', title: 'The Long Way Home', desc: 'Cover 1.5 km between GPS-tagged cat photos.', progress: Math.min(1.5, walkDistance), goal: 1.5, progressLabel: `${walkDistance.toFixed(1)} / 1.5 km`, reward: 50, coins: 8 },
          { id: 'public-service-pawtrol', icon: '🏛️', title: 'Public-Service Pawtrol', desc: 'Find cats at three different public-facing civic or work sites.', progress: new Set(weekCats.filter((cat) => ['City hall plaza', 'Public library', 'Hospital public area', 'Fire station frontage', 'Campus public grounds'].includes(cat.placeType)).map((cat) => cat.placeType)).size, goal: 3, reward: 50, coins: 8 },
          { id: 'mall-route', icon: '🛍️', title: 'Mall Cat Circuit', desc: 'Meet cats at two different malls or mall common areas.', progress: weekCats.filter((cat) => cat.placeType === 'Shopping mall common area').length, goal: 2, reward: 35, coins: 6 }
        ];
      }
      if (period === 'monthly') {
        const currentMonth = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
        const fresh = newFaceCats(all.filter((cat) => captureDate(cat).slice(0, 7) === currentMonth));
        const unusualPlaces = new Set(fresh.filter((cat) => cat.placeType && cat.placeType !== 'Everyday street').map((cat) => cat.placeType));
        const monthlyAreas = areas(fresh).size;
        return [
          { id: 'pattern-sampler', icon: '🧶', title: 'The Pattern Sampler', desc: 'Find cats with five different coat patterns this month.', progress: new Set(fresh.map((cat) => cat.pattern)).size, goal: 5, reward: 50, coins: 15 },
          { id: 'rare-pattern-month', icon: '✨', title: 'Rare Pattern Field Note', desc: 'Record a cat with a Rare or higher coat-pattern tier.', progress: fresh.filter((cat) => rarityForCat(cat).level >= 3).length, goal: 1, reward: 60, coins: 23 },
          { id: 'public-corners', icon: '🕵️', title: 'The Curious-Corner Atlas', desc: 'Find cats at three different kinds of public places.', progress: unusualPlaces.size, goal: 3, reward: 50, coins: 14 },
          { id: 'public-service-monthly', icon: '🏛️', title: 'Public-Service Catwalk', desc: 'Archive cats at four different public-facing work sites.', progress: new Set(fresh.filter((cat) => ['City hall plaza', 'Public library', 'Hospital public area', 'Fire station frontage', 'Campus public grounds'].includes(cat.placeType)).map((cat) => cat.placeType)).size, goal: 4, reward: 60, coins: 18 },
          { id: 'city-census', icon: '🏙️', title: 'City Cat Census', desc: 'Archive 20 new faces across at least 8 neighborhoods.', progress: Math.min(20, fresh.length), goal: 20, progressLabel: `${fresh.length} / 20 new cats · ${monthlyAreas} / 8 areas`, percent: Math.min(fresh.length / 20, monthlyAreas / 8) * 100, isComplete: fresh.length >= 20 && monthlyAreas >= 8, reward: 75, coins: 30 }
        ];
      }
      return [];
    }
    function lifetimeAchievements() {
      const cats = userCats();
      const fresh = newFaceCats(cats);
      const sleepingMoments = new Set(fresh.filter((cat) =>
        ['curled', 'belly-up', 'sideways', 'contortion', 'paw-face', 'tucked-in', 'social-nap'].includes(cat.moment)
      ).map((cat) => cat.moment)).size;
      const unusualMoments = ['contortion', 'box', 'blep', 'sploot', 'odd-spot'];
      const confirmedReunions = state.missingCats.flatMap((post) => Array.isArray(post.replies) ? post.replies : [])
        .filter((reply) => reply.user === state.name && reply.rewardedAt).length;
      return [
        { id: 'first-photo', icon: '📸', title: 'First Street Photo', desc: 'Your first cat added to the neighborhood archive.', progress: cats.length, goal: 1, reward: 15, coins: 3 },
        { id: 'ten-new-faces', icon: '🐈', title: 'Double Digits', desc: 'Find ten cats who are new to the archive.', progress: fresh.length, goal: 10, reward: 25, coins: 5 },
        { id: 'fifty-new-faces', icon: '📚', title: 'The Great Cat Census', desc: 'Build a record of fifty different cats.', progress: fresh.length, goal: 50, reward: 40, coins: 17 },
        { id: 'hundred-new-faces', icon: '🐾', title: 'Century of Cats', desc: 'Archive one hundred new-to-you cats.', progress: fresh.length, goal: 100, reward: 60, coins: 25 },
        { id: 'two-fifty-new-faces', icon: '🏆', title: 'Neighborhood Cat Historian', desc: 'Archive 250 new-to-you cats.', progress: fresh.length, goal: 250, reward: 100, coins: 40 },
        { id: 'ten-neighborhoods', icon: '🗺️', title: 'Neighborhood Cartographer', desc: 'Photograph cats in ten different neighborhoods.', progress: new Set(cats.map((cat) => cat.area).filter(Boolean)).size, goal: 10, reward: 25, coins: 12 },
        { id: 'six-patterns', icon: '🌈', title: 'Pattern Field Guide', desc: 'Find cats with six different coat patterns.', progress: new Set(fresh.map((cat) => cat.pattern)).size, goal: 6, reward: 25, coins: 8 },
        { id: 'color-archive', icon: '🎨', title: 'Fur-Color Archive', desc: 'Record cats in twelve different fur colors.', progress: new Set(fresh.map((cat) => cat.color)).size, goal: 12, reward: 30, coins: 17 },
        { id: 'rare-pattern-three', icon: '✨', title: 'Rare Coat Scout', desc: 'Post three new cats with Rare or rarer coat patterns.', progress: fresh.filter((cat) => rarityForCat(cat).level >= 3).length, goal: 3, reward: 40, coins: 12 },
        { id: 'very-rare-finder', icon: '💎', title: 'Very Rare Sighting', desc: 'Add a new cat with a Very Rare or Exceptional coat pattern.', progress: fresh.filter((cat) => rarityForCat(cat).level >= 4).length, goal: 1, reward: 60, coins: 18 },
        { id: 'salmiak-finder', icon: '🧂', title: 'Salmiak Seeker', desc: 'Document a new Salmiak-pattern cat.', progress: fresh.filter((cat) => cat.pattern === 'Salmiak').length, goal: 1, reward: 75, coins: 20 },
        { id: 'sleep-pose-sampler', icon: '😴', title: 'Nap Pose Naturalist', desc: 'Tag five different common cat sleeping positions.', progress: sleepingMoments, goal: 5, reward: 30, coins: 12 },
        { id: 'contortionist-nap', icon: '🤸', title: 'Contortionist Nap', desc: 'Capture a cat in a tagged contortionist nap.', progress: fresh.filter((cat) => cat.moment === 'contortion').length, goal: 1, reward: 20, coins: 7 },
        { id: 'unusual-safe-spot', icon: '🔎', title: 'Curious-Corner Collector', desc: 'Tag five cats in unusual but safe public spots.', progress: fresh.filter((cat) => cat.moment === 'odd-spot').length, goal: 5, reward: 35, coins: 12 },
        { id: 'rare-cat-moment', icon: '🌟', title: 'Rare Moment, Rare Coat', desc: 'Photograph a Very Rare or Exceptional new cat in an unusual pose or safe public spot.', progress: fresh.filter((cat) => rarityForCat(cat).level >= 4 && unusualMoments.includes(cat.moment)).length, goal: 1, reward: 75, coins: 20 },
        { id: 'first-reunion', icon: '💚', title: 'Neighborhood Hero', desc: 'Have an owner confirm one of your possible matches as a reunion.', progress: confirmedReunions, goal: 1, reward: 30, coins: 10 },
        { id: 'five-reunions', icon: '🏡', title: 'Homecoming Helper', desc: 'Help reunite five missing cats, confirmed by their owners.', progress: confirmedReunions, goal: 5, reward: 75, coins: 25 }
      ].map((item) => ({ ...item, done: item.progress >= item.goal }));
    }
    function moniker() {
      const counts = newFaceCats().reduce((result, cat) => { result[cat.pattern] = (result[cat.pattern] || 0) + 1; return result; }, {});
      const favorite = Object.entries(counts).sort((a, b) => b[1] - a[1])[0];
      const nicknames = { Solid: '🎨 Solid-Coat Spotter', Bicolor: '🎩 Bicolor Collector', Tabby: '🐯 Tabby Townie', Tortoiseshell: '🧶 Tortie Connoisseur', Calico: '🎨 Calico Collector', Colorpoint: '🌙 Colorpoint Scout', Mink: '🩵 Mink-Coat Spotter', Sepia: '☕ Sepia Cat Collector', Smoke: '🌫️ Smoke-Coat Spotter', Shaded: '✨ Shaded-Coat Collector', Chinchilla: '❄️ Chinchilla Coat Hunter', Salmiak: '🧂 Salmiak Pattern Seeker', 'Other / unsure': '🐾 Coat-Pattern Detective' };
      return favorite && favorite[1] > 1 ? nicknames[favorite[0]] : '🐾 Neighborhood Cat Friend';
    }
    function timeLabel(cat) {
      if (!cat.capturedAt) return cat.time || 'just now';
      const capturedAt = new Date(cat.capturedAt);
      if (Number.isNaN(capturedAt.getTime())) return cat.time || 'time unknown';
      const minutes = Math.max(0, Math.floor((Date.now() - capturedAt.getTime()) / 60000));
      if (minutes < 1) return 'just now';
      if (minutes < 60) return `${minutes} min ago`;
      const hours = Math.floor(minutes / 60);
      if (hours < 24) return `${hours} hr ago`;
      const days = Math.floor(hours / 24);
      return `${days} day${days === 1 ? '' : 's'} ago`;
    }
    function renderSighting(cat, distance = null) {
      const placeRole = cat.placeMoniker || placeProfiles[cat.placeType]?.moniker;
      const rarity = rarityForCat(cat);
      const moment = momentLabel(cat.moment);
      return `<article class="sighting"><img src="${esc(cat.image)}" alt="${esc(cat.color)} ${esc(cat.pattern)} cat, ${esc(cat.name)}"><div><div class="sighting-name">${esc(cat.name)}</div><div class="sighting-meta">${esc(cat.area || 'Butuan City')}</div><div class="tag-row"><span class="tag">${esc(cat.pattern)} · ${esc(cat.color)}</span><span class="tag rarity-tag">${rarity.name}</span>${placeRole ? `<span class="tag">${esc(placeRole)}</span>` : ''}${moment ? `<span class="tag">${esc(moment)}</span>` : ''}${distance == null ? '' : `<span class="tag coral">${distance.toFixed(1)} km away</span>`}</div></div><span class="sighting-time">${esc(timeLabel(cat))}</span></article>`;
    }
    function renderRecentSightings() {
      if (!currentLocation || !hasFreshLocation()) {
        $('#recentSightings').innerHTML = '<div class="empty-state">Allow GPS to see recent cat posts within 10 km of your location.</div>';
        return;
      }
      const nearby = userCats().filter((cat) => {
        const capturedAt = new Date(cat.capturedAt || '');
        return !Number.isNaN(capturedAt.getTime()) &&
          cat.lat != null && cat.lng != null &&
          Number.isFinite(Number(cat.lat)) && Number.isFinite(Number(cat.lng));
      }).map((cat) => ({ cat, distance: coordinateDistanceKm(currentLocation, cat) }))
        .filter((entry) => entry.distance <= 10)
        .sort((first, second) => new Date(second.cat.capturedAt) - new Date(first.cat.capturedAt))
        .slice(0, 3);
      $('#recentSightings').innerHTML = nearby.length
        ? nearby.map(({ cat, distance }) => renderSighting(cat, distance)).join('')
        : '<div class="empty-state">No GPS-tagged cat posts within 10 km yet.</div>';
    }
    function renderMissingCats() {
      const posts = [...state.missingCats].reverse();
      $('#missingCatList').innerHTML = posts.length ? posts.map((post) => {
        const parsedDate = new Date(`${post.lastSeenDate}T12:00:00`);
        const dateLabel = Number.isNaN(parsedDate.getTime()) ? post.lastSeenDate : parsedDate.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });
        const phoneHref = post.contact.replace(/[^\d+]/g, '');
        const replies = Array.isArray(post.replies) ? post.replies : [];
        const found = post.status === 'found';
        const canConfirmMatch = post.owner === state.name && !found && !post.winningReplyId;
        const replyMarkup = replies.length ? replies.map((reply) => {
          const confirmed = post.winningReplyId === reply.id;
          const confirmAction = canConfirmMatch ? `<button type="button" class="missing-confirm-match" data-confirm-reunion="${esc(post.id)}" data-reunion-reply="${esc(reply.id)}">Confirm reunion · +50 XP +15 coins</button>` : '';
          return `<article class="missing-reply"><img class="missing-reply-photo" src="${esc(reply.image)}" alt="Possible match photo"><div><div class="missing-reply-title">Possible match · ${esc(reply.user)}${confirmed ? ' · <span class="missing-reunited">REUNITED</span>' : ''}</div><div class="missing-reply-copy">${esc(reply.pattern || 'Pattern unsure')} · ${esc(reply.color || 'Color unsure')} · ${esc(reply.area)}${reply.note ? ` · ${esc(reply.note)}` : ''}</div></div>${confirmAction}</article>`;
        }).join('') : '<div class="missing-detail">No possible matches yet.</div>';
        const ownerAction = post.owner === state.name ? `<button type="button" class="text-action" data-toggle-missing-status="${esc(post.id)}">${found ? 'Mark still missing' : 'Mark as found'}</button>` : '';
        const matchAction = found ? '' : `<button type="button" class="text-action" data-reply-missing="${esc(post.id)}">＋ I spotted a possible match</button>`;
        return `<article class="missing-card" data-status="${found ? 'found' : 'missing'}" data-missing-open="${esc(post.id)}" tabindex="0" aria-label="Open missing-cat thread for ${esc(post.name)}"><div class="missing-poster-banner"><span>${found ? 'FOUND' : 'MISSING CAT ALERT'}</span><span>${esc(post.area)}</span></div><img class="missing-photo" src="${esc(post.image)}" alt="Missing cat named ${esc(post.name)}"><div class="missing-poster-info">${found ? '<span class="missing-found-badge">FOUND</span>' : ''}<div class="missing-name">${esc(post.name)} ${found ? 'was found' : 'is missing'}</div><div class="missing-detail">Posted by ${esc(post.owner || 'Catster member')} · ${esc(post.pattern || 'Pattern unsure')} · ${esc(post.color || 'Color unsure')}</div><div class="missing-detail">Last seen ${esc(dateLabel)} · ${esc(post.area)}</div>${post.marks ? `<div class="missing-detail">Marks: ${esc(post.marks)}</div>` : ''}${post.reward ? `<span class="missing-reward">${esc(post.reward)}</span>` : ''}</div><div class="missing-actions"><a class="missing-contact" href="tel:${esc(phoneHref)}" aria-label="Call owner at ${esc(post.contact)}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.2-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.8 2.1Z"/></svg>Call owner</a>${matchAction}${ownerAction}</div><div class="missing-thread"><div class="missing-thread-head"><strong>${replies.length} possible ${replies.length === 1 ? 'match' : 'matches'}</strong><span>${found ? 'Found · poster retained' : 'Replies from cat-spotters'}</span></div>${replyMarkup}</div></article>`;
      }).join('') : '<div class="empty-state">No missing-cat notices yet. Add a clear photo and last-seen details to start a search.</div>';
    }
    function selectedReplyPost() { return state.missingCats.find((post) => post.id === $('#matchReplyPostId').value); }
    function selectedReplyCat() { return state.cats.find((cat) => cat.id === $('#replyCatSelect').value && !cat.seeded); }
    function updateReplySubmit() {
      const post = selectedReplyPost();
      const hint = $('#matchReplyHint');
      const submit = $('#matchReplySubmit');
      if (!post || post.status === 'found') { submit.disabled = true; hint.textContent = post ? 'This notice is already marked found.' : 'Choose a missing-cat notice first.'; return; }
      let candidate = null;
      if (replyPhotoMode === 'saved') {
        const cat = selectedReplyCat();
        if (cat) {
          $('#replySavedPreview').src = cat.image;
          $('#replySavedPreview').classList.add('visible');
          candidate = { lat: cat.lat, lng: cat.lng, area: cat.area };
        } else $('#replySavedPreview').classList.remove('visible');
      } else if (pendingReplyImage && hasFreshLocation()) {
        candidate = { lat: currentLocation.lat, lng: currentLocation.lng, area: $('#replyArea').value.trim() };
      }
      const nearEnough = Boolean(post && candidate && isNearMissingPost(post, candidate));
      const similarConfirmed = $('#replyLooksSimilar').checked;
      submit.disabled = !(nearEnough && similarConfirmed);
      hint.textContent = !candidate ? (replyPhotoMode === 'saved' ? 'Choose a saved cat photo, or switch to a fresh photo.' : 'Add a fresh photo and GPS fix.') : !nearEnough ? 'This photo must be within 5 km of a pinned report or match its named area.' : similarConfirmed ? 'Area matches. Ready to reply.' : 'Confirm the photo looks similar to the missing cat.';
    }
    function setReplyPhotoMode(mode) {
      replyPhotoMode = mode;
      const useSaved = mode === 'saved';
      $('#replySavedTab').classList.toggle('active', useSaved);
      $('#replyCameraTab').classList.toggle('active', !useSaved);
      $('#replySavedTab').setAttribute('aria-selected', String(useSaved));
      $('#replyCameraTab').setAttribute('aria-selected', String(!useSaved));
      $('#replySavedPanel').hidden = !useSaved;
      $('#replyCameraPanel').hidden = useSaved;
      if (!useSaved) requestCurrentLocation();
      updateReplySubmit();
    }
    function openMatchReply(postId) {
      const post = state.missingCats.find((entry) => entry.id === postId);
      if (!post || post.status === 'found') return;
      $('#matchReplyPostId').value = post.id;
      $('#matchReplyTitle').textContent = `Possible match for ${post.name}`;
      $('#matchReplySubcopy').textContent = `Last seen near ${post.area}`;
      $('#replyArea').value = post.area || '';
      $('#replyLooksSimilar').checked = false;
      $('#replyNote').value = '';
      $('#replyPhotoInput').value = '';
      $('#replyPhotoPreview').removeAttribute('src');
      $('#replyPhotoPreview').classList.remove('visible');
      $('#replyPhotoEmpty').style.display = 'block';
      const savedCats = userCats().filter((cat) => cat.image);
      $('#replyCatSelect').innerHTML = savedCats.map((cat) => `<option value="${esc(cat.id)}">${esc(cat.name)} · ${esc(cat.pattern)} · ${esc(cat.color)} · ${esc(cat.area || 'Area unknown')}</option>`).join('') || '<option value="">No saved cat photos yet</option>';
      if (savedCats.length) $('#replyArea').value = savedCats[0].area || post.area || '';
      pendingReplyImage = '';
      $('#matchReplyModal').classList.add('open');
      setReplyPhotoMode(savedCats.length ? 'saved' : 'live');
    }
    function renderCatCard(cat) {
      const placeRole = cat.placeMoniker || placeProfiles[cat.placeType]?.moniker;
      const rarity = rarityForCat(cat);
      const moment = momentLabel(cat.moment);
      return `<article class="cat-card"><img class="cat-photo" src="${esc(cat.image)}" alt="${esc(cat.color)} ${esc(cat.pattern)} cat, ${esc(cat.name)}"><div class="cat-info"><h3>${esc(cat.name)}</h3><div class="cat-location"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>${esc(cat.area || 'Butuan City')}</div><div class="tag-row"><span class="tag">${esc(cat.pattern)} · ${esc(cat.color)}</span><span class="tag rarity-tag">${rarity.name} · ${rarity.xp} XP</span>${placeRole ? `<span class="tag">${esc(placeRole)}</span>` : ''}${moment ? `<span class="tag coral">${esc(moment)}</span>` : ''}</div><div class="rating-line"><span>◉ Fatness <b class="rating">${cat.fat}/5</b></span><span>⚡ Gangster <b class="rating">${cat.gangster}/5</b></span></div></div></article>`;
    }
    function renderMapPins() {
      if (!leafletMap || !catMarkerLayer) return;
      catMarkerLayer.clearLayers();
      const myVisibleCats = state.cats.filter((cat) => cat.seeded || state.sharePins);
      const seenIds = new Set(myVisibleCats.map((c) => c.id));
      const visibleCats = [...myVisibleCats, ...publicMapPins.filter((c) => !seenIds.has(c.id))];
      visibleCats.forEach((cat) => {
        if (cat.lat == null || cat.lng == null || !Number.isFinite(Number(cat.lat)) || !Number.isFinite(Number(cat.lng))) return;
        const icon = L.divIcon({ className: 'cat-marker-shell', html: `<div class="leaflet-cat-marker"><img src="${esc(cat.image)}" alt=""></div>`, iconSize: [38, 38], iconAnchor: [19, 34], popupAnchor: [0, -31] });
        const placeRole = cat.placeMoniker || placeProfiles[cat.placeType]?.moniker;
        const placeLine = cat.placeType ? `<br>${esc(placeRole || cat.placeType)} · ${esc(cat.placeType)}` : '';
        const popup = `<strong>${esc(cat.name)}</strong><br>${esc(cat.pattern)} · ${esc(cat.color)} · ${esc(cat.area || 'Butuan City')}${placeLine}<br>Fatness ${cat.fat}/5 · Gangster ${cat.gangster}/5`;
        L.marker([Number(cat.lat), Number(cat.lng)], { icon }).bindPopup(popup).addTo(catMarkerLayer);
      });
      const missingPins = state.missingCats.filter((post) =>
        post.lastSeenLat != null && post.lastSeenLng != null &&
        Number.isFinite(Number(post.lastSeenLat)) && Number.isFinite(Number(post.lastSeenLng)));
      missingPins.forEach((post) => {
        const isFound = post.status === 'found';
        const icon = L.divIcon({
          className: 'missing-marker-shell',
          html: `<div class="leaflet-missing-marker" style="box-shadow:0 0 0 6px rgba(217,56,56,0.35),0 0 18px 5px rgba(217,56,56,0.75)" aria-hidden="true"><span>${isFound ? '✓' : '!'}</span></div>`,
          iconSize: [38, 38], iconAnchor: [19, 34], popupAnchor: [0, -31]
        });
        const popup = `<strong>${isFound ? 'Reunited cat' : 'Missing cat alert'} · ${esc(post.name)}</strong><br>Last seen ${esc(post.area)} · ${esc(post.lastSeenDate || 'date not recorded')}<br>${esc(post.pattern || 'Pattern unsure')} · ${esc(post.color || 'Color unsure')}`;
        L.marker([Number(post.lastSeenLat), Number(post.lastSeenLng)], { icon }).bindPopup(popup).addTo(catMarkerLayer);
      });
      $('#mapCount').textContent = `${String(visibleCats.length).padStart(2, '0')} SPOTS${missingPins.length ? ` · ${missingPins.length} MISSING` : ''}`;
    }
    function initializeMap() {
      if (!window.L) {
        $('#leafletMap').innerHTML = '<div class="empty-state">Map tiles could not load. Check your connection.</div>';
        return;
      }
      if (leafletMap) return;
      refreshPublicMapPins();
      leafletMap = L.map('leafletMap', { zoomControl: true, scrollWheelZoom: false }).setView([8.947, 125.543], 14);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noreferrer">OpenStreetMap</a>' }).addTo(leafletMap);
      catMarkerLayer = L.layerGroup().addTo(leafletMap);
      leafletMap.on('moveend', () => { if ($('#catFilterArea').value === '__map_bounds__') renderCollection(); });
      renderMapPins();
      requestAnimationFrame(() => leafletMap.invalidateSize());
    }
    function renderAchievements(target) {
      const allItems = lifetimeAchievements();
      const visibleItems = questShowAll.lifetime ? allItems : allItems.slice(0, 4);
      const markup = visibleItems.map((item) => {
        const percent = Math.min(100, item.progress / item.goal * 100);
        const label = item.progressLabel || `${Math.min(item.progress, item.goal)} / ${item.goal}`;
        return `<div class="achievement ${item.done ? '' : 'locked'}"><div class="achievement-icon">${item.icon}</div><div style="flex:1;min-width:0"><strong>${item.title}${item.done ? ' · unlocked' : ''}</strong><small>${item.desc}</small><div class="achievement-progress"><span style="width:${percent}%"></span></div><small>${label} · +${item.reward} XP · +${coinsForAchievement(item)} coins</small></div></div>`;
      });
      if (!questShowAll.lifetime && allItems.length > 4) {
        markup.push(`<button class="activity-more" type="button" data-achievement-more aria-label="View more lifetime achievements">View more<span>${allItems.length - 4} more</span></button>`);
      }
      $(target).innerHTML = markup.join('');
    }
    function renderQuests() {
      document.querySelectorAll('[data-quest-period]').forEach((tab) => {
        const active = tab.dataset.questPeriod === activeQuestPeriod;
        tab.classList.toggle('active', active);
        tab.setAttribute('aria-selected', String(active));
      });
      const isLifetime = activeQuestPeriod === 'lifetime';
      $('#questPeriodNote').textContent = isLifetime ? 'Permanent, one-time cat milestones. Daily, weekly, and monthly quests are tracked separately.' : activeQuestPeriod === 'daily' ? 'Today’s mission changes at local midnight. Meet new faces to unlock more of the archive.' : activeQuestPeriod === 'weekly' ? 'A fresh route every Monday. GPS-tagged photos help estimate distance.' : 'Monthly goals reset on the first. Coat-pattern rarity is a Catster game estimate.';
      $('#questList').hidden = isLifetime;
      $('#achievementHeading').hidden = !isLifetime;
      $('#achievementList').hidden = !isLifetime;
      if (isLifetime) return;
      const periodKey = activeQuestPeriod === 'daily' ? dateKey(new Date()) : activeQuestPeriod === 'weekly' ? weekKey(new Date()) : `${new Date().getFullYear()}-${String(new Date().getMonth() + 1).padStart(2, '0')}`;
      const items = currentChallenges(activeQuestPeriod);
      const visibleItems = questShowAll[activeQuestPeriod] ? items : items.slice(0, 4);
      const markup = visibleItems.map((item) => {
        const claimKey = `${activeQuestPeriod}-${periodKey}-${item.id}`;
        const claimed = state.claimed.includes(claimKey);
        const complete = item.isComplete ?? item.progress >= item.goal;
        const percent = item.percent ?? Math.min(100, item.progress / item.goal * 100);
        const progressLabel = item.progressLabel || `${Math.min(item.progress, item.goal)} / ${item.goal}`;
        return `<article class="quest"><div class="quest-icon">${item.icon}</div><div><div class="quest-title">${item.title}${claimed ? ' ✓' : ''}</div><div class="quest-desc">${item.desc}</div><div class="quest-progress"><span style="width:${percent}%"></span></div><div class="quest-progress-copy">${progressLabel}</div></div><div class="quest-reward">${claimed ? 'DONE' : `+${item.reward} XP<br>+${coinsForAchievement(item)} coins`}</div></article>`;
      });
      if (!questShowAll[activeQuestPeriod] && items.length > 4) {
        markup.push(`<button class="activity-more" type="button" data-quest-more aria-label="View more ${activeQuestPeriod} achievements">View more<span>${items.length - 4} more</span></button>`);
      }
      $('#questList').innerHTML = markup.join('');
    }
    function dailyDemoXp(name, today) {
      let hash = 2166136261;
      for (const character of `${today}|${name}`) {
        hash ^= character.charCodeAt(0);
        hash = Math.imul(hash, 16777619);
      }
      return 75 + (hash >>> 0) % 550;
    }
    function tierForXp(xpValue) {
      let index = 0;
      while (index + 1 < levels.length && xpValue >= levels[index + 1].xp) index++;
      return { index, level: index + 1, ...levels[index] };
    }
    function renderLeaders() {
      const today = dateKey(new Date());
      const demos = [
        { name: 'Jules Dela Cruz', cats: 18, img: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=100&q=75' },
        { name: 'kenji.jpg', cats: 11, img: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=75' },
        { name: 'Pia M.', cats: 8, img: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=75' },
        { name: 'Ming the Merciful', cats: 2, img: 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=100&q=75' }
      ].map((person) => {
        const xp = dailyDemoXp(person.name, today);
        const tier = tierForXp(xp);
        return { ...person, xp, level: tier.level, levelMoniker: tier.name };
      });
      const myTier = currentTier();
      const people = [
        ...demos,
        {
          name: state.name,
          cats: newFaceCats().length,
          xp: dailyActivityXp(),
          level: myTier.index + 1,
          levelMoniker: myTier.name,
          img: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=75',
          you: true
        }
      ].sort((a, b) => (b.level - a.level) || (b.xp - a.xp));
      const rank = people.findIndex((person) => person.you) + 1;
      $('#myRank').textContent = `#${rank}`;
      const rankedPeople = people.map((person, index) => ({ ...person, rank: index + 1 }));
      const visiblePeople = rank <= 3 ? rankedPeople.slice(0, 3) : [...rankedPeople.slice(0, 3), rankedPeople[rank - 1]];
      $('#leaderList').innerHTML = visiblePeople.map((person) => `<div class="leader-row ${person.you ? 'you' : ''}"><span class="leader-place">${person.rank}</span><img class="avatar" src="${person.you && state.profilePhoto ? esc(state.profilePhoto) : person.img}" alt=""><div><div class="leader-name">${esc(person.name)}${person.you ? ' (you)' : ''}</div><div class="leader-title">${esc(person.levelMoniker)} · ${person.cats} cats</div></div><span class="leader-xp">LVL ${String(person.level).padStart(2, '0')}</span></div>`).join('');
    }
    let dailyRefreshTimer = null;
    function scheduleDailyRefresh() {
      clearTimeout(dailyRefreshTimer);
      const now = new Date();
      const nextMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 50);
      dailyRefreshTimer = setTimeout(() => {
        renderLeaders();
        renderQuests();
        scheduleDailyRefresh();
      }, nextMidnight.getTime() - now.getTime());
    }
    function renderCatBreakdown() {
      const categories = coatPatterns.map((pattern) => ({ ...pattern, count: 0 }));
      const indexByPattern = new Map(categories.map((pattern, index) => [pattern.name, index]));
      userCats().forEach((cat) => {
        const index = indexByPattern.has(cat.pattern) ? indexByPattern.get(cat.pattern) : categories.length - 1;
        categories[index].count++;
      });
      $('#coatFamilyGrid').innerHTML = categories.map((pattern) => {
        const patternCoins = Math.max(2, Math.round(pattern.xp / 10));
        return `<button type="button" class="coat-family" data-coat-pattern="${esc(pattern.name)}" aria-label="Learn about ${esc(pattern.name)} coat pattern, ${esc(pattern.rarity)}, ${pattern.xp} XP, ${patternCoins} coins"><strong>${esc(pattern.name)} · ${esc(pattern.rarity)}</strong><span class="coat-family-detail"><img class="coat-family-thumb" src="${esc(coatPhotoUrl(pattern.imageFile, 160))}" alt="" loading="lazy"><span class="coat-family-description">${esc(pattern.description)}</span></span><small>+${pattern.xp} XP · +${patternCoins} coins · ${pattern.count} collected</small></button>`;
      }).join('');
      const total = categories.reduce((sum, category) => sum + category.count, 0);
      $('#pieTotal').textContent = total;
      let end = 0;
      const stops = categories.filter((category) => category.count).map((category) => {
        const start = end;
        end += category.count / total * 100;
        return `${category.color} ${start}% ${end}%`;
      });
      $('#catPieChart').style.background = total ? `conic-gradient(${stops.join(', ')})` : '#e9eee9';
      $('#catPieChart').setAttribute('aria-label', `Cat photo breakdown by coat pattern: ${categories.map((pattern) => `${pattern.name} ${pattern.count}`).join(', ')}`);
      $('#catBreakdownLegend').innerHTML = categories.map((pattern) => `<div class="chart-legend-row"><span class="chart-swatch" style="background:${pattern.color}"></span><span>${esc(pattern.name)}</span><strong>${pattern.count}</strong></div>`).join('');
      const colorCounts = new Map(coatColors.map((color) => [color, 0]));
      userCats().forEach((cat) => colorCounts.set(cat.color, (colorCounts.get(cat.color) || 0) + 1));
      if ($('#catColorLegend')) {
        $('#catColorLegend').innerHTML = [...colorCounts].filter(([, count]) => count > 0).map(([color, count]) => `<span class="field-guide-color">${esc(color)}<strong>${count}</strong></span>`).join('') || '<span class="field-guide-color">No fur colors recorded yet</span>';
      }
    }
    function renderShop() {
      const owned = new Set(state.ownedCollectibles);
      $('#coinBalance').textContent = Number(state.coins || 0).toLocaleString();
      const ownedItems = state.ownedCollectibles
        .map((id) => shopItems.find((item) => item.id === id))
        .filter(Boolean);
      $('#collectibleShelf').classList.toggle('has-collectibles', ownedItems.length > 0);
      $('#collectibleShelf').innerHTML = shelfCategories.map((category) => {
        const categoryItems = ownedItems.filter((item) => item.category === category.id);
        const latestItem = categoryItems[categoryItems.length - 1];
        const slotDescription = categoryItems.length === 0
          ? 'Empty display spot'
          : categoryItems.length === 1
            ? latestItem.name
            : `${categoryItems.length} collected`;
        return `<div class="shelf-slot ${latestItem ? 'filled' : ''}" title="${esc(categoryItems.map((item) => item.name).join(', ') || slotDescription)}"><span class="shelf-icon">${latestItem ? latestItem.icon : category.icon}</span><strong>${esc(category.label)}</strong><small>${esc(slotDescription)}</small></div>`;
      }).join('');
      $('#shelfCaption').textContent = ownedItems.length
        ? `${ownedItems.length} treasure${ownedItems.length === 1 ? '' : 's'} collected.`
        : 'Three display spots are ready for beds, scratchers, and toys you earn.';
      $('#shopGrid').innerHTML = shopItems
        .filter((item) => !item.requires || owned.has(item.requires))
        .map((item) => {
          const isOwned = owned.has(item.id);
          const canAfford = Number(state.coins || 0) >= item.cost;
          const buttonLabel = isOwned ? 'On shelf' : canAfford ? 'Add to shelf' : 'Need coins';
          return `<article class="shop-item"><div class="shop-icon">${item.icon}</div><div><div class="shop-name">${esc(item.name)}</div><div class="shop-cost">🪙 ${item.cost}${item.tier ? ` · ${item.tier}` : ''}</div></div><button class="shop-buy" type="button" data-shop-buy="${item.id}" ${isOwned || !canAfford ? 'disabled' : ''}>${buttonLabel}</button></article>`;
        }).join('');
    }
    function populateCollectionMapFilters() {
      const previousPlace = $('#catFilterPlace').value;
      const previousArea = $('#catFilterArea').value;
      const mappedCats = state.cats.filter((cat) => cat.lat != null && cat.lng != null && Number.isFinite(Number(cat.lat)) && Number.isFinite(Number(cat.lng)));
      const placeTypes = [...new Set(mappedCats.map((cat) => cat.placeType).filter(Boolean))].sort((a, b) => a.localeCompare(b));
      const areas = [...new Set(mappedCats.map((cat) => cat.area).filter(Boolean))].sort((a, b) => a.localeCompare(b));
      $('#catFilterPlace').innerHTML = '<option value="">All GPS-mapped place types</option>' + placeTypes.map((place) => `<option value="${esc(place)}">${esc(place)}</option>`).join('');
      $('#catFilterArea').innerHTML = '<option value="">All GPS-mapped areas</option><option value="__map_bounds__">Inside current map view</option>' + areas.map((area) => `<option value="${esc(area)}">${esc(area)}</option>`).join('');
      $('#catFilterPlace').value = placeTypes.includes(previousPlace) ? previousPlace : '';
      $('#catFilterArea').value = previousArea === '__map_bounds__' || areas.includes(previousArea) ? previousArea : '';
    }
    function renderCollection() {
      populateCollectionMapFilters();
      const cats = [...state.cats].reverse();
      const textFilter = $('#catFilterText').value.trim().toLowerCase();
      const colorFilter = $('#catFilterColor').value;
      const rarityFilter = $('#catFilterRarity').value;
      const historyFilter = $('#catFilterHistory').value;
      const placeFilter = $('#catFilterPlace').value;
      const areaFilter = $('#catFilterArea').value;
      const identityCounts = new Map();
      for (const cat of cats) {
        const identity = `${String(cat.name || '').trim().toLowerCase()}|${String(cat.pattern || '').trim().toLowerCase()}|${String(cat.color || '').trim().toLowerCase()}`;
        identityCounts.set(identity, (identityCounts.get(identity) || 0) + 1);
      }
      const matches = cats.filter((cat) => {
        const identity = `${String(cat.name || '').trim().toLowerCase()}|${String(cat.pattern || '').trim().toLowerCase()}|${String(cat.color || '').trim().toLowerCase()}`;
        const returning = cat.newFace === false || identityCounts.get(identity) > 1;
        const rarity = rarityForCat(cat);
        const haystack = [cat.name, cat.pattern, cat.color, cat.note, cat.area, cat.placeType, cat.placeMoniker, momentLabel(cat.moment)].join(' ').toLowerCase();
        return (!textFilter || haystack.includes(textFilter)) &&
          (!$('#catFilterPattern').value || cat.pattern === $('#catFilterPattern').value) &&
          (!colorFilter || cat.color === colorFilter) &&
          (!rarityFilter || rarity.level >= Number(rarityFilter)) &&
          (!historyFilter || (historyFilter === 'returning' ? returning : !returning)) &&
          (!placeFilter || cat.placeType === placeFilter) &&
          (!areaFilter || (areaFilter === '__map_bounds__' ? Boolean(leafletMap && cat.lat != null && cat.lng != null && leafletMap.getBounds().contains([Number(cat.lat), Number(cat.lng)])) : cat.area === areaFilter));
      });
      $('#collectionGrid').innerHTML = matches.length ? matches.map(renderCatCard).join('') : '<div class="empty-state">No cat photos match these filters.</div>';
      $('#collectionFilterCount').textContent = `Showing ${matches.length} of ${cats.length} cat photos`;
    }
    function render() {
      renderMapPins();
      renderMissingCats();
      renderRecentSightings();
      renderCollection();
      const count = state.cats.length;
      $('#statCats').textContent = String(count).padStart(2, '0');
      $('#statArea').textContent = String(new Set(state.cats.map((cat) => cat.area).filter(Boolean)).size).padStart(2, '0');
      $('#collectionCount').textContent = String(count).padStart(2, '0');
      $('#colorCount').textContent = new Set(state.cats.map((cat) => cat.pattern)).size.toString().padStart(2, '0');
      $('#avgRating').textContent = (state.cats.reduce((sum, cat) => sum + Number(cat.gangster || 0), 0) / Math.max(1, count)).toFixed(1);
      const tier = currentTier();
      const xpIntoTier = state.xp - tier.xp;
      const tierSpan = tier.next ? tier.next.xp - tier.xp : 1;
      $('#statLevel').textContent = String(tier.index + 1).padStart(2, '0');
      $('#levelName').textContent = `Level ${tier.index + 1} · ${tier.name}`;
      $('#levelBadge').textContent = `LVL ${String(tier.index + 1).padStart(2, '0')}`;
      $('#xpCopy').textContent = tier.next ? `${xpIntoTier} / ${tierSpan} XP to next level` : 'Maximum level reached · The Supreme Purrfection';
      $('#xpFill').style.width = `${tier.next ? Math.min(100, xpIntoTier / tierSpan * 100) : 100}%`;
      $('#levelBand').textContent = `LEVELS ${Math.floor(tier.index / 10) * 10 + 1}–${Math.floor(tier.index / 10) * 10 + 10}`;
      $('#nextLevel').textContent = tier.next ? `LEVEL ${tier.next.number} · ${tier.next.xp.toLocaleString()} XP` : 'MAX LEVEL';
      renderLevelCatalog(tier.number);
      $('#profileCats').textContent = newFaceCats().length;
      $('#profileXp').textContent = state.xp.toLocaleString();
      $('#profileAreas').textContent = new Set(userCats().map((cat) => cat.area).filter(Boolean)).size;
      $('#profileName').textContent = state.name;
      $('#profileMoniker').textContent = moniker();
      $('#profileAvatar').src = state.profilePhoto || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=85';
      $('#setupPhotoPreview').src = state.profilePhoto || 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80';
      $('#registeredName').value = state.name;
      $('#profileSetup').hidden = state.profileCreated;
      $('#profileLocation').textContent = currentLocation ? neighborhoodFromLocation(currentLocation) : 'Location permission needed';
      $('#sharePinsToggle').setAttribute('aria-checked', String(state.sharePins));
      $('#sharePinsLabel').textContent = state.sharePins ? 'Sharing my pins' : 'My pins private';
      renderCatBreakdown(); renderShop();
      renderLeaders(); renderQuests(); renderAchievements('#achievementList'); renderActivities();
      save();
    }
    function showNotice(message) {
      const notice = $('#notice'); notice.textContent = message; notice.classList.add('show');
      clearTimeout(showNotice.timer); showNotice.timer = setTimeout(() => notice.classList.remove('show'), 2200);
    }
    function openUpload() {
      $('#uploadModal').classList.add('open');
      requestCurrentLocation();
    }
    function closeUpload() { $('#uploadModal').classList.remove('open'); }
    function setLocation(position) {
      currentLocation = { lat: position.coords.latitude, lng: position.coords.longitude, accuracy: Math.round(position.coords.accuracy), source: 'gps', locatedAt: Date.now() };
      updateLocationDisplay();
      setMapCurrent(currentLocation);
      if ($('#gpsStatus')) $('#gpsStatus').textContent = `${currentLocation.lat.toFixed(5)}, ${currentLocation.lng.toFixed(5)} · ±${currentLocation.accuracy}m`;
      updateUploadSubmit();
      if ($('#matchReplyModal').classList.contains('open')) {
        $('#replyGpsStatus').textContent = `${currentLocation.lat.toFixed(5)}, ${currentLocation.lng.toFixed(5)} · ±${currentLocation.accuracy}m`;
        updateReplySubmit();
      }
      renderRecentSightings();
    }
    function neighborhoodFromLocation(location) {
      const latitudeScale = 111.32;
      const longitudeScale = latitudeScale * Math.cos(location.lat * Math.PI / 180);
      const nearest = starterCats.filter((cat) => cat.seeded && Number.isFinite(cat.lat) && Number.isFinite(cat.lng)).map((cat) => ({
        area: cat.area,
        distance: Math.hypot((cat.lat - location.lat) * latitudeScale, (cat.lng - location.lng) * longitudeScale)
      })).sort((a, b) => a.distance - b.distance)[0];
      return nearest && nearest.distance <= 5 ? `Near ${nearest.area} · Butuan City` : 'Neighborhood outside mapped area';
    }
    function updateLocationDisplay() {
      const hasLocation = Boolean(currentLocation);
      $('#locationLabel').textContent = hasLocation ? 'GPS live' : 'Location off';
      $('#profileLocation').textContent = hasLocation ? neighborhoodFromLocation(currentLocation) : 'Location permission needed';
    }
    function hasFreshLocation() {
      return Boolean(currentLocation && Date.now() - currentLocation.locatedAt < 120000);
    }
    function updateUploadSubmit() {
      const button = $('#submitCat');
      if (button) button.disabled = !pendingImage || !hasFreshLocation();
    }
    function locationAccessError() {
      if (!window.isSecureContext) return 'GPS requires HTTPS. Open this site using its secure HTTPS address.';
      if (!navigator.geolocation) return 'Location is unavailable in this browser. Open the site in Chrome or Safari.';
      return '';
    }
    function locationErrorMessage(error) {
      return locationAccessError() || ({
        1: 'Location blocked. Allow location for this site in your browser settings, then tap Refresh GPS.',
        2: 'Location unavailable. Turn on your phone’s Location Services and try again outdoors.',
        3: 'GPS timed out. Check Location Services, move near a window or outdoors, then tap Refresh GPS.'
      }[error?.code] || 'Could not get your location. Check Location Services and tap Refresh GPS.');
    }
    function handleLocationError(error) {
      currentLocation = null;
      updateLocationDisplay();
      const status = locationErrorMessage(error);
      if ($('#gpsStatus')) $('#gpsStatus').textContent = status;
      updateUploadSubmit();
      renderRecentSightings();
      if ($('#replyGpsStatus')) $('#replyGpsStatus').textContent = status;
      updateReplySubmit();
    }
    function requestCurrentLocation() {
      if (locationRequestPending) return;
      if (locationAccessError()) {
        handleLocationError();
        return;
      }
      locationRequestPending = true;
      for (const id of ['#gpsButton', '#replyGpsButton']) {
        $(id).disabled = true;
        $(id).setAttribute('aria-busy', 'true');
      }
      $('#locationLabel').textContent = 'Locating…';
      for (const id of ['#gpsStatus', '#replyGpsStatus']) $(id).textContent = 'Getting precise device location… Allow location when prompted.';
      let finished = false;
      const finish = (callback, result) => {
        if (finished) return;
        finished = true;
        clearTimeout(timer);
        locationRequestPending = false;
        for (const id of ['#gpsButton', '#replyGpsButton']) {
          $(id).disabled = false;
          $(id).setAttribute('aria-busy', 'false');
        }
        callback(result);
      };
      // Permission prompts can outlast the browser's own GPS timeout.
      const timer = setTimeout(() => finish(handleLocationError, { code: 3 }), 20000);
      try {
        navigator.geolocation.getCurrentPosition(
          (position) => finish(setLocation, position),
          (error) => finish(handleLocationError, error),
          { enableHighAccuracy: true, maximumAge: 0, timeout: 15000 }
        );
      } catch (error) { finish(handleLocationError, error); }
    }
    function setMapCurrent(location) {
      if (!leafletMap || !window.L) return;
      const coordinates = [location.lat, location.lng];
      if (!userLocationMarker) {
        userLocationMarker = L.circleMarker(coordinates, { radius: 8, color: '#ffffff', weight: 3, fillColor: '#367cea', fillOpacity: 1 }).bindTooltip('Your location');
        userLocationMarker.addTo(leafletMap);
      } else userLocationMarker.setLatLng(coordinates);
      $('#googleMapsLink').href = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(`${location.lat},${location.lng}`)}`;
      if (!centeredOnUser) {
        leafletMap.setView(coordinates, 16);
        centeredOnUser = true;
      }
    }
    function refreshQuests() {
      const now = new Date();
      const keys = { daily: dateKey(now), weekly: weekKey(now), monthly: `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}` };
      let earnedXp = 0;
      let earnedCoins = 0;
      for (const period of ['daily', 'weekly', 'monthly']) {
        for (const item of currentChallenges(period, now)) {
          const claimKey = `${period}-${keys[period]}-${item.id}`;
          const done = item.isComplete ?? item.progress >= item.goal;
          if (done && !state.claimed.includes(claimKey)) {
            const rewardCoins = coinsForAchievement(item);
            state.claimed.push(claimKey);
            state.xp += item.reward;
            state.coins += rewardCoins;
            earnedXp += item.reward;
            earnedCoins += rewardCoins;
            fetch('/api/achievements', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
              body: JSON.stringify({ achievementKey: claimKey, periodType: period, periodKey: keys[period], xpAwarded: item.reward, coinsAwarded: rewardCoins })
            }).catch(() => {});
            recordActivity('quest', `${period[0].toUpperCase()}${period.slice(1)} challenge completed`, `${item.title} · ${item.desc}`, item.reward, rewardCoins);
          }
        }
      }
      for (const item of lifetimeAchievements()) {
        const claimKey = `lifetime-${item.id}`;
        if (item.done && !state.claimed.includes(claimKey)) {
          const rewardCoins = coinsForAchievement(item);
          state.claimed.push(claimKey);
          state.xp += item.reward;
          state.coins += rewardCoins;
          earnedXp += item.reward;
          earnedCoins += rewardCoins;
          fetch('/api/achievements', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ achievementKey: claimKey, periodType: 'lifetime', periodKey: 'lifetime', xpAwarded: item.reward, coinsAwarded: rewardCoins })
          }).catch(() => {});
          recordActivity('achievement', 'Lifetime achievement unlocked', item.title, item.reward, rewardCoins);
        }
      }
      return { xp: earnedXp, coins: earnedCoins };
    }
    function coinsForAchievement(item) { return item.coins ?? Math.max(3, Math.round(item.reward / 60)); }
    function confirmMissingReunion(postId, replyId) {
      const post = state.missingCats.find((entry) => entry.id === postId);
      if (!post || post.owner !== state.name || post.status === 'found' || post.winningReplyId) return;
      const replies = Array.isArray(post.replies) ? post.replies : [];
      const reply = replies.find((entry) => entry.id === replyId);
      if (!reply) return;
      const confirmedAt = new Date().toISOString();
      post.status = 'found';
      post.foundAt = confirmedAt;
      post.winningReplyId = reply.id;
      post.reunionConfirmedAt = confirmedAt;
      const reporterIsCurrentAccount = reply.user === state.name;
      let reunionXp = 0;
      let reunionCoins = 0;
      if (reporterIsCurrentAccount && !reply.rewardedAt) {
        reunionXp = 50;
        reunionCoins = 15;
        reply.rewardedAt = confirmedAt;
        state.xp += reunionXp;
        state.coins += reunionCoins;
        recordActivity('reunion', 'Possible match confirmed as a reunion', `${post.name} · last seen ${post.area}`, reunionXp, reunionCoins, confirmedAt);
      } else {
        recordActivity('reunion', 'Missing-cat report marked reunited', `${post.name} · ${post.area} · possible match by ${reply.user}; reporter credit is limited by this device-only demo`, 0, 0, confirmedAt);
      }
      const milestoneBonus = refreshQuests();
      render();
      const rewardText = reunionXp ? ` · +${reunionXp} XP · +${reunionCoins} coins` : ' · poster updated';
      const milestoneText = milestoneBonus.xp ? ` · +${milestoneBonus.xp} milestone XP` : '';
      showNotice(`Reunion confirmed${rewardText}${milestoneText}`);
    }
    function updateStarRating(id) {
      const input = $(`#${id}`);
      const value = Number(input.value);
      $(`#${id}Value`).textContent = String(value);
      input.setAttribute('aria-valuetext', `${value} out of 5 stars`);
      $(`#${id}Stars`).querySelectorAll('span').forEach((star, index) => {
        const fill = Math.max(0, Math.min(1, value - index));
        star.style.setProperty('--star-fill', `${fill * 100}%`);
      });
    }
    function coinsForCat(cat, newFace) {
      const colorBonuses = { 'Blue-Cream': 15 };
      const patternBonuses = { Tortoiseshell: 12, Calico: 10, Smoke: 8 };
      const silverTabbyBonus = cat.pattern === 'Tabby' && cat.color === 'Silver' ? 7 : 0;
      return 15 + (newFace ? 12 : 0) + (colorBonuses[cat.color] || 0) + (patternBonuses[cat.pattern] || 0) + silverTabbyBonus;
    }
    document.addEventListener('click', (event) => {
      if (event.target.closest('[data-quest-more]')) {
        questShowAll[activeQuestPeriod] = true;
        renderQuests();
      }
      if (event.target.closest('[data-achievement-more]')) {
        questShowAll.lifetime = true;
        renderAchievements('#achievementList');
      }
    });
    document.querySelectorAll('[data-screen]').forEach((button) => button.addEventListener('click', () => {
      const name = button.dataset.screen;
      document.querySelectorAll('.screen').forEach((screen) => screen.classList.toggle('active', screen.id === `screen-${name}`));
      document.querySelectorAll('.nav-item[data-screen]').forEach((item) => item.classList.toggle('active', item === button));
      $('#mainContent').scrollTop = 0;
    }));
    $('#activityList').addEventListener('click', (event) => {
      if (!event.target.closest('[data-activity-more]')) return;
      visibleActivityCount += 3;
      renderActivities();
    });
    document.querySelectorAll('[data-quest-period]').forEach((button) => button.addEventListener('click', () => {
      activeQuestPeriod = button.dataset.questPeriod;
      renderQuests();
    }));
    document.querySelectorAll('.collection-filters input, .collection-filters select').forEach((control) => {
      control.addEventListener('input', renderCollection);
      control.addEventListener('change', renderCollection);
    });
    $('#openUpload').addEventListener('click', openUpload);
    $('#closeUpload').addEventListener('click', closeUpload);
    $('#uploadModal').addEventListener('click', (event) => { if (event.target === $('#uploadModal')) closeUpload(); });
    $('#coatFamilyGrid').addEventListener('click', (event) => {
      const button = event.target.closest('button[data-coat-pattern]');
      if (!button) return;
      const pattern = coatPatterns.find((entry) => entry.name === button.dataset.coatPattern);
      if (!pattern) return;
      $('#coatDetailTitle').textContent = `${pattern.name} coat`;
      $('#coatDetailRarity').textContent = `${pattern.rarity} · +${pattern.xp} XP per new cat photo`;
      $('#coatDetailImage').src = coatPhotoUrl(pattern.imageFile, 640);
      $('#coatDetailImage').alt = `Representative ${pattern.name} coat example`;
      $('#coatDetailDescription').textContent = pattern.description;
      $('#coatDetailFact').textContent = pattern.fact;
      $('#coatDetailFactSource').textContent = `Source note: ${pattern.factSource}.`;
      $('#coatDetailSource').href = coatFilePageUrl(pattern.imageFile);
      $('#coatDetailDialog').showModal();
    });
    $('#closeCoatDetail').addEventListener('click', () => $('#coatDetailDialog').close());
    $('#coatDetailDialog').addEventListener('cancel', (event) => { event.preventDefault(); event.currentTarget.close(); });
    $('#coatDetailDialog').addEventListener('click', (event) => { if (event.target === $('#coatDetailDialog')) $('#coatDetailDialog').close(); });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && $('#coatDetailDialog').open) {
        event.preventDefault();
        $('#coatDetailDialog').close();
      }
    });
    $('#missingCatOpen').addEventListener('click', () => {
      pendingMissingLocation = null;
      $('#missingDate').value = dateKey(new Date());
      $('#missingGpsStatus').textContent = 'Area text only';
      $('#missingCatModal').classList.add('open');
    });
    $('#missingCatClose').addEventListener('click', () => $('#missingCatModal').classList.remove('open'));
    $('#missingCatModal').addEventListener('click', (event) => { if (event.target === $('#missingCatModal')) $('#missingCatModal').classList.remove('open'); });
    $('#missingGpsButton').addEventListener('click', () => {
      if (locationAccessError()) { $('#missingGpsStatus').textContent = locationAccessError(); return; }
      $('#missingGpsStatus').textContent = 'Getting last-seen location…';
      navigator.geolocation.getCurrentPosition((position) => {
        setLocation(position);
        pendingMissingLocation = { lat: currentLocation.lat, lng: currentLocation.lng };
        $('#missingGpsStatus').textContent = `GPS pinned · ±${currentLocation.accuracy}m`;
      }, (error) => { $('#missingGpsStatus').textContent = locationErrorMessage(error); }, { enableHighAccuracy: true, maximumAge: 0, timeout: 15000 });
    });
    $('#missingCatList').addEventListener('click', (event) => {
      const callLink = event.target.closest('.missing-contact');
      if (callLink) return;
      const reunionButton = event.target.closest('[data-confirm-reunion]');
      if (reunionButton) {
        confirmMissingReunion(reunionButton.dataset.confirmReunion, reunionButton.dataset.reunionReply);
        return;
      }
      const replyButton = event.target.closest('[data-reply-missing]');
      if (replyButton) { openMatchReply(replyButton.dataset.replyMissing); return; }
      const button = event.target.closest('[data-toggle-missing-status]');
      if (button) {
        const post = state.missingCats.find((entry) => entry.id === button.dataset.toggleMissingStatus);
        if (!post || post.owner !== state.name) return;
        post.status = post.status === 'found' ? 'missing' : 'found';
        post.foundAt = post.status === 'found' ? new Date().toISOString() : null;
        recordActivity('missing', post.status === 'found' ? 'Missing-cat poster marked found' : 'Missing-cat search reopened', `${post.name} · ${post.area}; no possible-match reward is issued for a manual status change`);
        render();
        showNotice(post.status === 'found' ? 'Poster marked found and kept on the bulletin.' : 'Poster reopened as missing.');
        return;
      }
      const card = event.target.closest('[data-missing-open]');
      if (card) openMatchReply(card.dataset.missingOpen);
    });
    $('#missingCatList').addEventListener('keydown', (event) => {
      if (!['Enter', ' '].includes(event.key) || !event.target.matches('[data-missing-open]')) return;
      event.preventDefault(); openMatchReply(event.target.dataset.missingOpen);
    });
    function compressPhoto(file) {
      return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.onerror = () => reject(reader.error);
        reader.onload = () => {
          const image = new Image();
          image.onerror = () => reject(new Error('Could not read image'));
          image.onload = () => {
            const scale = Math.min(1, 900 / Math.max(image.naturalWidth, image.naturalHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(image.naturalWidth * scale);
            canvas.height = Math.round(image.naturalHeight * scale);
            canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
            resolve(canvas.toDataURL('image/jpeg', .76));
          };
          image.src = reader.result;
        };
        reader.readAsDataURL(file);
      });
    }
    $('#missingPhotoInput').addEventListener('change', async (event) => {
      const file = event.target.files[0]; if (!file) return;
      $('#missingSubmit').disabled = true;
      try {
        pendingMissingImage = await compressPhoto(file);
        $('#missingPhotoPreview').src = pendingMissingImage;
        $('#missingPhotoPreview').style.display = 'block';
        $('#missingPhotoEmpty').style.display = 'none';
        $('#missingSubmit').disabled = false;
      } catch { showNotice('Could not read that cat photo.'); }
    });
    $('#missingCatForm').addEventListener('submit', (event) => {
      event.preventDefault();
      if (!pendingMissingImage) return;
      const contact = $('#missingContact').value.trim();
      if (!/^[\d+().\-\s]{7,24}$/.test(contact)) { showNotice('Enter a valid contact number.'); return; }
      const post = {
        id: crypto.randomUUID ? crypto.randomUUID() : String(Date.now()),
        name: $('#missingName').value.trim(), pattern: $('#missingPattern').value, color: $('#missingColor').value,
        marks: $('#missingMarks').value.trim(), contact,
        area: $('#missingArea').value.trim(), lastSeenDate: $('#missingDate').value,
        reward: $('#missingReward').value.trim(), image: pendingMissingImage,
        owner: state.name, lastSeenLat: pendingMissingLocation?.lat ?? null, lastSeenLng: pendingMissingLocation?.lng ?? null,
        replies: [], postedAt: new Date().toISOString()
      };
      state.missingCats.push(post);
      recordActivity('missing', 'Missing-cat notice posted', `${post.name} · last seen ${post.area}${pendingMissingLocation ? ' · GPS pin added' : ' · text location only'}`, 0, 0, post.postedAt);
      render();
      $('#missingCatModal').classList.remove('open');
      $('#missingCatForm').reset(); pendingMissingImage = ''; pendingMissingLocation = null;
      $('#missingPattern').value = 'Other / unsure'; $('#missingColor').value = 'Other / unsure';
      $('#missingPhotoPreview').removeAttribute('src'); $('#missingPhotoPreview').style.display = 'none';
      $('#missingPhotoEmpty').style.display = 'block'; $('#missingSubmit').disabled = true; $('#missingGpsStatus').textContent = 'Area text only';
      showNotice('Missing-cat notice posted to this device.');
    });
    $('#matchReplyClose').addEventListener('click', () => $('#matchReplyModal').classList.remove('open'));
    $('#matchReplyModal').addEventListener('click', (event) => { if (event.target === $('#matchReplyModal')) $('#matchReplyModal').classList.remove('open'); });
    $('#replySavedTab').addEventListener('click', () => setReplyPhotoMode('saved'));
    $('#replyCameraTab').addEventListener('click', () => setReplyPhotoMode('live'));
    $('#replyCatSelect').addEventListener('change', () => {
      const cat = selectedReplyCat();
      if (cat?.area) $('#replyArea').value = cat.area;
      updateReplySubmit();
    });
    $('#replyArea').addEventListener('input', updateReplySubmit);
    $('#replyLooksSimilar').addEventListener('change', updateReplySubmit);
    $('#replyPhotoInput').addEventListener('change', async (event) => {
      const file = event.target.files[0]; if (!file) return;
      try {
        pendingReplyImage = await compressPhoto(file);
        $('#replyPhotoPreview').src = pendingReplyImage;
        $('#replyPhotoPreview').classList.add('visible');
        $('#replyPhotoEmpty').style.display = 'none';
        requestCurrentLocation();
      } catch { showNotice('Could not read that possible-match photo.'); }
      updateReplySubmit();
    });
    $('#replyGpsButton').addEventListener('click', requestCurrentLocation);
    $('#matchReplyForm').addEventListener('submit', (event) => {
      event.preventDefault();
      const post = selectedReplyPost();
      if (!post || post.status === 'found' || !$('#replyLooksSimilar').checked) return;
      let candidate; let image; let pattern; let color; let area; let source; let catId = null;
      if (replyPhotoMode === 'saved') {
        const cat = selectedReplyCat();
        if (!cat) return;
        candidate = { lat: cat.lat, lng: cat.lng, area: cat.area };
        image = cat.image; pattern = cat.pattern; color = cat.color; area = cat.area; source = 'saved cat photo'; catId = cat.id;
      } else {
        if (!pendingReplyImage || !hasFreshLocation()) { showNotice('Take a fresh photo and allow location to reply.'); requestCurrentLocation(); return; }
        candidate = { lat: currentLocation.lat, lng: currentLocation.lng, area: $('#replyArea').value.trim() };
        image = pendingReplyImage; pattern = $('#replyPhotoPattern').value; color = $('#replyPhotoColor').value; area = $('#replyArea').value.trim(); source = 'fresh GPS photo';
      }
      if (!isNearMissingPost(post, candidate)) { showNotice('This possible match is outside the missing cat’s area.'); return; }
      const reply = { id: crypto.randomUUID ? crypto.randomUUID() : String(Date.now()), user: state.name, image, pattern, color, area, note: $('#replyNote').value.trim(), source, catId, lat: candidate.lat ?? null, lng: candidate.lng ?? null, postedAt: new Date().toISOString() };
      if (!Array.isArray(post.replies)) post.replies = [];
      post.replies.push(reply);
      let rewardMessage = 'Possible match added to the thread.';
      if (source === 'fresh GPS photo') {
        const replyCat = { id: crypto.randomUUID ? crypto.randomUUID() : `reply-${Date.now()}`, name: `${post.name} · possible match`, pattern, color, area, image, fat: 2.5, gangster: 2.5, ratingScale: 5, note: reply.note, placeType: 'Everyday street', newFace: false, capturedAt: reply.postedAt, locationSource: 'gps', locationAccuracy: currentLocation.accuracy, lat: currentLocation.lat, lng: currentLocation.lng, seeded: false };
        const repeatCount = repeatedPhotoCount(replyCat.image, replyCat.area);
        state.cats.push(replyCat);
        const replyCoins = coinsForCat(replyCat, false);
        const replyXp = catExperience(replyCat, repeatCount);
        state.xp += replyXp; state.coins += replyCoins;
        recordActivity('reply', 'Possible match photo submitted', `${post.name} · ${area} · ${source}`, replyXp, replyCoins, reply.postedAt);
        const questBonus = refreshQuests();
        rewardMessage = `Possible match posted · +${replyXp} cat XP · +${questBonus.xp} bonus XP · +${replyCoins + questBonus.coins} coins`;
        render();
      } else {
        recordActivity('reply', 'Possible match submitted', `${post.name} · ${area} · saved cat photo`, 0, 0, reply.postedAt);
        render();
      }
      $('#matchReplyModal').classList.remove('open');
      $('#matchReplyForm').reset(); pendingReplyImage = '';
      $('#replyPhotoPattern').value = 'Other / unsure'; $('#replyPhotoColor').value = 'Other / unsure';
      $('#replyPhotoPreview').removeAttribute('src'); $('#replyPhotoPreview').classList.remove('visible'); $('#replyPhotoEmpty').style.display = 'block';
      showNotice(rewardMessage);
    });
    $('#setupPhotoInput').addEventListener('change', async (event) => {
      const file = event.target.files[0]; if (!file) return;
      try {
        pendingProfileImage = await compressPhoto(file);
        $('#setupPhotoPreview').src = pendingProfileImage;
      } catch { showNotice('Could not read that profile photo.'); }
    });
    $('#profilePhotoInput').addEventListener('change', async (event) => {
      const file = event.target.files[0]; if (!file) return;
      try {
        state.profilePhoto = await compressPhoto(file);
        recordActivity('profile', 'Profile photo updated', 'Changed the account portrait on this device.');
        render();
        showNotice('Profile photo updated.');
      } catch { showNotice('Could not read that profile photo.'); }
    });
    $('#profileSetupForm').addEventListener('submit', (event) => {
      event.preventDefault();
      state.name = account.name;
      if (pendingProfileImage) state.profilePhoto = pendingProfileImage;
      state.profileCreated = true;
      recordActivity('profile', 'Catster profile created', 'Profile setup completed on this device.');
      pendingProfileImage = '';
      render();
      showNotice('Profile created. Welcome to the neighborhood.');
    });
    $('#shopGrid').addEventListener('click', (event) => {
      const button = event.target.closest('[data-shop-buy]');
      if (!button) return;
      const item = shopItems.find((entry) => entry.id === button.dataset.shopBuy);
      if (!item || state.ownedCollectibles.includes(item.id) || state.coins < item.cost) return;
      state.coins -= item.cost;
      state.ownedCollectibles.push(item.id);
      recordActivity('shop', `${item.name} added to profile shelf`, `Spent ${item.cost} neighborhood coins.`);
      render();
      showNotice(`${item.name} added to your shelf.`);
    });
    $('#photoInput').addEventListener('change', async (event) => {
      const file = event.target.files[0]; if (!file) return;
      if (!file.type.startsWith('image/')) { showNotice('Please choose an image file.'); return; }
      $('#submitCat').disabled = true;
      try {
        pendingImage = await compressPhoto(file);
        $('#photoPreview').src = pendingImage; $('#photoPreview').style.display = 'block'; $('#photoEmpty').style.display = 'none';
      } catch { showNotice('Could not read that photo. Try another one.'); return; }
      updateUploadSubmit();
      requestCurrentLocation();
    });
    $('#gpsButton').addEventListener('click', requestCurrentLocation);
    $('#catPattern').addEventListener('change', updateUploadExperienceHint);
    $('#sharePinsToggle').addEventListener('click', () => {
      state.sharePins = !state.sharePins;
      recordActivity('profile', state.sharePins ? 'Cat-sighting pins made visible' : 'Cat-sighting pins made private', 'Updated the local map visibility setting.');
      render();
      showNotice(state.sharePins ? 'Your pins are visible on this device. Cross-user map sync needs an online account.' : 'Your pins are private again.');
    });
    $('#locateButton').addEventListener('click', () => {
      if (locationAccessError()) { showNotice(locationAccessError()); return; }
      showNotice('Finding your location… Allow location when prompted.');
      requestCurrentLocation();
    });
    ['fatness', 'gangster'].forEach((id) => {
      $(`#${id}`).addEventListener('input', () => updateStarRating(id));
      updateStarRating(id);
    });
    $('#uploadForm').addEventListener('submit', (event) => {
      event.preventDefault();
      if (!pendingImage) return;
      if (!hasFreshLocation()) { $('#gpsStatus').textContent = 'Fresh GPS required before posting'; requestCurrentLocation(); showNotice('Allow location access to post this photo.'); return; }
      const pattern = $('#catPattern').value;
      const color = $('#catColor').value;
      const requestedNewFace = $('#catFreshness').value === 'new';
      const placeType = $('#catPlace').value;
      const placeProfile = placeProfiles[placeType];
      const location = { ...currentLocation };
      const area = $('#catArea').value.trim() || 'Butuan City';
      const repeatCount = repeatedPhotoCount(pendingImage, area);
      const newFace = requestedNewFace && repeatCount === 0;
      const cat = { id: crypto.randomUUID ? crypto.randomUUID() : String(Date.now()), name: $('#catName').value.trim() || placeProfile?.name || (newFace ? `${pattern} ${color} pal ${newFaceCats().length + 1}` : `${pattern} ${color} regular`), pattern, color, area, image: pendingImage, fat: Number($('#fatness').value), gangster: Number($('#gangster').value), ratingScale: 5, note: $('#catNote').value.trim(), moment: $('#catMoment').value, placeType, placeMoniker: placeProfile?.moniker || '', newFace, capturedAt: new Date().toISOString(), locationSource: 'gps', locationAccuracy: location.accuracy, time: 'just now', lat: location.lat, lng: location.lng, seeded: false };
      const hadPatternBefore = userCats().some((existing) => existing.pattern === cat.pattern);
      const hadColorBefore = userCats().some((existing) => existing.color === cat.color);
      const captureXp = catExperience(cat, repeatCount);
      const captureCoins = coinsForCat(cat, newFace);
      state.cats.push(cat); state.xp += captureXp; state.coins += captureCoins;
      if (!hadPatternBefore) {
        const patternBonus = Math.max(2, Math.round(rarityForCat(cat).xp / 10));
        state.coins += patternBonus;
        recordActivity('coat', 'New coat pattern unlocked', `${cat.pattern} pattern added to your field guide.`, 0, patternBonus, cat.capturedAt);
      }
      if (!hadColorBefore) {
        const colorBonus = 3;
        state.coins += colorBonus;
        recordActivity('coat', 'New fur color unlocked', `${cat.color} fur color added to your field guide.`, 0, colorBonus, cat.capturedAt);
      }
      fetch('/api/cats', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ ...cat, isPublic: Boolean(state.sharePins) })
      }).catch(() => {});
      const moment = momentLabel(cat.moment);
      recordActivity('cat', 'Cat sighting posted', `${cat.name} · ${cat.pattern} · ${cat.color}${moment ? ` · ${moment}` : ''} · ${area} · ${newFace ? 'new cat' : 'returning/repeat photo'}`, captureXp, captureCoins, cat.capturedAt);
      const questBonus = refreshQuests(); render(); closeUpload();
      $('#uploadForm').reset(); $('#catPattern').value = 'Solid'; $('#catColor').value = 'Orange (red)'; $('#catMoment').value = ''; updateUploadExperienceHint(); pendingImage = ''; $('#photoPreview').removeAttribute('src'); $('#photoPreview').style.display = 'none'; $('#photoEmpty').style.display = 'block'; $('#gpsStatus').textContent = `${location.lat.toFixed(5)}, ${location.lng.toFixed(5)} · ±${location.accuracy}m`; updateUploadSubmit(); updateStarRating('fatness'); updateStarRating('gangster');
      showNotice(`Sighting posted · +${captureXp} cat XP · +${questBonus.xp} bonus XP${repeatCount ? ' · repeat photo reward reduced' : ''} · +${captureCoins + questBonus.coins} coins`);
    });
    $('#sortCats').addEventListener('click', () => { state.cats.reverse(); render(); $('#sortCats').textContent = $('#sortCats').textContent.startsWith('Newest') ? 'Oldest ↑' : 'Newest ↓'; });
    $('#leaderPeriod').addEventListener('click', () => showNotice('Daily rankings reset at local midnight. Other standings are demo entries.'));
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden) { renderLeaders(); renderQuests(); }
    });
    initialize();
  </script>
</body>
</html>
