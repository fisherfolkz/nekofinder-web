<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f3e9">
  <title>@yield('title') · Catster</title>
  <style>
    :root {
      color-scheme: light;
      font-family: "DM Sans", "Segoe UI", sans-serif;
      color: #23372b;
      background: #f5f3e9;
      font-synthesis: none;
    }
    * { box-sizing: border-box; }
    body {
      min-width: 320px;
      min-height: 100vh;
      margin: 0;
      display: grid;
      place-items: center;
      padding: 28px 18px;
      background:
        radial-gradient(ellipse at 12% 12%, #dcebd8 0, transparent 34%),
        radial-gradient(ellipse at 92% 84%, #f5dfce 0, transparent 31%),
        #f5f3e9;
    }
    a { color: #26734e; font-weight: 700; text-decoration-thickness: 1px; text-underline-offset: 3px; }
    .auth-page { width: min(100%, 440px); }
    .brand { display: flex; align-items: center; justify-content: center; gap: 11px; margin-bottom: 24px; color: #23372b; text-decoration: none; }
    .brand-mark { width: 43px; height: 43px; display: grid; place-items: center; border-radius: 14px; background: #26734e; color: white; transform: rotate(-4deg); }
    .brand-mark svg { width: 25px; height: 25px; }
    .brand-name { font: 700 25px/1 "Segoe UI", sans-serif; letter-spacing: -.04em; }
    .brand-sub { margin-top: 5px; color: #6d7d70; font-size: 10px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .auth-card { padding: clamp(24px, 7vw, 38px); border: 1px solid #e0e5da; border-radius: 24px; background: #fffefa; box-shadow: 0 18px 55px #253c2b17; }
    .eyebrow { color: #a95d43; font-size: 11px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    h1 { margin: 10px 0 8px; font: 700 clamp(27px, 7vw, 34px)/1.1 "Segoe UI", sans-serif; letter-spacing: -.04em; }
    .intro { margin: 0 0 25px; color: #68766b; font-size: 14px; line-height: 1.55; }
    .field { margin-top: 17px; }
    label { display: block; margin-bottom: 7px; color: #344a39; font-size: 13px; font-weight: 700; }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      min-height: 47px;
      padding: 11px 13px;
      border: 1px solid #d8e0d5;
      border-radius: 10px;
      outline: none;
      background: white;
      color: #23372b;
      font: inherit;
    }
    input:focus { border-color: #4a9368; box-shadow: 0 0 0 3px #4a936826; }
    .remember { display: flex; align-items: center; gap: 8px; margin-top: 17px; color: #58675c; font-size: 13px; }
    .remember input { accent-color: #26734e; }
    .submit {
      width: 100%;
      min-height: 49px;
      margin-top: 23px;
      border: 0;
      border-radius: 10px;
      background: #26734e;
      color: white;
      cursor: pointer;
      font: inherit;
      font-weight: 800;
    }
    .submit:hover { background: #1d5e3e; }
    .error-box { margin: 0 0 18px; padding: 11px 13px; border: 1px solid #f0c4b8; border-radius: 9px; background: #fff3ef; color: #913e2d; font-size: 13px; line-height: 1.45; }
    .switch { margin: 22px 0 0; color: #68766b; font-size: 13px; text-align: center; }
    .privacy-note { margin: 17px 0 0; color: #7a887c; font-size: 11px; line-height: 1.5; text-align: center; }
    @media (max-width: 380px) { body { padding-inline: 12px; } .auth-card { border-radius: 18px; } }
  </style>
</head>
<body>
  <main class="auth-page">
    <a class="brand" href="{{ route('login') }}" aria-label="Catster">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10 5 4l5 3a8 8 0 0 1 4 0l5-3 1 6a8 8 0 1 1-16 0Z"/><path d="M9 12h.01M15 12h.01M9 16c1.7 1.3 4.3 1.3 6 0"/></svg>
      </span>
      <span><span class="brand-name">catster</span><span class="brand-sub" style="display:block">your neighborhood cats</span></span>
    </a>
    <section class="auth-card">
      <div class="eyebrow">Cat Distribution Management System</div>
      <h1>@yield('heading')</h1>
      <p class="intro">@yield('intro')</p>
      @yield('content')
    </section>
  </main>
</body>
</html>
