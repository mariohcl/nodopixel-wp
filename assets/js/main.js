/* =========================================================
   NodoPixel — Prototipo
   1) Hero: reveal + image trail (vanilla JS)
   2) Smooth scroll + animaciones de scroll (GSAP ScrollSmoother)
   ========================================================= */
(function () {
  'use strict';

  /* ---------- Reveal inicial ---------- */
  function onLoaded() {
    requestAnimationFrame(function () {
      document.body.classList.add('is-loaded');
    });
  }
  // Si hay preloader, el hero se revela cuando éste termina; si no, al cargar
  if (document.documentElement.classList.contains('np-preloading')) {
    document.addEventListener('np:pre-done', onLoaded, { once: true });
  } else if (document.readyState === 'complete') onLoaded();
  else window.addEventListener('load', onLoaded);

  /* =========================================================
     IMAGE TRAIL
     ========================================================= */
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hero  = document.querySelector('.np-hero');
  var trail = document.querySelector('.np-trail');
  if (!hero || !trail || reduceMotion) return;

  // Configuración (ajustable)
  var CFG = {
    threshold:  90,    // px de recorrido del cursor antes de soltar otra imagen
    lerp:       0.1,   // suavizado de la posición "cacheada" (0–1, menor = más smooth)
    moveTime:   900,   // ms que tarda cada imagen en llegar a la posición del cursor
    inTime:     450,   // ms de entrada (opacidad/escala)
    holdTime:   350,   // ms que se queda visible antes de salir
    outTime:    800,   // ms de salida (escala → .2 y opacidad → 0)
    maxRotate:  7,     // grados máximos de rotación aleatoria (0 = sin rotación)
    easeMove:   'cubic-bezier(.16, 1, .3, 1)',   // expo out
    easeIn:     'cubic-bezier(.22, 1, .36, 1)',
    easeOut:    'cubic-bezier(.55, 0, .45, 1)'
  };

  var sources = (trail.getAttribute('data-images') || '')
    .split(',')
    .map(function (s) { return s.trim(); })
    .filter(Boolean);
  if (!sources.length) return;

  // Pool de imágenes (se crean una sola vez)
  var items = sources.map(function (src) {
    var img = new Image();
    img.src = src;
    img.alt = '';
    img.decoding = 'async';
    img.className = 'np-trail__item';
    trail.appendChild(img);
    return img;
  });

  var mouse      = { x: 0, y: 0 };
  var cache      = { x: 0, y: 0 };
  var lastSpawn  = { x: 0, y: 0 };
  var index      = 0;
  var zIndex     = 1;
  var active     = false;   // el cursor ya se movió dentro del hero
  var visible    = true;    // el hero está en viewport
  var rafId      = null;

  function lerp(a, b, n) { return (1 - n) * a + n * b; }
  function dist(x1, y1, x2, y2) { return Math.hypot(x2 - x1, y2 - y1); }

  function localPoint(e) {
    var r = hero.getBoundingClientRect();
    return { x: e.clientX - r.left, y: e.clientY - r.top };
  }

  hero.addEventListener('pointermove', function (e) {
    var p = localPoint(e);
    mouse.x = p.x;
    mouse.y = p.y;

    if (!active) {
      // primer movimiento: sincroniza todo para no "saltar" desde 0,0
      cache.x = lastSpawn.x = mouse.x;
      cache.y = lastSpawn.y = mouse.y;
      active = true;
    }
  }, { passive: true });

  hero.addEventListener('pointerleave', function () {
    active = false;
  });

  function showNext() {
    var img = items[index];
    index = (index + 1) % items.length;

    // cancela animaciones previas de esta imagen
    img.getAnimations().forEach(function (a) { a.cancel(); });

    img.style.zIndex = zIndex++;

    // leve rotación aleatoria (look "fotos sueltas")
    var rot = (Math.random() * 2 - 1) * CFG.maxRotate;
    img.style.rotate = rot.toFixed(2) + 'deg';

    var from = cache.x + 'px ' + cache.y + 'px';
    var to   = mouse.x + 'px ' + mouse.y + 'px';
    var total = CFG.inTime + CFG.holdTime + CFG.outTime;

    // 1) desplazamiento: desde la posición suavizada hasta el cursor
    img.animate(
      [{ translate: from }, { translate: to }],
      { duration: CFG.moveTime, easing: CFG.easeMove, fill: 'forwards' }
    );

    // 2) entrada → espera → salida
    var tIn  = CFG.inTime / total;
    var tOut = (CFG.inTime + CFG.holdTime) / total;

    img.animate(
      [
        { opacity: 0, scale: .6,  offset: 0,    easing: CFG.easeIn  },
        { opacity: 1, scale: 1,   offset: tIn                        },
        { opacity: 1, scale: 1,   offset: tOut, easing: CFG.easeOut },
        { opacity: 0, scale: .2,  offset: 1                          }
      ],
      { duration: total, fill: 'forwards' }
    );
  }

  function render() {
    rafId = null;
    if (!visible) return;

    cache.x = lerp(cache.x, mouse.x, CFG.lerp);
    cache.y = lerp(cache.y, mouse.y, CFG.lerp);

    if (active && dist(mouse.x, mouse.y, lastSpawn.x, lastSpawn.y) > CFG.threshold) {
      showNext();
      lastSpawn.x = mouse.x;
      lastSpawn.y = mouse.y;
    }

    rafId = requestAnimationFrame(render);
  }

  function start() { if (!rafId) rafId = requestAnimationFrame(render); }

  // Pausa el loop cuando el hero sale de pantalla
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      visible = entries[0].isIntersecting;
      if (visible) start();
    }).observe(hero);
  }

  start();
})();

/* =========================================================
   SMOOTH SCROLL + SCROLL ANIMATIONS (GSAP)
   ========================================================= */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Separar títulos en palabras (data-words) ---------- */
  function splitWords(el) {
    var words = el.textContent.trim().split(/\s+/);
    el.textContent = '';
    words.forEach(function (w, i) {
      var span = document.createElement('span');
      span.className = 'np-word';
      span.textContent = w;
      el.appendChild(span);
      if (i < words.length - 1) el.appendChild(document.createTextNode(' '));
    });
    return el.querySelectorAll('.np-word');
  }

  var wordTitles = document.querySelectorAll('[data-words]');

  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;

  gsap.registerPlugin(ScrollTrigger);

  /* ---------- Smooth scroll (mismo ajuste que Studio Fifty: smooth 1.35) ---------- */
  ScrollTrigger.config({ ignoreMobileResize: true });   // evita recálculos/saltos por la barra del móvil

  if (!reduceMotion && typeof window.ScrollSmoother !== 'undefined') {
    gsap.registerPlugin(ScrollSmoother);
    ScrollSmoother.create({
      wrapper: '#smooth-wrapper',
      content: '#smooth-content',
      smooth: 1.35,          // segundos que tarda en "alcanzar" el scroll real
      effects: false,        // sin data-speed: el parallax lo controlamos abajo (más estable al final de la página)
      smoothTouch: 0.1       // suavizado leve en móvil
    });
  }

  if (reduceMotion) return;

  /* ---------- Títulos: palabras se encienden con el scroll ---------- */
  wordTitles.forEach(function (title) {
    var words = splitWords(title);
    gsap.fromTo(words,
      { color: 'rgba(0, 9, 60, .14)' },
      {
        color: 'rgba(0, 9, 60, 1)',
        ease: 'none',
        stagger: 0.08,
        scrollTrigger: {
          trigger: title,
          start: 'top 85%',
          end: 'bottom 45%',
          scrub: true
        }
      }
    );
  });

  /* ---------- Fade-up del resto del bloque ---------- */
  gsap.utils.toArray('.np-about__text, .np-link-dot, .np-about__body > .np-dot, .np-about__meta').forEach(function (el) {
    gsap.from(el, {
      y: 30,
      opacity: 0,
      duration: 1.1,
      ease: 'expo.out',
      scrollTrigger: { trigger: el, start: 'top 90%', once: true }
    });
  });

  /* ---------- Media full: parallax + leve zoom-out ----------
     Todo sobre UN solo elemento (una sola capa en GPU) y con rangos que
     nunca pasan del final de la página (clamp), para que no tiemble al llegar abajo. */
  var showcase  = document.querySelector('.np-showcase');
  var mediaWrap = document.querySelector('.np-showcase__media');

  if (showcase && mediaWrap) {
    gsap.set(mediaWrap, { force3D: true });

    gsap.fromTo(mediaWrap,
      { yPercent: -6 },
      {
        yPercent: 6,
        ease: 'none',
        scrollTrigger: {
          trigger: showcase,
          start: 'top bottom',
          end: 'clamp(bottom top)',
          scrub: true
        }
      }
    );

    gsap.fromTo(mediaWrap,
      { scale: 1.15 },
      {
        scale: 1,
        ease: 'none',
        immediateRender: false,
        scrollTrigger: {
          trigger: showcase,
          start: 'top bottom',
          end: 'clamp(top top)',
          scrub: true
        }
      }
    );
  }

  /* ---------- Hero: pausar sus animaciones CSS cuando no se ve ----------
     (los glows con blur grande consumen GPU aunque estén fuera de pantalla) */
  var heroSec = document.querySelector('.np-hero');
  if (heroSec) {
    ScrollTrigger.create({
      trigger: heroSec,
      start: 'top top',
      end: 'bottom top',
      onLeave:     function () { heroSec.classList.add('is-paused'); },
      onEnterBack: function () { heroSec.classList.remove('is-paused'); }
    });
  }

  /* ---------- Sticky header ---------- */
  var header = document.querySelector('.np-header');
  if (header) {
    var STICKY_AT = 120;     // px de scroll para activar el sticky
    ScrollTrigger.create({
      start: 0,
      end: 'max',
      onUpdate: function (self) { header.classList.toggle('is-sticky', self.scroll() > STICKY_AT); }
    });

    /* Color del header según la sección que tiene detrás (sin revisar en cada frame:
       un disparador por sección oscura, que se activa al pasar bajo el centro del header) */
    var darkTriggers = [];
    var mid = function () { return Math.round(header.offsetHeight / 2); };
    var syncTheme = function () {
      header.classList.toggle('is-on-dark', darkTriggers.some(function (t) { return t.isActive; }));
    };
    gsap.utils.toArray('[data-header="dark"]').forEach(function (sec) {
      darkTriggers.push(ScrollTrigger.create({
        trigger: sec,
        start: function () { return 'top ' + mid() + 'px'; },
        end:   function () { return 'bottom ' + mid() + 'px'; },
        refreshPriority: -1,          // se calcula al final, con los pins ya puestos
        onToggle: syncTheme,
        onRefresh: syncTheme
      }));
    });
  }

  /* ---------- Re-medir cuando cambia el alto del contenido ----------
     Si la fuente (Zalando Sans) o las imágenes cargan después de iniciar el smooth,
     el alto real cambia y el scroll queda descalzado: eso produce el "tiritón" al final. */
  var refresh = function () { ScrollTrigger.refresh(); };
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(refresh);
  window.addEventListener('load', refresh, { once: true });

  var content = document.querySelector('#smooth-content');
  if (content && 'ResizeObserver' in window) {
    var lastH = 0, rTimer;
    new ResizeObserver(function (entries) {
      var h = Math.round(entries[0].contentRect.height);
      if (h === lastH) return;
      lastH = h;
      clearTimeout(rTimer);
      rTimer = setTimeout(refresh, 150);
    }).observe(content);
  }
})();

/* =========================================================
   SERVICIOS: lista + panel (hover / foco / tap)
   ========================================================= */
(function () {
  'use strict';

  var section = document.querySelector('.np-services');
  if (!section) return;

  var items    = section.querySelectorAll('.np-services__item');
  var contents = section.querySelectorAll('.np-services__content');
  var LEAVE_MS = 450;
  var current  = 0;

  // índice por línea para el stagger (--i)
  contents.forEach(function (c) {
    c.querySelectorAll('.np-ln').forEach(function (ln, i) { ln.style.setProperty('--i', i); });
  });

  function activate(idx) {
    if (idx === current) return;
    var prev = contents[current];
    var next = contents[idx];

    items[current].classList.remove('is-active');
    items[idx].classList.add('is-active');

    // sale el anterior (líneas suben), entra el nuevo (líneas suben desde abajo)
    prev.classList.remove('is-active');
    prev.classList.add('is-leaving');
    clearTimeout(prev._leaveT);
    prev._leaveT = setTimeout(function () { prev.classList.remove('is-leaving'); }, LEAVE_MS);

    clearTimeout(next._leaveT);
    next.classList.remove('is-leaving');
    next.classList.add('is-active');

    current = idx;
  }

  items.forEach(function (item) {
    var idx = parseInt(item.getAttribute('data-service'), 10);
    item.addEventListener('mouseenter', function () { activate(idx); });
    item.addEventListener('focus',      function () { activate(idx); });
    item.addEventListener('click',      function () { activate(idx); });
  });

  /* Panel "sticky" en desktop (CSS sticky no funciona dentro del smooth scroll → pin de ScrollTrigger) */
  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var panel = section.querySelector('.np-services__panel');
  var list  = section.querySelector('.np-services__list');

  ScrollTrigger.matchMedia({
    '(min-width: 1025px)': function () {
      ScrollTrigger.create({
        trigger: panel,
        start: 'top 25%',
        endTrigger: list,
        end: function () { return 'bottom ' + (window.innerHeight * 0.25 + panel.offsetHeight) + 'px'; },
        pin: true,
        pinSpacing: false,
        invalidateOnRefresh: true,
        refreshPriority: 3      // pins de arriba hacia abajo: se calculan en orden de página
      });
    }
  });
})();

/* =========================================================
   OUTRO: marquee + video que crece (pin + scrub) · FOOTER
   ========================================================= */
(function () {
  'use strict';

  var outro = document.querySelector('.np-outro');
  var video = document.querySelector('.np-outro__video');

  /* Video: solo se reproduce cuando la sección está en pantalla (ahorra CPU/GPU) */
  if (outro && video && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) { var p = video.play(); if (p && p.catch) p.catch(function () {}); }
      else video.pause();
    }, { rootMargin: '200px 0px' }).observe(outro);
  }

  /* Marca gigante del footer: ocupa exactamente el ancho y queda "enterrada"
     (el contenedor muestra solo la mitad superior de las letras) */
  var brandEl  = document.querySelector('.np-footer__brand-inner');
  var brandBox = document.querySelector('.np-footer__brand');
  var BURIED   = 0.5;   // fracción visible de la altura de las letras (0.5 = mitad)
  function fitBrand() {
    if (!brandEl || !brandBox) return;
    brandEl.style.fontSize = '100px';
    var w = brandEl.scrollWidth;
    if (!w) return;
    var fs = 100 * brandBox.clientWidth / w;
    brandEl.style.fontSize = fs.toFixed(2) + 'px';
    // alto de mayúsculas ≈ 0.72em; el texto arranca ~0.04em bajo el borde (line-height .8)
    brandBox.style.height = (fs * (0.04 + 0.72 * BURIED)).toFixed(1) + 'px';
    alignFooter(fs);
  }

  /* Los textos del footer se alinean con el borde visible de las letras (la "N" y la "l"),
     no con la caja del texto. La tinta de "NodoPixel" (Zalando Sans 700/400, tracking -.06em)
     empieza 0.062em a la derecha de la caja y termina 0.014em antes (medido en pantalla). */
  var footRows = document.querySelectorAll('.np-footer__top, .np-footer__bottom');
  function alignFooter(fs) {
    footRows.forEach(function (row) {
      row.style.paddingLeft  = (fs * 0.062).toFixed(1) + 'px';
      row.style.paddingRight = (fs * 0.014).toFixed(1) + 'px';
    });
  }
  fitBrand();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitBrand);
  window.addEventListener('resize', fitBrand);

  if (!outro || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var stage = outro.querySelector('.np-outro__stage');
  var card  = outro.querySelector('.np-outro__card');
  var shade = outro.querySelector('.np-outro__shade');
  var lines = outro.querySelectorAll('.np-outro__title .np-ln > span');
  var btn   = outro.querySelectorAll('.np-outro__text, .np-btn-light');   // bajada opcional + botón

  var PIN_VH = 1.8;     // pantallas que la sección queda fija (más = más lento)

  /* Solo propiedades de GPU (scale/rotate) + border-radius: sin clip-path,
     que obliga a repintar el video en cada frame y hace tiritar el scroll. */
  var portrait = window.innerWidth < window.innerHeight;
  var START_SCALE = portrait ? 0.55 : 0.3;
  gsap.set(card, {
    scale: START_SCALE,
    rotation: -8,
    borderRadius: (24 / START_SCALE) + 'px',   // ≈24px visibles al inicio
    force3D: true
  });
  gsap.set(lines, { yPercent: 105 });
  gsap.set(btn,   { autoAlpha: 0, y: 24 });

  // 1) Pin: la sección queda fija mientras el video termina de crecer y aparece el CTA
  ScrollTrigger.create({
    trigger: stage,
    start: 'top top',
    end: function () { return '+=' + window.innerHeight * PIN_VH; },
    pin: true,
    invalidateOnRefresh: true
  });

  // 2) Animación: empieza apenas la sección asoma por abajo (no al llegar arriba)
  var tl = gsap.timeline({
    defaults: { ease: 'none' },
    scrollTrigger: {
      trigger: outro,
      start: 'top bottom',
      end: function () { return '+=' + window.innerHeight * (1 + PIN_VH); },
      scrub: true,
      invalidateOnRefresh: true
    }
  });

  // tiempo total = 1 (entrada) + PIN_VH (fijo) → la tarjeta llena la pantalla poco después de fijarse
  tl.to(card, {
    scale: 1,
    rotation: 0,
    borderRadius: '0px',
    ease: 'power1.inOut',
    duration: 0.58
  }, 0);

  tl.to(shade, { opacity: 1, duration: 0.12 }, 0.58);
  tl.to(lines, { yPercent: 0, ease: 'power3.out', duration: 0.14, stagger: 0.04 }, 0.64);
  tl.to(btn,   { autoAlpha: 1, y: 0, ease: 'power3.out', duration: 0.12, stagger: 0.03 }, 0.74);
  tl.to({}, { duration: 0.14 }, 0.86);   // pequeña pausa final con todo visible

  /* Footer: la marca sube desde abajo y queda medio enterrada */
  if (brandEl) {
    gsap.fromTo(brandEl,
      { yPercent: 45 },
      {
        yPercent: 0,
        ease: 'none',
        scrollTrigger: {
          trigger: '.np-footer',
          start: 'top bottom',
          end: 'clamp(bottom bottom)',
          scrub: true
        }
      });
  }

  ScrollTrigger.refresh();
})();

/* =========================================================
   PROYECTOS: tarjetas apiladas (pin + leve achicado)
   ========================================================= */
(function () {
  'use strict';

  var works = document.querySelectorAll('.np-work');
  if (!works.length) return;

  works.forEach(function (w, i) {
    w.style.position = 'relative';
    w.style.zIndex = i + 1;
    var dim = document.createElement('span');
    dim.className = 'np-work__dim';
    w.querySelector('.np-work__card').appendChild(dim);
  });

  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var header = document.querySelector('.np-header');
  function topOffset() { return (header ? header.offsetHeight : 0) + 16; }
  var last = works[works.length - 1];

  /* Pausa: cada tarjeta queda quieta y completa un tramo de scroll antes de
     que asome la siguiente (incluida la última, antes de soltar el bloque). */
  var HOLD = 0.45;   // fracción de pantalla de pausa (más = pausa más larga)
  function hold() { return Math.round(window.innerHeight * HOLD); }
  function setGaps() {
    works.forEach(function (w, i) {
      if (i < works.length - 1) w.style.marginBottom = hold() + 'px';
    });
  }
  setGaps();
  ScrollTrigger.addEventListener('refreshInit', setGaps);

  works.forEach(function (w, i) {
    if (i === works.length - 1) return;
    var card = w.querySelector('.np-work__card');
    var dim  = w.querySelector('.np-work__dim');
    var next = works[i + 1];

    // queda fija hasta que la última tarjeta llega arriba
    ScrollTrigger.create({
      trigger: w,
      start: function () { return 'top ' + topOffset() + 'px'; },
      endTrigger: last,
      end: function () { return 'top ' + (topOffset() - hold()) + 'px'; },   // = fin de la pausa de la última
      pin: true,
      pinSpacing: false,
      invalidateOnRefresh: true,
      refreshPriority: 2
    });

    // mientras la siguiente sube, esta se achica y oscurece un poco
    var st = {
      trigger: next,
      start: 'top bottom',
      end: function () { return 'top ' + topOffset() + 'px'; },
      scrub: true,
      invalidateOnRefresh: true,
      refreshPriority: 2
    };
    gsap.to(card, { scale: 0.94, ease: 'none', force3D: true, scrollTrigger: st });
    gsap.to(dim,  { opacity: 0.4, ease: 'none', scrollTrigger: Object.assign({}, st) });
  });

  // la última también se queda quieta durante la pausa antes de que siga la página
  ScrollTrigger.create({
    trigger: last,
    start: function () { return 'top ' + topOffset() + 'px'; },
    end: function () { return '+=' + hold(); },
    pin: true,
    invalidateOnRefresh: true,
    refreshPriority: 2
  });

  ScrollTrigger.refresh();
})();

/* =========================================================
   STATEMENT: texto que se rellena con el scroll + imágenes en línea
   ========================================================= */
(function () {
  'use strict';

  var title = document.querySelector('[data-inline-images]');
  if (!title) return;

  var originalHTML = title.innerHTML;
  var lines = [];       // [{ el, markers: [{el, at}] }]
  var progress = 0;

  // 1) Palabras + imágenes como piezas sueltas
  function buildPieces() {
    title.innerHTML = originalHTML;
    var pieces = [];
    Array.prototype.slice.call(title.childNodes).forEach(function (n) {
      if (n.nodeType === 3) {
        n.textContent.split(/\s+/).filter(Boolean).forEach(function (w) {
          var s = document.createElement('span');
          s.className = 'np-sword';
          s.textContent = w;
          pieces.push(s);
        });
      } else if (n.nodeType === 1 && n.classList.contains('np-inimg')) {
        if (!n.querySelector('img')) {
          var img = document.createElement('img');
          img.src = n.getAttribute('data-src');
          img.alt = '';
          img.decoding = 'async';
          n.appendChild(img);
        }
        pieces.push(n);
      }
    });
    title.innerHTML = '';
    pieces.forEach(function (p, i) {
      title.appendChild(p);
      if (i < pieces.length - 1) title.appendChild(document.createTextNode(' '));
    });
    return pieces;
  }

  // 2) Agrupar por línea visual (con las imágenes abiertas, que es el ancho final)
  function buildLines() {
    var pieces = buildPieces();
    var imgs = title.querySelectorAll('.np-inimg');
    imgs.forEach(function (m) { m.style.transition = 'none'; m.classList.add('is-open'); });

    // agrupar por el centro vertical (las imágenes y las letras tienen distinto "top")
    var fs = parseFloat(getComputedStyle(title).fontSize) || 60;
    var groups = [], lastMid = null;
    pieces.forEach(function (p) {
      var r = p.getBoundingClientRect(), mid = r.top + r.height / 2;
      if (lastMid === null || Math.abs(mid - lastMid) > fs * 0.5) { groups.push([]); lastMid = mid; }
      groups[groups.length - 1].push(p);
    });

    title.innerHTML = '';
    lines = groups.map(function (g) {
      var line = document.createElement('span');
      line.className = 'np-sline';
      g.forEach(function (p, i) {
        line.appendChild(p);
        // sin espacio después de una imagen: cerrada no deja hueco doble; abierta usa su margen
        if (i < g.length - 1 && !p.classList.contains('np-inimg')) line.appendChild(document.createTextNode(' '));
      });
      title.appendChild(line);
      return { el: line, markers: [] };
    });

    // posición de cada imagen dentro de su línea (0–1)
    lines.forEach(function (L) {
      var lw = L.el.getBoundingClientRect();
      L.el.querySelectorAll('.np-inimg').forEach(function (m) {
        var r = m.getBoundingClientRect();
        L.markers.push({ el: m, at: Math.max(0, Math.min(1, (r.left - lw.left + r.width * 0.3) / lw.width)) });
      });
    });

    imgs.forEach(function (m) { m.classList.remove('is-open'); });
    title.offsetWidth;   // reflow
    imgs.forEach(function (m) { m.style.transition = ''; });
    render();
  }

  // 3) Pintar según progreso
  function render() {
    var n = lines.length;
    lines.forEach(function (L, i) {
      var lp = Math.max(0, Math.min(1, progress * n - i));
      // degradado 300%: 100% = todo apagado, 0% = todo pintado (con borde suave)
      L.el.style.backgroundPosition = (100 - lp * 100).toFixed(2) + '% 0';
      L.markers.forEach(function (m) { m.el.classList.toggle('is-open', lp >= m.at); });
    });
  }

  buildLines();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(buildLines);
  var rT;
  window.addEventListener('resize', function () { clearTimeout(rT); rT = setTimeout(buildLines, 200); });

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
    progress = 1; render();
    return;
  }

  ScrollTrigger.create({
    trigger: title,
    start: 'top 80%',
    end: 'bottom 45%',
    onUpdate: function (self) { progress = self.progress; render(); },
    onRefresh: function (self) { progress = self.progress; render(); }
  });
})();

/* =========================================================
   PRELOADER: carga real + mínimo/máximo + una vez por sesión
   ========================================================= */
(function () {
  'use strict';

  var html = document.documentElement;
  var pre  = document.getElementById('np-pre');
  if (!pre) return;
  if (!html.classList.contains('np-preloading')) { pre.parentNode.removeChild(pre); return; }

  // Corto: al venir de otra página del sitio la cortina ya está puesta; solo espera lo justo y sube
  var quick  = html.classList.contains('np-pre-quick');
  var MIN_MS = quick ? 250 : 800;      // deja terminar la animación del logo (corto: favorece el LCP)
  var MAX_MS = quick ? 1200 : 2500;    // tope: nunca más que esto, aunque algo no cargue

  var fill = pre.querySelector('.np-pre__fill');
  var pct  = pre.querySelector('.np-pre__pct');
  var t0   = performance.now();

  // Pausar el smooth scroll mientras carga
  var smoother = window.ScrollSmoother && window.ScrollSmoother.get ? window.ScrollSmoother.get() : null;
  if (smoother) smoother.paused(true);

  // ---- Tareas reales: fuente + imágenes visibles al entrar (no el video del final) ----
  var tasks = [];
  if (document.fonts && document.fonts.ready) tasks.push(document.fonts.ready);
  var critical = document.querySelectorAll('.np-header img, .np-hero img');
  Array.prototype.forEach.call(critical, function (img) {
    if (img.complete) return;
    tasks.push(new Promise(function (res) { img.addEventListener('load', res, { once: true }); img.addEventListener('error', res, { once: true }); }));
  });
  tasks.push(new Promise(function (res) {
    if (document.readyState !== 'loading') res(); else document.addEventListener('DOMContentLoaded', res, { once: true });
  }));

  var total = tasks.length, done = 0, shown = 0, finished = false;
  tasks.forEach(function (p) { Promise.resolve(p).then(tick, tick); });
  function tick() {
    done++;
    // corto (sin barra): sube apenas esté todo listo, respetando el mínimo
    if (quick && done === total) setTimeout(finish, Math.max(0, MIN_MS - (performance.now() - t0)));
  }
  if (quick) setTimeout(finish, MAX_MS);

  function frame() {
    if (finished || quick) return;
    var elapsed = performance.now() - t0;
    // progreso: carga real, pero nunca más rápido que el tiempo mínimo
    var real = done / total;
    var target = Math.min(real, elapsed / MIN_MS);
    if (elapsed >= MAX_MS) target = 1;
    shown += (target - shown) * 0.12;
    if (target === 1 && shown > 0.995) shown = 1;
    fill.style.transform = 'scaleX(' + shown.toFixed(4) + ')';
    pct.textContent = Math.round(shown * 100);
    if (shown >= 1) return finish();
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);

  function finish() {
    if (finished) return;
    finished = true;
    try { sessionStorage.setItem('np-pre', '1'); } catch (e) {}
    pre.classList.add('is-leaving');
    // el hero empieza a revelarse mientras sube la cortina
    setTimeout(function () {
      html.classList.remove('np-preloading');
      if (smoother) smoother.paused(false);
      document.dispatchEvent(new CustomEvent('np:pre-done'));
    }, 450);
    setTimeout(function () {
      if (pre.parentNode) pre.parentNode.removeChild(pre);
      html.classList.remove('np-pre-quick');
    }, 1400);
  }

  // salir antes con clic o tecla
  pre.addEventListener('click', function () { shown = 1; finish(); });
})();

/* =========================================================
   PROCESO: franja de fotos — la activa se expande, avance automático,
   el mouse elige y pausa, en móvil se toca
   ========================================================= */
(function () {
  'use strict';

  var section = document.querySelector('.np-process');
  if (!section) return;
  var strip  = section.querySelector('.np-pstrip');
  var panels = section.querySelectorAll('.np-ppanel');
  var caps   = section.querySelectorAll('.np-pcap');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var STEP_MS = 5000;   // igual que --np-pr-time en el CSS
  var current = 0, timer = null, visible = false, hovering = false;

  function show(i) {
    if (i === current) return;
    var prev = caps[current];
    prev.classList.remove('is-active');
    prev.classList.add('is-leaving');
    setTimeout(function () { prev.classList.remove('is-leaving'); }, 450);

    panels[current].classList.remove('is-active');
    panels[current].setAttribute('aria-selected', 'false');
    current = i;
    panels[i].classList.add('is-active');
    panels[i].setAttribute('aria-selected', 'true');
    caps[i].classList.remove('is-leaving');
    caps[i].classList.add('is-active');
    restart();
  }

  // reinicia la barra y el temporizador
  function restart() {
    clearTimeout(timer);
    section.classList.remove('is-playing');
    void section.offsetWidth;               // reflow: reinicia la animación de la barra
    if (!visible || reduce) return;
    section.classList.add('is-playing');
    if (!hovering) timer = setTimeout(next, STEP_MS);
  }
  function next() { show((current + 1) % panels.length); }

  panels.forEach(function (p, i) {
    p.setAttribute('role', 'tab');
    p.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
    p.addEventListener('mouseenter', function () { show(i); });
    p.addEventListener('click',      function () { show(i); });
    p.addEventListener('focus',      function () { show(i); });
  });

  // con el mouse encima: pausa (la barra se congela)
  strip.addEventListener('mouseenter', function () {
    hovering = true; clearTimeout(timer); section.classList.add('is-paused');
  });
  strip.addEventListener('mouseleave', function () {
    hovering = false; section.classList.remove('is-paused'); restart();
  });

  // solo avanza cuando la sección está en pantalla
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      visible = entries[0].isIntersecting;
      if (visible) restart(); else { clearTimeout(timer); section.classList.remove('is-playing'); }
    }, { threshold: 0.35 }).observe(strip);
  }

  // entrada: fotos de abajo hacia arriba
  if (!reduce && typeof window.ScrollTrigger !== 'undefined') {
    strip.classList.add('js-reveal');
    ScrollTrigger.create({
      trigger: strip,
      start: 'top 80%',
      once: true,
      onEnter: function () { strip.classList.add('is-in'); }
    });
  }
})();

/* =========================================================
   MENÚ: ola de pixeles desde el botón → navy sólido → contenido
   ========================================================= */
(function () {
  'use strict';

  var btn    = document.querySelector('.np-burger');
  var menu   = document.getElementById('np-menu');
  if (!btn || !menu) return;
  var grid   = menu.querySelector('.np-menu__pixels');
  var links  = menu.querySelectorAll('.np-menu__link');
  var html   = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var COLORS = ['#00093c', '#00093c', '#1b0b6b', '#8609fb', '#8609fb', '#f633ef', '#ef5b41', '#f8c751'];   // más navy/violeta, toques cálidos
  var SPREAD = 520;          // ms que tarda la ola en cruzar la pantalla
  var isOpen = false, busy = false, maxDelay = 0, timers = [];

  links.forEach(function (a, i) { a.style.setProperty('--i', i); });

  function later(fn, ms) { timers.push(setTimeout(fn, ms)); }
  function clearTimers() { timers.forEach(clearTimeout); timers = []; }

  // Construye la grilla según la pantalla; el retardo depende de la distancia al botón
  function buildGrid() {
    var w = window.innerWidth, h = window.innerHeight;
    var cell = Math.max(48, Math.round(Math.min(w, 1600) / 18));
    var cols = Math.ceil(w / cell), rows = Math.ceil(h / cell);
    grid.style.gridTemplateColumns = 'repeat(' + cols + ', 1fr)';
    grid.style.gridTemplateRows    = 'repeat(' + rows + ', 1fr)';
    var b = btn.getBoundingClientRect();
    var ox = (b.left + b.width / 2) / cell, oy = (b.top + b.height / 2) / cell;
    var maxD = Math.hypot(Math.max(ox, cols - ox), Math.max(oy, rows - oy));
    var frag = document.createDocumentFragment();
    maxDelay = 0;
    for (var r = 0; r < rows; r++) {
      for (var c = 0; c < cols; c++) {
        var i = document.createElement('i');
        var d = Math.hypot(c + .5 - ox, r + .5 - oy) / maxD * SPREAD + Math.random() * 90;
        maxDelay = Math.max(maxDelay, d);
        i.style.setProperty('--d', d.toFixed(0) + 'ms');
        i.style.setProperty('--c', COLORS[(Math.random() * COLORS.length) | 0]);
        frag.appendChild(i);
      }
    }
    grid.innerHTML = '';
    grid.appendChild(frag);
  }

  function smoother() { return window.ScrollSmoother && ScrollSmoother.get ? ScrollSmoother.get() : null; }

  function open() {
    if (isOpen || busy) return;
    isOpen = busy = true; clearTimers();
    buildGrid();
    menu.hidden = false;
    menu.classList.remove('is-closing', 'is-solid', 'show-content');
    void menu.offsetWidth;
    menu.classList.add('is-opening');
    html.classList.add('np-menu-open');
    btn.setAttribute('aria-expanded', 'true');
    btn.setAttribute('aria-label', 'Cerrar menú');
    var s = smoother(); if (s) s.paused(true);
    var t = reduce ? 0 : maxDelay + 550;
    later(function () { menu.classList.add('show-content'); }, reduce ? 0 : maxDelay * .8 + 260);   // el texto entra cuando la ola ya se asentó
    later(function () {
      menu.classList.add('is-solid');
      menu.classList.remove('is-opening');
      busy = false;
      if (links[0]) links[0].focus({ preventScroll: true });
    }, t);
  }

  function close(afterClose) {
    if (!isOpen || busy) return;
    busy = true; clearTimers();
    menu.classList.remove('show-content');
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('aria-label', 'Abrir menú');
    later(function () {
      menu.classList.remove('is-solid');
      menu.classList.add('is-closing');
    }, reduce ? 0 : 280);
    later(function () {
      menu.classList.remove('is-closing');
      menu.hidden = true;
      html.classList.remove('np-menu-open');
      var s = smoother(); if (s) s.paused(false);
      isOpen = busy = false;
      if (typeof afterClose === 'function') afterClose();
      else btn.focus({ preventScroll: true });
    }, reduce ? 0 : 280 + maxDelay + 460);
  }

  btn.addEventListener('click', function () { isOpen ? close() : open(); });
  document.addEventListener('keydown', function (e) {
    if (!isOpen) return;
    if (e.key === 'Escape') close();
    // foco atrapado dentro del menú + botón
    if (e.key === 'Tab') {
      var f = [btn].concat(Array.prototype.slice.call(menu.querySelectorAll('a')));
      var i = f.indexOf(document.activeElement);
      if (e.shiftKey && (i <= 0)) { e.preventDefault(); f[f.length - 1].focus(); }
      else if (!e.shiftKey && i === f.length - 1) { e.preventDefault(); f[0].focus(); }
    }
  });

  // Links: cerrar y luego ir a la sección con scroll suave
  menu.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href');
      var target = id.length > 1 ? document.querySelector(id) : null;
      if (!target) return;
      e.preventDefault();
      close(function () {
        var s = smoother();
        if (s) s.scrollTo(target, true, 'top top');
        else target.scrollIntoView({ behavior: 'smooth' });
      });
    });
  });
})();

/* =========================================================
   VOLVER ARRIBA: 10 pixeles = progreso del scroll
   ========================================================= */
(function () {
  'use strict';

  var btn = document.querySelector('.np-totop');
  if (!btn) return;
  var pix = btn.querySelectorAll('.np-totop__pix i');
  var hero = document.querySelector('.np-hero');
  var lastOn = -1, lastVis = null;

  function update() {
    var max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    var y = window.scrollY || window.pageYOffset;
    var p = Math.min(1, y / max);
    var on = Math.round(p * pix.length);
    if (on !== lastOn) {
      pix.forEach(function (el, i) { el.classList.toggle('is-on', i < on); });
      lastOn = on;
    }
    var vis = y > (hero ? hero.offsetHeight * 0.6 : 400);
    if (vis !== lastVis) { btn.classList.toggle('is-visible', vis); lastVis = vis; }
  }

  window.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();

  btn.addEventListener('click', function () {
    var s = window.ScrollSmoother && ScrollSmoother.get ? ScrollSmoother.get() : null;
    if (s) s.scrollTo(0, true);
    else window.scrollTo({ top: 0, behavior: 'smooth' });
  });
})();

/* =========================================================
   Links internos (#seccion) fuera del menú: scroll suave con el smooth scroll
   ========================================================= */
(function () {
  'use strict';
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href^="#"]');
    if (!a || a.closest('.np-menu')) return;            // el menú tiene su propio manejo
    var id = a.getAttribute('href');
    if (id.length < 2) return;
    var target = document.querySelector(id);
    if (!target) return;
    var s = window.ScrollSmoother && ScrollSmoother.get ? ScrollSmoother.get() : null;
    if (!s) return;                                     // sin GSAP: salto nativo
    e.preventDefault();
    s.scrollTo(target, true, 'top top');
  });

  /* Llegada desde otra página con #seccion (ej: contacto.html → ./#servicios):
     con el smooth scroll el salto nativo no es confiable, se ubica al cargar */
  if (location.hash.length > 1) {
    var goHash = function () {
      var t; try { t = document.querySelector(location.hash); } catch (err) { return; }
      var s = window.ScrollSmoother && ScrollSmoother.get ? ScrollSmoother.get() : null;
      if (t && s) { ScrollTrigger.refresh(); s.scrollTo(t, false, 'top top'); }
    };
    if (document.documentElement.classList.contains('np-preloading')) document.addEventListener('np:pre-done', goHash, { once: true });
    else window.addEventListener('load', function () { setTimeout(goHash, 60); }, { once: true });
  }
})();

/* =========================================================
   TRANSICIÓN ENTRE PÁGINAS: cortina navy (la misma del preloader)
   Al salir: sube desde abajo y cubre · al llegar: la página nueva
   la muestra puesta (np-pre-quick) y la retira hacia arriba.
   ========================================================= */
(function () {
  'use strict';

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var OUT_MS = 720;    // lo que tarda en cubrir antes de cambiar de página
  var busy = false;

  function curtain() {
    var c = document.querySelector('.np-curtain');
    if (c) return c;
    c = document.createElement('div');
    c.className = 'np-curtain';
    c.setAttribute('aria-hidden', 'true');
    var mark = document.querySelector('.np-header .np-logo-mark svg');
    if (mark) {
      var w = document.createElement('div');
      w.className = 'np-curtain__mark';
      w.appendChild(mark.cloneNode(true));
      c.appendChild(w);
    }
    document.body.appendChild(c);
    c.getBoundingClientRect();          // fuerza el estado inicial antes de animar
    return c;
  }

  function go(url) {
    if (busy) return;
    if (reduce) { window.location.href = url; return; }
    busy = true;
    curtain().classList.add('is-in');
    try { sessionStorage.setItem('np-nav', '1'); } catch (e) {}
    setTimeout(function () { window.location.href = url; }, OUT_MS);
  }
  window.npGo = go;   // lo usa el formulario de contacto al ir a gracias

  document.addEventListener('click', function (e) {
    if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a) return;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#') return;                         // misma página: lo maneja el scroll
    if (a.target && a.target !== '_self') return;
    if (a.hasAttribute('download')) return;
    if (a.protocol !== location.protocol || a.host !== location.host) return;   // externos, mailto:, tel:
    if (a.pathname === location.pathname && a.search === location.search && a.hash) return;
    e.preventDefault();
    go(a.href);
  });

  // Volver con el botón "atrás" (página restaurada desde caché): sacar la cortina
  window.addEventListener('pageshow', function (e) {
    if (!e.persisted) return;
    busy = false;
    var c = document.querySelector('.np-curtain');
    if (c) c.classList.remove('is-in');
    try { sessionStorage.removeItem('np-nav'); } catch (err) {}
  });
})();

/* =========================================================
   CONTACTO: validación del formulario + página de gracias
   - Prototipo (form[data-np-proto]): valida aquí y lleva a gracias.html.
   - WordPress (Contact Form 7): CF7 valida y envía; al enviarse
     redirige a la URL del contenedor [data-redirect] (evento wpcf7mailsent).
   Los errores usan las mismas clases que CF7 (wpcf7-not-valid / -tip).
   ========================================================= */
(function () {
  'use strict';

  // WordPress: redirección después de un envío correcto
  document.addEventListener('wpcf7mailsent', function (e) {
    var holder = e.target && e.target.closest ? e.target.closest('[data-redirect]') : null;
    if (!holder) return;
    var url = holder.getAttribute('data-redirect');
    if (window.npGo) window.npGo(url); else window.location.href = url;
  });

  var form = document.querySelector('form[data-np-proto]');
  if (!form) return;

  var MSG = {
    required: 'Completa este campo.',
    email:    'Revisa el correo, parece incompleto.',
    tel:      'Revisa el teléfono.',
    url:      'Revisa la dirección (ej: tuempresa.cl).',
    radio:    'Elige una opción.',
    accept:   'Necesitamos tu autorización para responderte.',
    summary:  'Revisa los campos marcados.'
  };
  var output = form.querySelector('.wpcf7-response-output');
  var tried = false;

  function wrapOf(el) { return el.closest('.wpcf7-form-control-wrap'); }

  function setError(wrap, control, msg) {
    var tip = wrap.querySelector('.wpcf7-not-valid-tip');
    if (!msg) {
      if (tip) tip.remove();
      control.classList.remove('wpcf7-not-valid');
      control.removeAttribute('aria-invalid');
      control.removeAttribute('aria-describedby');
      return true;
    }
    if (!tip) {
      tip = document.createElement('span');
      tip.className = 'wpcf7-not-valid-tip';
      tip.id = 'np-err-' + wrap.getAttribute('data-name');
      wrap.appendChild(tip);
    }
    tip.textContent = msg;
    control.classList.add('wpcf7-not-valid');
    control.setAttribute('aria-invalid', 'true');
    control.setAttribute('aria-describedby', tip.id);
    return false;
  }

  function check(wrap) {
    var group = wrap.querySelector('.wpcf7-radio, .wpcf7-acceptance');
    if (group) {
      var inputs = group.querySelectorAll('input');
      var required = inputs[0].required;
      var ok = Array.prototype.some.call(inputs, function (i) { return i.checked; });
      var msg = (required && !ok) ? (group.classList.contains('wpcf7-acceptance') ? MSG.accept : MSG.radio) : '';
      return setError(wrap, group, msg);
    }
    var el = wrap.querySelector('input, textarea');
    var v = el.value.trim();
    var msg2 = '';
    if (el.required && !v) msg2 = MSG.required;
    else if (v && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) msg2 = MSG.email;
    else if (v && el.type === 'tel' && (v.replace(/\D/g, '').length < 8 || /[^\d\s+()-]/.test(v))) msg2 = MSG.tel;
    else if (v && (el.type === 'url' || el.getAttribute('inputmode') === 'url') && !/^(https?:\/\/)?[^\s.\/]+(\.[^\s.\/]+)*\.[a-z]{2,}(\/\S*)?$/i.test(v)) msg2 = MSG.url;
    return setError(wrap, el, msg2);
  }

  var wraps = Array.prototype.slice.call(form.querySelectorAll('.wpcf7-form-control-wrap'));

  // después del primer intento, cada campo se corrige en vivo
  form.addEventListener('input', function (e) {
    if (!tried) return;
    var w = wrapOf(e.target);
    if (w) check(w);
    if (output && !form.querySelector('.wpcf7-not-valid')) { output.hidden = true; output.textContent = ''; }
  });
  form.addEventListener('change', function (e) {
    if (!tried) return;
    var w = wrapOf(e.target);
    if (w) check(w);
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    tried = true;
    var bad = wraps.filter(function (w) { return !check(w); });

    if (bad.length) {
      if (output) { output.hidden = false; output.textContent = MSG.summary; }
      var first = bad[0].querySelector('input, textarea');
      var smoother = window.ScrollSmoother && window.ScrollSmoother.get && window.ScrollSmoother.get();
      if (smoother) smoother.scrollTo(bad[0].closest('.np-field') || bad[0], true, 'center center');
      if (first) first.focus({ preventScroll: !!smoother });
      return;
    }

    // Prototipo: no se envía a ningún servidor (en WordPress lo hace CF7)
    form.classList.add('is-sending');
    var url = form.getAttribute('action');
    setTimeout(function () { if (window.npGo) window.npGo(url); else window.location.href = url; }, 250);
  });
})();

/* =========================================================
   NOSOTROS · CABECERA: los cuadros de la grilla se encienden con el cursor
   (y algunos al azar, para que también tenga vida en el celular).
   Sigue a la grilla animada leyendo su desplazamiento real.
   ========================================================= */
(function () {
  'use strict';

  var head = document.querySelector('.np-page-head');
  var cv   = head && head.querySelector('.np-pixfield');
  if (!cv || !cv.getContext) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var ctx   = cv.getContext('2d');
  var grid  = head.querySelector('.np-hero__grid');
  var CELL  = 64;           // = background-size de .np-hero__grid
  var LOOP  = 6000;         // = duración de npGridMove
  var DECAY = 0.955;        // cuánto dura encendido (más cerca de 1 = más lento)
  var STOPS = [[248, 199, 81], [239, 91, 65], [246, 51, 239], [134, 9, 251]];   // ámbar → coral → magenta → violeta
  var cells = {};           // "col,fila" → { a, c }
  var w = 0, h = 0, dpr = 1, visible = true, raf = null;

  function size() {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    w = head.clientWidth; h = head.clientHeight;
    cv.width = Math.round(w * dpr); cv.height = Math.round(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }
  function offset() {
    var anim = grid && grid.getAnimations ? grid.getAnimations()[0] : null;
    var t = anim && anim.currentTime != null ? anim.currentTime : performance.now();
    return (t % LOOP) / LOOP * CELL;
  }
  function colorAt(x) {                       // color según la posición horizontal (degradado de la marca)
    var p = Math.max(0, Math.min(.999, x / w)) * (STOPS.length - 1);
    var i = Math.floor(p), f = p - i, a = STOPS[i], b = STOPS[i + 1];
    return [0, 1, 2].map(function (k) { return Math.round(a[k] + (b[k] - a[k]) * f); }).join(',');
  }
  function light(col, row, amount) {
    var key = col + ',' + row, c = cells[key];
    if (c) c.a = Math.max(c.a, amount);
    else cells[key] = { a: amount, c: colorAt(col * CELL + offset()) };
    start();
  }

  head.addEventListener('pointermove', function (e) {
    var r = head.getBoundingClientRect();
    var x = e.clientX - r.left, y = e.clientY - r.top;
    light(Math.floor((x - offset()) / CELL), Math.floor(y / CELL), 1);
  }, { passive: true });

  // chispazos al azar (mantiene viva la grilla sin cursor)
  setInterval(function () {
    if (!visible) return;
    var cols = Math.ceil(w / CELL), rows = Math.ceil(h / CELL);
    light(Math.floor(Math.random() * cols) - 1, Math.floor(Math.random() * rows), .55);
  }, 650);

  function draw() {
    raf = null;
    ctx.clearRect(0, 0, w, h);
    var off = offset(), any = false;
    for (var key in cells) {
      var c = cells[key];
      c.a *= DECAY;
      if (c.a < .02) { delete cells[key]; continue; }
      any = true;
      var p = key.split(','), x = p[0] * CELL + off, y = p[1] * CELL;
      ctx.fillStyle = 'rgba(' + c.c + ',' + (c.a * .38).toFixed(3) + ')';
      ctx.fillRect(x + 1, y + 1, CELL - 1, CELL - 1);
      ctx.fillStyle = 'rgba(' + c.c + ',' + Math.min(1, c.a * 1.2).toFixed(3) + ')';   // pixel al centro
      ctx.fillRect(x + CELL / 2 - 3, y + CELL / 2 - 3, 6, 6);
    }
    if (any && visible) start();
  }
  function start() { if (!raf && visible) raf = requestAnimationFrame(draw); }

  size();
  window.addEventListener('resize', size);
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en) { visible = en[0].isIntersecting; if (visible) start(); }).observe(head);
  }
})();

/* =========================================================
   NOSOTROS · TRATO DIRECTO: las rutas se dibujan al entrar
   ========================================================= */
(function () {
  'use strict';

  var map = document.querySelector('[data-direct]');
  if (!map) return;
  var direct = map.querySelector('.np-route--direct');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') {
    direct.classList.add('is-on');
    return;
  }

  var vertical = window.matchMedia('(max-width: 767px)').matches;
  var longItems = map.querySelectorAll('.np-route--long .np-route__path > li');
  var dNodes = direct.querySelectorAll('.np-node');
  var dLinks = direct.querySelectorAll('.np-link');

  // la ruta directa queda siempre visible: solo se dibujan sus líneas (nada "vacío" al llegar)
  gsap.set(longItems, { autoAlpha: 0, y: 8 });
  gsap.set(dLinks, vertical ? { scaleY: 0, transformOrigin: '50% 0' } : { scaleX: 0, transformOrigin: '0 50%' });

  var tl = gsap.timeline({
    paused: true,
    onComplete: function () { direct.classList.add('is-on'); }
  });
  // lo habitual: paso a paso · lo directo: al mismo tiempo, rápido
  tl.to(longItems, { autoAlpha: 1, y: 0, duration: .35, ease: 'power2.out', stagger: .06 }, 0);
  tl.to(dLinks, vertical ? { scaleY: 1, duration: .5, ease: 'power3.inOut', stagger: .15 } : { scaleX: 1, duration: .5, ease: 'power3.inOut', stagger: .15 }, .1);
  var notes = direct.querySelectorAll('.np-route__notes li');
  if (notes.length) {
    gsap.set(notes, { autoAlpha: 0, y: 12 });
    tl.to(notes, { autoAlpha: 1, y: 0, duration: .5, ease: 'power2.out', stagger: .1 }, .45);
  }

  ScrollTrigger.create({
    trigger: map,
    start: 'top 92%',
    once: true,
    onEnter: function () { tl.play(); }
  });
})();

/* =========================================================
   NOSOTROS · DESPUÉS DE PUBLICAR: pestañas + panel
   Avanza solo mientras se ve; se pausa con el cursor encima;
   clic o flechas del teclado para elegir.
   ========================================================= */
(function () {
  'use strict';

  var box = document.querySelector('[data-admin]');
  if (!box) return;
  var tabs = Array.prototype.slice.call(box.querySelectorAll('.np-admin__tab'));
  var panels = tabs.map(function (t) { return document.getElementById(t.getAttribute('aria-controls')); });
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var DUR = 5500;            // = --np-ad-dur
  var current = 0, timer = null, started = 0, left = DUR, inView = false, hover = false, manual = false;

  if (!reduce) box.classList.add('is-anim');

  function show(i, focus) {
    current = i;
    tabs.forEach(function (t, k) {
      var on = k === i;
      t.classList.toggle('is-active', on);
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.tabIndex = on ? 0 : -1;
      panels[k].hidden = !on;
      panels[k].classList.remove('is-active');
    });
    // reinicia las animaciones CSS de la pantalla y de la barra
    void panels[i].offsetWidth;
    panels[i].classList.add('is-active');
    var bar = tabs[i].querySelector('.np-admin__bar i');
    if (bar) { bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; }
    if (focus) tabs[i].focus();
    left = DUR;
    schedule();
  }

  function schedule() {
    clearTimeout(timer);
    var run = !reduce && !manual && inView && !hover;
    box.classList.toggle('is-auto', !reduce && !manual);
    box.classList.toggle('is-paused', !run);
    if (!run) return;
    started = performance.now();
    timer = setTimeout(function () { show((current + 1) % tabs.length); }, left);
  }
  function pause() {
    if (timer) { clearTimeout(timer); timer = null; left = Math.max(0, left - (performance.now() - started)); }
    box.classList.add('is-paused');
  }

  tabs.forEach(function (t, i) {
    t.addEventListener('click', function () { manual = true; show(i); });
    t.addEventListener('keydown', function (e) {
      var k = e.key, n = tabs.length, to = null;
      if (k === 'ArrowDown' || k === 'ArrowRight') to = (i + 1) % n;
      if (k === 'ArrowUp' || k === 'ArrowLeft') to = (i - 1 + n) % n;
      if (k === 'Home') to = 0;
      if (k === 'End') to = n - 1;
      if (to === null) return;
      e.preventDefault(); manual = true; show(to, true);
    });
  });

  var body = box.querySelector('.np-admin__body');
  body.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { hover = true; pause(); } });
  body.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { hover = false; schedule(); } });

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en) {
      var was = inView;
      inView = en[0].isIntersecting;
      if (inView && !was) show(current);       // al entrar, la pantalla se anima desde el principio
      else if (!inView) pause();
    }, { threshold: .35 }).observe(body);
  } else { inView = true; show(0); }
})();

/* =========================================================
   NOSOTROS · POR QUÉ EXISTE: la distancia entre "lo que haces" y
   "lo que muestra tu web" se acorta con el scroll (sección fija)
   ========================================================= */
(function () {
  'use strict';

  var sec = document.querySelector('.np-gap');
  if (!sec || typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var stage = sec.querySelector('.np-gap__stage');
  var track = sec.querySelector('.np-gap__track');
  var line  = sec.querySelector('.np-gap__line');
  var logo  = sec.querySelector('.np-gap__logo');
  var glow  = sec.querySelector('.np-gap__glow');
  var burst = sec.querySelector('.np-gap__burst');
  var dist  = sec.querySelector('.np-gap__dist');
  var wordB = sec.querySelector('.np-gap__word--b');
  var text  = sec.querySelector('.np-gap__text');
  var vertical = window.matchMedia('(max-width: 767px)').matches;
  var prop = vertical ? 'height' : 'width';
  var finalSize = parseFloat(getComputedStyle(line)[prop]) || 80;   // tamaño final (CSS), con espacio para el logo

  function far() {
    return vertical ? Math.round(window.innerHeight * .16) : Math.round(Math.min(window.innerWidth * .26, 380));
  }

  // Pixeles que salen del logo y quedan flotando alrededor de la frase
  var COLORS = ['#f8c751', '#ef5b41', '#f633ef', '#8609fb', '#8609fb', '#00093c'];
  var N = vertical ? 12 : 20, pixels = [];
  for (var k = 0; k < N; k++) {
    var el = document.createElement('i');
    // a los costados de las frases (no encima del texto) + unos pocos sobre/bajo el logo
    var side = k % 2 ? 1 : -1, near = !vertical && k >= N - 4;
    // móvil: en la fila del logo, a sus costados (las frases van arriba y abajo)
    var rx = vertical ? side * (.2 + Math.random() * .24)
           : near ? (Math.random() - .5) * .05 : side * (.37 + Math.random() * .1);
    var ry = vertical ? (Math.random() * 2 - 1) * 16
           : near ? (k % 2 ? -1 : 1) * (55 + Math.random() * 20) : (Math.random() * 2 - 1) * 105;
    el.style.setProperty('--s', (5 + Math.round(Math.random() * 11)) + 'px');
    el.style.setProperty('--c', COLORS[k % COLORS.length]);
    el.style.setProperty('--d', (3.5 + Math.random() * 3).toFixed(2) + 's');
    el.style.setProperty('--fy', (Math.random() > .5 ? '-' : '') + (6 + Math.round(Math.random() * 10)) + 'px');
    el.className = 'is-float';
    burst.appendChild(el);
    pixels.push({ el: el, ax: rx, ay: ry });
  }

  var tl = gsap.timeline({
    defaults: { ease: 'none' },
    scrollTrigger: {
      trigger: stage,
      start: 'top top',
      end: function () { return '+=' + Math.round(window.innerHeight * 1.3); },
      pin: true,
      scrub: true,
      invalidateOnRefresh: true,
      refreshPriority: 1          // antes que el pin del cierre (más abajo en la página)
    }
  });

  var from = {}; from[prop] = far;
  var to = { ease: 'power2.inOut', duration: .6 }; to[prop] = finalSize;
  tl.fromTo(line, from, to, 0);
  tl.fromTo(dist,  { autoAlpha: 1 }, { autoAlpha: 0, duration: .2 }, .38);
  tl.fromTo(wordB, { color: 'rgba(0, 9, 60, .22)' }, { color: 'rgba(0, 9, 60, 1)', duration: .45 }, .15);
  tl.fromTo(logo,  { scale: 0, rotation: -25 }, { scale: 1, rotation: 0, ease: 'back.out(2.2)', duration: .16 }, .58);
  tl.fromTo(glow,  { autoAlpha: 0 }, { autoAlpha: 1, duration: .25 }, .62);
  pixels.forEach(function (p, i) {
    tl.fromTo(p.el,
      { x: 0, y: 0, scale: 0, autoAlpha: 0 },
      { x: function () { return p.ax * track.clientWidth; }, y: p.ay, scale: 1, autoAlpha: 1, ease: 'power3.out', duration: .22 },
      .64 + i * .006);
  });
  tl.fromTo(text,  { autoAlpha: 0, y: 20 }, { autoAlpha: 1, y: 0, duration: .16 }, .84);
  tl.to({}, { duration: .1 });   // pausa final con todo visible
})();

/* =========================================================
   SERVICIOS · filas que entran (foto con leve zoom-out + pixeles)
   y banda "En todos los sitios" (filas en cascada)
   ========================================================= */
(function () {
  'use strict';
  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  gsap.utils.toArray('.np-offer__item').forEach(function (item) {
    var img  = item.querySelector('.np-offer__media img');
    var px   = item.querySelectorAll('.np-offer__px i');
    var body = item.querySelectorAll('.np-offer__n, .np-offer__title, .np-offer__lead, .np-offer__cols');
    var tl = gsap.timeline({ scrollTrigger: { trigger: item, start: 'top 78%', once: true } });
    tl.from(item.querySelector('.np-offer__media'), { opacity: 0, y: 40, duration: 1.1, ease: 'expo.out' }, 0)
      .from(img, { scale: 1.18, duration: 1.6, ease: 'expo.out' }, 0)
      .from(body, { opacity: 0, y: 30, duration: 1, ease: 'expo.out', stagger: .08 }, .12)
      .from(px, { scale: 0, duration: .5, ease: 'back.out(2.4)', stagger: .09 }, .5);
  });

  ['.np-offer__head > *', '.np-base__head > *'].forEach(function (sel) {
    var els = gsap.utils.toArray(sel);
    if (!els.length) return;
    gsap.from(els, { opacity: 0, y: 30, duration: 1.1, ease: 'expo.out', stagger: .08,
      scrollTrigger: { trigger: els[0], start: 'top 85%', once: true } });
  });

  var rows = gsap.utils.toArray('.np-base__row');
  if (rows.length) {
    gsap.from(rows, {
      opacity: 0, y: 30, duration: 1, ease: 'expo.out', stagger: .07,
      scrollTrigger: { trigger: '.np-base__list', start: 'top 80%', once: true },
      onComplete: function () {
        rows.forEach(function (r, i) { setTimeout(function () { r.classList.add('is-in'); setTimeout(function () { r.classList.remove('is-in'); }, 700); }, i * 120); });
      }
    });
  }
})();

/* =========================================================
   PROCESO · riel fijo con la etapa activa + pasos que entran
   ========================================================= */
(function () {
  'use strict';
  var steps = document.querySelectorAll('.np-step');
  if (!steps.length) return;
  var cur  = document.querySelector('.np-steps__cur');
  var map  = document.querySelectorAll('.np-steps__map li');

  function setStep(i) {
    if (cur) cur.textContent = (i < 9 ? '0' : '') + (i + 1);
    map.forEach(function (li, k) {
      li.classList.toggle('is-on', k === i);
      li.classList.toggle('is-done', k < i);
    });
  }

  if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  steps.forEach(function (step, i) {
    ScrollTrigger.create({
      trigger: step,
      start: 'top 55%',
      end: 'bottom 55%',
      onToggle: function (self) { if (self.isActive) setStep(i); }
    });
    if (reduce) return;
    gsap.from(step.querySelector('.np-step__media'), { opacity: 0, y: 50, duration: 1.2, ease: 'expo.out',
      scrollTrigger: { trigger: step, start: 'top 80%', once: true } });
    gsap.from(step.querySelector('.np-step__media img'), { scale: 1.15, duration: 1.6, ease: 'expo.out',
      scrollTrigger: { trigger: step, start: 'top 80%', once: true } });
    gsap.from(step.querySelectorAll('.np-step__n, .np-step__title, .np-step__lead, .np-step__cols'), {
      opacity: 0, y: 30, duration: 1, ease: 'expo.out', stagger: .08,
      scrollTrigger: { trigger: step, start: 'top 75%', once: true } });
  });

  if (reduce) return;
  var rail = document.querySelector('.np-steps__rail');
  var list = document.querySelector('.np-steps__list');
  ScrollTrigger.matchMedia({
    '(min-width: 1025px)': function () {
      ScrollTrigger.create({
        trigger: rail,
        start: 'top 22%',
        endTrigger: list,
        end: function () { return 'bottom ' + (window.innerHeight * 0.22 + rail.offsetHeight) + 'px'; },
        pin: true,
        pinSpacing: false,
        invalidateOnRefresh: true
      });
    }
  });

  var after = document.querySelectorAll('.np-next__n, .np-next__body > *, .np-next__px i');
  if (after.length) {
    gsap.from(after, { opacity: 0, y: 30, duration: 1, ease: 'expo.out', stagger: .07,
      scrollTrigger: { trigger: '.np-next', start: 'top 70%', once: true } });
  }
})();

/* =========================================================
   404 · "Atrapa los píxeles": 20 segundos, los grandes valen triple.
   Fondo: un "404" dibujado con la misma grilla.
   ========================================================= */
(function () {
  'use strict';
  var game = document.querySelector('[data-game]');
  if (!game) return;

  var cv      = game.querySelector('canvas');
  var ctx     = cv.getContext('2d');
  var board   = game.querySelector('.np-404__board');
  var overlay = game.querySelector('[data-overlay]');
  var msg     = game.querySelector('[data-msg]');
  var play    = game.querySelector('[data-play]');
  var elScore = game.querySelector('[data-score]');
  var elTime  = game.querySelector('[data-time]');
  var elBest  = game.querySelector('[data-best]');

  var GRAD = [['#f8c751', '#ef5b41'], ['#ef5b41', '#f633ef'], ['#f633ef', '#8609fb']];
  var DURATION = 20;
  var cols, rows, cell, W, H, dpr;
  var pixels = [], bursts = [], ghost = [];
  var score = 0, best = 0, running = false, endAt = 0, nextSpawn = 0, raf = 0, lastT = 0;

  try { best = parseInt(localStorage.getItem('np-404-best'), 10) || 0; } catch (e) {}
  elBest.textContent = best;

  /* "404" en una grilla de 3x5 por dígito */
  var FONT = { '4': ['101', '101', '111', '001', '001'], '0': ['111', '101', '101', '101', '111'] };

  function size() {
    var r = board.getBoundingClientRect();
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    W = r.width; H = r.height;
    cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    cols = W < 480 ? 9 : 13;
    cell = W / cols;
    rows = Math.max(7, Math.floor(H / cell));
    cell = Math.min(W / cols, H / rows);
    buildGhost();
    if (!running) draw(performance.now());
  }

  function buildGhost() {
    ghost = [];
    var w = 3 * 3 + 2, h = 5;
    var ox = Math.floor((cols - w) / 2), oy = Math.floor((rows - h) / 2);
    '404'.split('').forEach(function (ch, d) {
      FONT[ch].forEach(function (row, y) {
        row.split('').forEach(function (b, x) {
          if (b === '1') ghost.push([ox + d * 4 + x, oy + y]);
        });
      });
    });
  }

  function free(c, r) {
    for (var i = 0; i < pixels.length; i++) if (pixels[i].c === c && pixels[i].r === r) return false;
    return true;
  }

  function spawn(now) {
    var p = 1 - Math.max(0, (endAt - now) / 1000) / DURATION;   // 0 → 1 a lo largo del juego
    var big = Math.random() < .12;
    var c, r, tries = 0;
    do {
      c = Math.floor(Math.random() * (cols - (big ? 1 : 0)));
      r = Math.floor(Math.random() * (rows - (big ? 1 : 0)));
    } while (!free(c, r) && ++tries < 20);
    pixels.push({
      c: c, r: r, big: big, born: now,
      life: (big ? 900 : 1500) - p * 600,
      g: GRAD[Math.floor(Math.random() * GRAD.length)]
    });
    nextSpawn = now + (520 - p * 300) * (Math.random() * .6 + .7);
  }

  function rect(x, y, s, g, a) {
    var grd = ctx.createLinearGradient(x, y, x + s, y + s);
    grd.addColorStop(0, g[0]); grd.addColorStop(1, g[1]);
    ctx.globalAlpha = a;
    ctx.fillStyle = grd;
    ctx.fillRect(x, y, s, s);
    ctx.globalAlpha = 1;
  }

  function draw(now) {
    ctx.clearRect(0, 0, W, H);
    var gx = (W - cols * cell) / 2, gy = (H - rows * cell) / 2, pad = Math.max(3, cell * .12);

    /* grilla y "404" fantasma */
    ctx.strokeStyle = 'rgba(255,247,238,.06)';
    ctx.lineWidth = 1;
    for (var c = 0; c <= cols; c++) { ctx.beginPath(); ctx.moveTo(gx + c * cell + .5, gy); ctx.lineTo(gx + c * cell + .5, gy + rows * cell); ctx.stroke(); }
    for (var r = 0; r <= rows; r++) { ctx.beginPath(); ctx.moveTo(gx, gy + r * cell + .5); ctx.lineTo(gx + cols * cell, gy + r * cell + .5); ctx.stroke(); }
    ctx.fillStyle = 'rgba(255,247,238,.07)';
    ghost.forEach(function (q) { ctx.fillRect(gx + q[0] * cell + pad, gy + q[1] * cell + pad, cell - pad * 2, cell - pad * 2); });

    /* pixeles vivos: entran, se sostienen y se apagan */
    pixels.forEach(function (p) {
      var t = (now - p.born) / p.life;
      var span = p.big ? 2 : 1;
      var s = cell * span - pad * 2;
      var k = t < .15 ? t / .15 : (t > .8 ? Math.max(0, (1 - t) / .2) : 1);
      var size = s * (.4 + .6 * Math.min(1, k * 1.2));
      var x = gx + p.c * cell + pad + (s - size) / 2, y = gy + p.r * cell + pad + (s - size) / 2;
      rect(x, y, size, p.g, k);
    });

    /* destellos al atrapar */
    bursts.forEach(function (b) {
      var t = (now - b.born) / 500;
      b.parts.forEach(function (q) {
        rect(b.x + q[0] * t * cell * .9 - 3, b.y + q[1] * t * cell * .9 - 3, 6 * (1 - t), b.g, 1 - t);
      });
      ctx.globalAlpha = 1 - t;
      ctx.fillStyle = '#fff7ee';
      ctx.font = '600 ' + Math.round(cell * .38) + 'px "Zalando Sans", sans-serif';
      ctx.textAlign = 'center';
      ctx.fillText('+' + b.pts, b.x, b.y - t * cell * .6);
      ctx.globalAlpha = 1;
    });
  }

  function loop(now) {
    var dt = now - lastT; lastT = now;
    if (running) {
      var left = Math.max(0, Math.ceil((endAt - now) / 1000));
      elTime.textContent = left;
      if (now >= nextSpawn) spawn(now);
      if (now >= endAt) return finish();
    }
    pixels = pixels.filter(function (p) { return now - p.born < p.life; });
    bursts = bursts.filter(function (b) { return now - b.born < 500; });
    draw(now);
    raf = requestAnimationFrame(loop);
  }

  function start() {
    score = 0; pixels = []; bursts = [];
    elScore.textContent = '0';
    var now = performance.now();
    endAt = now + DURATION * 1000; nextSpawn = now + 300; lastT = now;
    running = true;
    overlay.classList.add('is-hidden');
    cancelAnimationFrame(raf);
    raf = requestAnimationFrame(loop);
  }

  function finish() {
    running = false;
    cancelAnimationFrame(raf);
    pixels = [];
    elTime.textContent = '0';
    var record = score > best;
    if (record) { best = score; elBest.textContent = best; try { localStorage.setItem('np-404-best', best); } catch (e) {} }
    var px = score === 1 ? '1 píxel' : score + ' píxeles';
    var text;
    if (score === 0) text = 'No atrapaste ninguno. Esta vez los píxeles fueron más rápidos.';
    else if (score < 12) text = px + '. Vas calentando la mano.';
    else if (score < 25) text = px + '. ¡Buen pulso!';
    else if (score < 40) text = px + '. ¡Tienes ojo de diseñador!';
    else text = px + '. ¡Nadie atrapa píxeles como tú!';
    msg.textContent = text;
    if (record && score > 0) {
      var rec = document.createElement('span');
      rec.className = 'np-404__rec';
      rec.textContent = 'Nuevo récord';
      msg.insertBefore(rec, msg.firstChild);
    }
    play.textContent = 'Jugar otra vez';
    overlay.classList.remove('is-hidden');
    draw(performance.now());
  }

  function hit(e) {
    if (!running) return;
    var r = cv.getBoundingClientRect();
    var x = e.clientX - r.left, y = e.clientY - r.top;
    var gx = (W - cols * cell) / 2, gy = (H - rows * cell) / 2;
    var now = performance.now();
    for (var i = pixels.length - 1; i >= 0; i--) {
      var p = pixels[i], span = p.big ? 2 : 1;
      var px0 = gx + p.c * cell, py0 = gy + p.r * cell;
      var slop = cell * .15;   // un poco de margen: en el celular el dedo es grande
      if (x >= px0 - slop && x <= px0 + cell * span + slop && y >= py0 - slop && y <= py0 + cell * span + slop) {
        var pts = p.big ? 3 : 1;
        score += pts;
        elScore.textContent = score;
        bursts.push({
          x: px0 + cell * span / 2, y: py0 + cell * span / 2, born: now, g: p.g, pts: pts,
          parts: [[-1, -1], [1, -1], [-1, 1], [1, 1], [0, -1.3], [1.3, 0], [0, 1.3], [-1.3, 0]]
        });
        pixels.splice(i, 1);
        return;
      }
    }
  }

  cv.addEventListener('pointerdown', hit);
  play.addEventListener('click', start);
  window.addEventListener('resize', size);
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(size);
  size();
})();
