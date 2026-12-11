/*
 * Interactive CMB power spectrum explorer for the AST5220 course website.
 *
 * Embed with
 *   <div class="cl-slider" data-src="cl_slider/cl_emulator.json"></div>
 *   <script src="cl_slider/cl_slider.js"></script>
 * (any number of .cl-slider elements on a page; data-src defaults to cl_slider/cl_emulator.json).
 *
 * The spectra are not solved on the fly: cl_emulator.json holds the output of 41 full runs of the
 * online calculator (calc.php) around a fiducial cosmology, compressed into a polynomial emulator
 * in (Omega_b, Omega_cdm, h, lambda) evaluated at fixed scaled multipole u = ell * theta_*(p) / theta_*(ref),
 * with exact dependence on A_s and an interpolation over three values of n_s. See build_emu.py.
 */
(function(){
  "use strict";

  var CSS = "" +
  ".cls-root{--cls-ink:#191919;--cls-muted:#666;--cls-grid:#e6e6e6;--cls-axis:#999;--cls-blue:#257de0;--cls-orange:#f47230;" +
  "  --cls-bg:#fff;--cls-panel:#f6f7f9;color:var(--cls-ink);font-size:14px;line-height:1.4;margin:1.5em 0;}" +
  ".cls-root *{box-sizing:border-box;}" +
  ".cls-wrap{display:flex;flex-wrap:wrap;gap:18px;align-items:flex-start;}" +
  ".cls-plotcol{flex:1 1 520px;min-width:280px;}" +
  ".cls-ctrl{flex:0 1 330px;min-width:260px;background:var(--cls-panel);border-radius:8px;padding:12px 14px;}" +
  ".cls-canvas{width:100%;height:auto;display:block;background:var(--cls-bg);border-radius:6px;touch-action:pan-y;}" +
  ".cls-tabs{display:flex;gap:6px;margin-bottom:8px;flex-wrap:wrap;align-items:center;}" +
  ".cls-tab{border:1px solid #ccd;background:#fff;border-radius:14px;padding:2px 12px;cursor:pointer;font:inherit;color:inherit;}" +
  ".cls-tab[aria-pressed=true]{background:var(--cls-blue);border-color:var(--cls-blue);color:#fff;}" +
  ".cls-opts{display:flex;gap:14px;flex-wrap:wrap;margin-top:6px;color:var(--cls-muted);font-size:13px;}" +
  ".cls-opts label{font-weight:normal;cursor:pointer;margin:0;}" +
  ".cls-row{margin:6px 0 10px;}" +
  ".cls-row .cls-head{display:flex;justify-content:space-between;align-items:baseline;}" +
  ".cls-row .cls-name{font-weight:600;}" +
  ".cls-row .cls-val{font-variant-numeric:tabular-nums;color:var(--cls-blue);font-weight:600;}" +
  ".cls-row .cls-val.cls-off{color:var(--cls-orange);}" +
  ".cls-row input[type=range]{width:100%;margin:2px 0 0;accent-color:var(--cls-blue);}" +
  ".cls-hint{font-size:12.5px;color:var(--cls-muted);min-height:3.2em;border-top:1px solid #dde;padding-top:8px;margin-top:4px;}" +
  ".cls-btns{display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;}" +
  ".cls-btn{border:1px solid #bbc;background:#fff;border-radius:5px;padding:3px 10px;cursor:pointer;font:inherit;font-size:13px;color:inherit;}" +
  ".cls-btn:hover{border-color:var(--cls-blue);}" +
  ".cls-derived{display:grid;grid-template-columns:repeat(auto-fill,minmax(96px,1fr));gap:6px 10px;margin-top:10px;font-size:13px;}" +
  ".cls-derived div{background:var(--cls-panel);border-radius:6px;padding:4px 8px;}" +
  ".cls-derived b{display:block;font-variant-numeric:tabular-nums;font-size:15px;}" +
  ".cls-derived span{color:var(--cls-muted);}" +
  ".cls-note{font-size:12px;color:var(--cls-muted);margin-top:8px;}" +
  ".cls-wrap > .cls-derived{flex:1 1 100%;}" +
  "@media (max-width:700px){.cls-plotcol{position:sticky;top:var(--cls-sticky-top,50px);z-index:5;background:#fff;padding:4px 0 6px;box-shadow:0 8px 8px -8px rgba(0,0,0,.25);}.cls-ctrl{flex-basis:100%;}}" +
  ".cls-loading{padding:2em;text-align:center;color:var(--cls-muted);}";

  // Slider definitions. lo/hi = the range covered by the emulator runs.
  var PARAMS = [
    { key: "OmegaB", name: "Ω<sub>b</sub>", lo: 0.035, hi: 0.070, step: 0.0005, dec: 4,
      hint: "Baryon density. More baryons load the photon–baryon fluid: the compressions (odd peaks) get higher than the rarefactions (even peaks), and the damping tail moves." },
    { key: "OmegaCDM", name: "Ω<sub>cdm</sub>", lo: 0.20, hi: 0.36, step: 0.001, dec: 3,
      hint: "Cold dark matter density. Less dark matter means later matter–radiation equality, so the decaying potentials drive the oscillations harder and all peaks grow (radiation driving)." },
    { key: "h", name: "h", lo: 0.57, hi: 0.78, step: 0.001, dec: 3,
      hint: "Hubble parameter H₀ = 100 h km/s/Mpc at fixed Ω’s. It changes the physical densities ω = Ωh² and the distance to last scattering, so the peaks both move and change height." },
    { key: "ns", name: "n<sub>s</sub>", lo: 0.90, hi: 1.03, step: 0.001, dec: 3,
      hint: "Spectral index of the primordial spectrum, P(k) ∝ k<sup>n<sub>s</sub>−1</sup> around k = 0.05/Mpc. It tilts the whole spectrum: n<sub>s</sub> < 1 means less power on small scales (high ℓ)." },
    { key: "As", name: "A<sub>s</sub> / 10<sup>−9</sup>", lo: 1.5, hi: 2.7, step: 0.01, dec: 2,
      hint: "Amplitude of the primordial fluctuations. Every C<sub>ℓ</sub> is proportional to A<sub>s</sub>, so this just scales the curve up and down." },
    { key: "lambdaG", name: "λ  (G → λ²G)", lo: 0.82, hi: 1.22, step: 0.002, dec: 3,
      hint: "Newton’s constant scaled as G → λ²G at fixed physical densities ω<sub>i</sub> (the varying-G model from Milestone I). Then H(z) → λH(z) at all times and H₀ = 100λh km/s/Mpc. The sound horizon and the distance to last scattering both shrink by 1/λ, so the peaks hardly move: the CMB alone cannot tell H₀ from G! What does change is the damping tail, since photon diffusion is set by Thomson scattering, which does not scale with λ." }
  ];
  var FID = { OmegaB: 0.05, OmegaCDM: 0.267, h: 0.67, ns: 0.965, As: 2.1, lambdaG: 1.0 };
  var PLANCK = { OmegaB: 0.02237 / (0.6736 * 0.6736), OmegaCDM: 0.1200 / (0.6736 * 0.6736), h: 0.6736, ns: 0.9649, As: 2.1, lambdaG: 1.0 };
  var LMAX = 2500;

  var cache = {};
  function load(src){
    if(!cache[src]) cache[src] = fetch(src).then(function(r){ if(!r.ok) throw new Error(r.status); return r.json(); });
    return cache[src];
  }

  //====================================================
  // The emulator
  //====================================================
  function Emulator(E){
    this.E = E; this.nu = E.u.length; this.keys = E.keys;
  }
  // basis values: x_i^n (n=1..4) for each parameter, then x_i x_j, x_i^2 x_j, x_i x_j^2, x_i^2 x_j^2 for each pair
  Emulator.prototype.basis = function(p){
    var E = this.E, x = this.keys.map(function(k){ return Math.log(p[k] / E.ref[k]) / E.step[k]; }), b = [], i, j;
    for(i = 0; i < x.length; i++) for(var n = 1; n <= 4; n++) b.push(Math.pow(x[i], n));
    for(i = 0; i < x.length; i++) for(j = i + 1; j < x.length; j++){
      var xy = x[i] * x[j]; b.push(xy, xy * x[i], xy * x[j], xy * xy);
    }
    return b;
  };
  // Evaluate one field ({f0,a,c}) for n_s node jn (or scalar if no jn)
  Emulator.prototype.field = function(F, b, jn){
    var f0 = jn === undefined ? F.f0 : F.f0[jn], scalar = !Array.isArray(f0), nk = this.keys.length;
    var out = scalar ? f0 : Float64Array.from(f0), q = 0, i, n, u;
    for(i = 0; i < nk; i++) for(n = 0; n < 4; n++, q++){
      var A = jn === undefined ? F.a[i][n] : F.a[i][n][jn], bq = b[q];
      if(scalar) out += A * bq; else for(u = 0; u < out.length; u++) out[u] += A[u] * bq;
    }
    for(i = 0; i < F.c.length; i++, q++){
      var Cc = jn === undefined ? F.c[i] : F.c[i][jn], bc = b[q];
      if(scalar) out += Cc * bc; else for(u = 0; u < out.length; u++) out[u] += Cc[u] * bc;
    }
    return out;
  };
  // Spectra D_ell = l(l+1)C_l/2pi [muK^2] for ell = 2..LMAX
  Emulator.prototype.spectra = function(p, lensing){
    var E = this.E, b = this.basis(p), self = this, ns = E.ns;
    // quadratic Lagrange weights in n_s
    var w = ns.map(function(nj, j){ var v = 1; ns.forEach(function(nm, m){ if(m != j) v *= (p.ns - nm) / (nj - nm); }); return v; });
    function comb(F){
      var r = new Float64Array(self.nu);
      for(var j = 0; j < ns.length; j++){ var g = self.field(F, b, j); for(var u = 0; u < r.length; u++) r[u] += w[j] * g[u]; }
      return r;
    }
    var lnTT = comb(E.TT), lnEE = comb(E.EE), rho = comb(E.rho);
    var theta = Math.exp(this.field(E.lntheta, b)), s = theta / E.theta_ref, As = p.As * 1e-9;
    var U = E.u, nu = U.length, L = E.lens;
    var out = { ell: [], TT: [], EE: [], TE: [], theta: theta };
    var iu = 0;
    for(var l = 2; l <= LMAX; l++){
      var uu = l * s;
      while(iu < nu - 2 && U[iu + 1] < uu) iu++;
      var t = (uu - U[iu]) / (U[iu + 1] - U[iu]);
      if(t < 0) t = 0; if(t > 1 && iu < nu - 2) t = 1;
      var i0 = iu, i1 = iu + 1, im = Math.max(0, iu - 1), i2 = Math.min(nu - 1, iu + 2);
      // cubic (Catmull-Rom) interpolation on the possibly non-uniform u grid
      var cr = function(A){
        var h0 = U[i1] - U[i0], m0 = (A[i1] - A[im]) / (U[i1] - U[im]) * h0, m1 = (A[i2] - A[i0]) / (U[i2] - U[i0]) * h0;
        if(t > 1) return A[i1] + (A[i1] - A[i0]) * (t - 1); // linear extrapolation past the last node
        var t2 = t * t, t3 = t2 * t;
        return (2 * t3 - 3 * t2 + 1) * A[i0] + (t3 - 2 * t2 + t) * m0 + (-2 * t3 + 3 * t2) * A[i1] + (t3 - t2) * m1;
      };
      var lin = function(A){ return A[i0] + Math.min(t, 1) * (A[i1] - A[i0]); };
      var tt = As * Math.exp(cr(lnTT)), ee = As * Math.exp(cr(lnEE)), te = cr(rho) * Math.sqrt(tt * ee);
      if(lensing){ tt *= lin(L.TT); ee *= lin(L.EE); te += lin(L.TE) * p.As / 2.1; }
      out.ell.push(l); out.TT.push(tt); out.EE.push(ee); out.TE.push(te);
    }
    return out;
  };

  //====================================================
  // Helpers
  //====================================================
  function h(tag, attrs, parent, html){
    var e = document.createElement(tag);
    if(attrs) for(var k in attrs) e.setAttribute(k, attrs[k]);
    if(html !== undefined) e.innerHTML = html;
    if(parent) parent.appendChild(e);
    return e;
  }
  function niceStep(range, n){
    var raw = range / n, p = Math.pow(10, Math.floor(Math.log10(raw))), f = raw / p;
    return (f < 1.5 ? 1 : f < 3.5 ? 2 : f < 7.5 ? 5 : 10) * p;
  }
  function peakPos(ell, y, i){ var d = y[i - 1] - 2 * y[i] + y[i + 1]; return ell[i] + (d != 0 ? 0.5 * (y[i - 1] - y[i + 1]) / d : 0); }
  function peaks(ell, y, lmin){
    var out = [];
    for(var i = 2; i < y.length - 2; i++)
      if(ell[i] >= lmin && y[i] > y[i - 1] && y[i] >= y[i + 1] && y[i] > y[i - 2] && y[i] >= y[i + 2]) out.push(i);
    return out;
  }

  //====================================================
  // The widget
  //====================================================
  function mount(root, E){
    var emu = new Emulator(E);
    root.classList.add("cls-root"); root.innerHTML = "";
    var state = { p: Object.assign({}, FID), spec: "TT", data: true, fid: true, lens: true, logx: false, hint: null };

    var wrap = h("div", { "class": "cls-wrap" }, root);
    var pc = h("div", { "class": "cls-plotcol" }, wrap);
    var tabs = h("div", { "class": "cls-tabs" }, pc);
    var tabBtns = {};
    [["TT", "Temperature (TT)"], ["EE", "Polarization (EE)"], ["TE", "Cross (TE)"]].forEach(function(t){
      var b = h("button", { "class": "cls-tab", type: "button", "aria-pressed": t[0] == "TT" }, tabs, t[1]);
      b.onclick = function(){ state.spec = t[0]; for(var k in tabBtns) tabBtns[k].setAttribute("aria-pressed", k == t[0]); draw(); };
      tabBtns[t[0]] = b;
    });
    var cv = h("canvas", { "class": "cls-canvas", role: "img", "aria-label": "CMB angular power spectrum" }, pc);
    var opts = h("div", { "class": "cls-opts" });
    function opt(key, label){
      var l = h("label", null, opts), c = h("input", { type: "checkbox" }, l);
      c.checked = state[key]; l.appendChild(document.createTextNode(" " + label));
      c.onchange = function(){ state[key] = c.checked; draw(); };
    }
    opt("data", "Planck 2018 data"); opt("fid", "Fiducial model"); opt("lens", "Lensing (approx.)"); opt("logx", "Log ℓ axis");
    var warn = h("div", { "class": "cls-note", style: "min-height:1.4em;margin-top:4px" }, pc);

    var ctrl = h("div", { "class": "cls-ctrl" }, wrap);
    var rows = {};
    PARAMS.forEach(function(P){
      var r = h("div", { "class": "cls-row" }, ctrl);
      var hd = h("div", { "class": "cls-head" }, r);
      h("span", { "class": "cls-name" }, hd, P.name);
      var v = h("span", { "class": "cls-val" }, hd);
      var s = h("input", { type: "range", min: P.lo, max: P.hi, step: P.step, "aria-label": P.name.replace(/<[^>]+>/g, "") }, r);
      s.value = state.p[P.key];
      s.oninput = function(){ state.p[P.key] = parseFloat(s.value); setHint(P); schedule(); };
      s.onfocus = s.onpointerdown = function(){ setHint(P); };
      r.onmouseenter = function(){ setHint(P); };
      rows[P.key] = { s: s, v: v, P: P };
    });
    var hint = h("div", { "class": "cls-hint" }, ctrl, "Drag a slider and watch the peaks move. Hover over a parameter to see what it does physically.");
    var btns = h("div", { "class": "cls-btns" }, ctrl);
    function setAll(vals){ for(var k in rows){ state.p[k] = vals[k]; rows[k].s.value = vals[k]; } schedule(); }
    h("button", { "class": "cls-btn", type: "button" }, btns, "Reset to fiducial").onclick = function(){ setAll(FID); };
    h("button", { "class": "cls-btn", type: "button" }, btns, "Planck best fit").onclick = function(){ setAll(PLANCK); };
    ctrl.appendChild(opts);
    var der = h("div", { "class": "cls-derived" }, pc);
    // the derived numbers go under the plot, or below the sliders on narrow screens (where the plot is sticky)
    var mq = window.matchMedia ? window.matchMedia("(max-width:700px)") : null;
    function placeDer(){ var t = mq && mq.matches ? wrap : pc; if(der.parentNode !== t) t.appendChild(der); }
    placeDer(); if(mq && mq.addEventListener) mq.addEventListener("change", placeDer);
    h("div", { "class": "cls-note" }, ctrl, "Spectra from the course’s own Einstein–Boltzmann solver (the online calculator), precomputed for 41 cosmologies and interpolated so they update instantly. TT is accurate to about a percent inside the slider ranges; EE and TE are less accurate when several sliders are far from the fiducial values at once.");

    function setHint(P){ if(state.hint !== P){ state.hint = P; hint.innerHTML = "<b>" + P.name + ":</b> " + P.hint; } }

    var pending = false;
    function schedule(){ if(pending) return; pending = true; requestAnimationFrame(function(){ pending = false; draw(); }); }

    var fidSpec = emu.spectra(FID, true), fidSpecUnl = emu.spectra(FID, false);
    var DATA = E.planck.TT;

    function chi2(S){
      var c = 0, n = 0;
      DATA.forEach(function(d){
        var l = d[0], i = Math.floor(l) - 2, t = l - Math.floor(l);
        if(i < 0 || i + 1 >= S.TT.length) return;
        var m = S.TT[i] + t * (S.TT[i + 1] - S.TT[i]); c += Math.pow((m - d[1]) / d[2], 2); n++;
      });
      return { c: c, n: n };
    }

    function draw(){
      var p = state.p, S = emu.spectra(p, state.lens), F = state.lens ? fidSpec : fidSpecUnl, spec = state.spec;
      // slider labels
      for(var k in rows){
        var R = rows[k]; R.v.textContent = p[k].toFixed(R.P.dec);
        R.v.classList.toggle("cls-off", Math.abs(p[k] - FID[k]) > 0.5 * R.P.step);
      }
      // canvas size
      var dpr = window.devicePixelRatio || 1, W = Math.max(280, cv.clientWidth || 600), H = Math.round(W * (W < 500 ? 0.7 : 0.58));
      if(cv.width != Math.round(W * dpr) || cv.height != Math.round(H * dpr)){ cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr); cv.style.height = H + "px"; }
      var g = cv.getContext("2d"); g.setTransform(dpr, 0, 0, dpr, 0, 0); g.clearRect(0, 0, W, H);
      var fs = W < 450 ? 11 : 12.5, font = fs + "px " + getComputedStyle(root).fontFamily;
      g.font = font;
      var ml = W < 450 ? 46 : 58, mr = 18, mt = 24, mb = 40, pw = W - ml - mr, ph = H - mt - mb;
      var lmin = state.logx ? 2 : 0, lmax = LMAX;
      var X = state.logx ? function(l){ return ml + pw * Math.log(l / 2) / Math.log(lmax / 2); } : function(l){ return ml + pw * (l - lmin) / (lmax - lmin); };
      var ymin, ymax;
      if(spec == "TT"){ ymin = 0; ymax = 6500; if(state.logx) ymax = 6500; }
      else if(spec == "EE"){ ymin = 0; ymax = 55; }
      else { ymin = -150; ymax = 150; }
      // let the curve push the axis up if it goes off the top
      var top = Math.max.apply(null, S[spec]); if(top > ymax * 0.97) ymax = niceStep(top, 1) * Math.ceil(top * 1.05 / niceStep(top, 1));
      var Y = function(v){ return mt + ph * (1 - (v - ymin) / (ymax - ymin)); };
      // grid + ticks
      g.strokeStyle = "#e6e6e6"; g.lineWidth = 1; g.fillStyle = "#666"; g.textAlign = "right"; g.textBaseline = "middle";
      var dy = niceStep(ymax - ymin, 6);
      for(var yv = Math.ceil(ymin / dy) * dy; yv <= ymax + 1e-9; yv += dy){
        var yy = Math.round(Y(yv)) + 0.5; g.beginPath(); g.moveTo(ml, yy); g.lineTo(ml + pw, yy); g.stroke();
        g.fillText(Math.round(yv).toString(), ml - 6, yy);
      }
      g.textAlign = "center"; g.textBaseline = "top";
      var xt = state.logx ? [2, 5, 10, 20, 50, 100, 200, 500, 1000, 2000] : [0, 500, 1000, 1500, 2000, 2500];
      xt.forEach(function(l){ var xx = Math.round(X(l)) + 0.5; g.beginPath(); g.moveTo(xx, mt); g.lineTo(xx, mt + ph); g.stroke(); g.fillText(String(l), xx, mt + ph + 5); });
      if(spec == "TE"){ g.strokeStyle = "#999"; g.beginPath(); g.moveTo(ml, Y(0)); g.lineTo(ml + pw, Y(0)); g.stroke(); }
      g.fillStyle = "#191919"; g.font = "italic " + font; g.fillText("ℓ", ml + pw / 2, mt + ph + 21);
      g.save(); g.translate(13, mt + ph / 2); g.rotate(-Math.PI / 2); g.textBaseline = "middle"; g.font = font;
      g.fillText(W < 500 ? "Dℓ  [μK²]" : "Dℓ = ℓ(ℓ+1)Cℓ/2π  [μK²]", 0, 0); g.restore();

      g.save(); g.beginPath(); g.rect(ml, mt, pw, ph); g.clip();
      function curve(arr, color, width, dash){
        g.strokeStyle = color; g.lineWidth = width; g.setLineDash(dash || []); g.lineJoin = "round"; g.beginPath();
        for(var i = 0; i < arr.length; i++){ var xx = X(S.ell[i]), yy = Y(arr[i]); if(i == 0) g.moveTo(xx, yy); else g.lineTo(xx, yy); }
        g.stroke(); g.setLineDash([]);
      }
      // Planck 2018 data: [ell, D, err_down, err_up]
      if(state.data){
        var pts = (spec == "TT" && state.logx ? E.planck.TTlow : []).concat(E.planck[spec]); // the unbinned low-ell points only on the log axis
        g.strokeStyle = "rgba(60,60,60,0.55)"; g.fillStyle = "#333"; g.lineWidth = 1;
        pts.forEach(function(d){
          if(d[0] < lmin) return;
          var xx = X(Math.max(d[0], 2)); g.beginPath(); g.moveTo(xx, Y(d[1] - d[2])); g.lineTo(xx, Y(d[1] + d[3])); g.stroke();
          g.beginPath(); g.arc(xx, Y(d[1]), 2.2, 0, 2 * Math.PI); g.fill();
        });
      }
      if(state.fid) curve(F[spec], "#9aa3ad", 1.5, [5, 4]);
      curve(S[spec], "#257de0", 2.4);
      // peak markers on TT
      if(spec == "TT"){
        var pk = peaks(S.ell, S.TT, 100).slice(0, 3);
        g.fillStyle = "#f47230"; g.textAlign = "center"; g.textBaseline = "bottom"; g.font = "600 " + font;
        pk.forEach(function(i, n){
          var xx = X(S.ell[i]), yy = Y(S.TT[i]);
          g.beginPath(); g.arc(xx, yy, 3.5, 0, 2 * Math.PI); g.fill();
          if(n == 0 || W >= 500) g.fillText("ℓ = " + Math.round(peakPos(S.ell, S.TT, i)), xx, yy - 7);
        });
      }
      g.restore();
      // legend
      g.font = font; g.textAlign = "left"; g.textBaseline = "middle";
      var lx = ml + pw - (W < 450 ? 112 : 150), ly = mt + 8;
      function leg(color, dash, label, dot){
        if(dot){ g.fillStyle = "#333"; g.beginPath(); g.arc(lx + 11, ly, 2.4, 0, 2 * Math.PI); g.fill(); }
        else { g.strokeStyle = color; g.lineWidth = dash ? 1.5 : 2.4; g.setLineDash(dash || []); g.beginPath(); g.moveTo(lx, ly); g.lineTo(lx + 22, ly); g.stroke(); g.setLineDash([]); }
        g.fillStyle = "#191919"; g.fillText(label, lx + 28, ly); ly += 18;
      }
      leg("#257de0", null, "Your model");
      if(state.fid) leg("#9aa3ad", [5, 4], "Fiducial");
      if(state.data) leg(null, null, "Planck 2018", true);

      // how far from the precomputed cosmologies are we (in units of the run spacing)?
      var bx = 0; emu.keys.forEach(function(k){ var q = Math.log(p[k] / E.ref[k]) / E.step[k]; bx += q * q; });
      warn.textContent = (spec != "TT" && bx > 4) ? "Several parameters are far from the fiducial values: the " + spec + " curve is only approximate here (up to ~10%)." : "";
      // derived numbers
      var hh = p.h, H0 = 100 * p.lambdaG * hh, ob = p.OmegaB * hh * hh, oc = p.OmegaCDM * hh * hh;
      var OL = 1 - p.OmegaB - p.OmegaCDM - 9.2e-5 * (0.67 * 0.67) / (hh * hh);
      var X2 = chi2(S), pk1 = peaks(S.ell, S.TT, 100)[0];
      var items = [
        ["H₀", H0.toFixed(1), "km/s/Mpc"], ["ω<sub>b</sub> = Ω<sub>b</sub>h²", ob.toFixed(4), ""],
        ["ω<sub>cdm</sub>", oc.toFixed(4), ""], ["Ω<sub>Λ</sub>", OL.toFixed(3), ""],
        ["100 θ<sub>*</sub>", (100 * S.theta).toFixed(4), ""], ["1st peak", pk1 !== undefined ? "ℓ = " + peakPos(S.ell, S.TT, pk1).toFixed(0) : "–", ""],
        ["χ² (TT)", X2.c.toFixed(0), X2.n + " bins"]
      ];
      der.innerHTML = items.map(function(it){ return "<div><span>" + it[0] + "</span><b>" + it[1] + "</b>" + (it[2] ? "<span>" + it[2] + "</span>" : "") + "</div>"; }).join("");
    }

    draw();
    if(window.ResizeObserver) new ResizeObserver(schedule).observe(pc); else window.addEventListener("resize", schedule);
  }

  function init(){
    var css = document.getElementById("cls-style");
    if(!css){ css = document.createElement("style"); css.id = "cls-style"; css.textContent = CSS; document.head.appendChild(css); }
    Array.prototype.forEach.call(document.querySelectorAll(".cl-slider:not([data-cls-mounted])"), function(el){
      el.setAttribute("data-cls-mounted", "1");
      el.innerHTML = "<div class='cls-loading'>Loading the power-spectrum explorer…</div>";
      var p = window.CL_EMULATOR ? Promise.resolve(window.CL_EMULATOR) : load(el.getAttribute("data-src") || "cl_slider/cl_emulator.json");
      p.then(function(E){ mount(el, E); }).catch(function(e){ el.innerHTML = "<div class='cls-loading'>Could not load the spectrum data (" + e.message + ").</div>"; });
    });
  }
  window.CLSlider = { init: init, Emulator: Emulator };
  if(document.readyState == "loading") document.addEventListener("DOMContentLoaded", init); else init();
})();
