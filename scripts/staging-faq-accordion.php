<!-- ══════════════════════════════════════════════════════════════════
  BICE COMPONENT 08 — FAQ ACCORDION  v2.1 (animated +/- toggle buttons;
  cache/defer-safe init — delegated clicks + DOMContentLoaded-safe arming
  + watchdog, survives LiteSpeed JS optimization and stale/re-rendered DOM)
  Circular glass chip per question: flips 180° and morphs plus → minus,
  answer fades + slides open (grid-row animation, single-open, ARIA-wired).
  Paste into an Elementor "HTML" widget.
  ✏️ EDIT: questions + answers, contact email.
═════════════════════════════════════════════════════════════════ -->
<style>
.bz-faq{position:relative;background:#0a0a0a;padding:100px 24px;font-family:'Inter',sans-serif;color:#fff}
.bz-faq *,.bz-faq *::before,.bz-faq *::after{box-sizing:border-box}
.bz-faq__inner{max-width:1240px;margin:0 auto;display:grid;grid-template-columns:.85fr 1.15fr;gap:64px;align-items:start}
.bz-faq__head h2{font-family:'Sora',sans-serif;font-weight:800;font-size:clamp(2rem,3.2vw,2.7rem);letter-spacing:-.02em;line-height:1.14;color:#fff;margin:0 0 16px}
.bz-faq__head p{color:#8b8b93;font-size:1rem;line-height:1.7;margin:0 0 28px;max-width:26rem}
.bz-faq__contact{display:inline-flex;align-items:center;gap:10px;font-size:.9rem;color:#d8d8de;text-decoration:none;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.14);border-radius:999px;padding:12px 20px;transition:background .25s,border-color .25s}
.bz-faq__contact:hover{background:rgba(200,16,46,.15);border-color:rgba(200,16,46,.5)}
.bz-faq__contact svg{color:#ff5a6e}
.bz-faq__list{display:flex;flex-direction:column;gap:14px;min-width:0}
.bz-faq__item{position:relative;background:#101016;border:1px solid rgba(255,255,255,.08);border-radius:16px;overflow:hidden;transition:border-color .3s ease,box-shadow .35s ease}
.bz-faq__item::before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(200,16,46,.1),rgba(200,16,46,.03) 55%,rgba(200,16,46,0));opacity:0;transition:opacity .35s ease;pointer-events:none}
.bz-faq__item.bz-open{border-color:rgba(200,16,46,.5);box-shadow:0 18px 44px -22px rgba(200,16,46,.55)}
.bz-faq__item.bz-open::before{opacity:1}
.bz-faq.bz-armed .bz-faq__item{opacity:0;translate:0 20px}
.bz-faq.bz-in .bz-faq__item{opacity:1;translate:0 0;transition:opacity .7s cubic-bezier(.22,1,.36,1) calc(var(--d,0)*90ms),translate .7s cubic-bezier(.22,1,.36,1) calc(var(--d,0)*90ms),border-color .3s ease,box-shadow .35s ease}
.bz-faq.bz-in .bz-faq__item:hover{transition-delay:0ms}
.bz-faq__item.bz-open:hover{transition-delay:0ms}
.bz-faq__q{width:100%;display:flex;align-items:center;justify-content:space-between;gap:18px;background:none;border:0;cursor:pointer;text-align:left;font-family:'Sora',sans-serif;font-weight:600;font-size:1.02rem;color:#fff;padding:20px 20px 20px 24px;position:relative}
.bz-faq__q:focus-visible{outline:2px solid #c8102e;outline-offset:-2px;border-radius:16px}
.bz-faq__qtxt{transition:color .3s ease}
.bz-faq__item.bz-open .bz-faq__qtxt{color:#ff5a6e}
@supports ((-webkit-background-clip:text) or (background-clip:text)){
  .bz-faq__item.bz-open .bz-faq__qtxt{background:linear-gradient(92deg,#ff5a6e,#ff2d55);-webkit-background-clip:text;background-clip:text;color:transparent}
}
/* ── the +/- button chip ─────────────────────────────────────── */
.bz-faq__toggle{position:relative;width:40px;height:40px;flex:none;display:flex;align-items:center;justify-content:center;border-radius:999px;background:rgba(255,255,255,.045);border:1px solid rgba(255,255,255,.13);box-shadow:inset 0 1px 0 rgba(255,255,255,.06);transition:transform .5s cubic-bezier(.22,1,.36,1),background .3s ease,border-color .3s ease,box-shadow .3s ease;will-change:transform}
.bz-faq__icon{position:relative;width:14px;height:14px;display:block}
.bz-faq__icon::before,.bz-faq__icon::after{content:"";position:absolute;left:50%;top:50%;background:#ff5a6e;border-radius:2px;transition:transform .5s cubic-bezier(.22,1,.36,1),background .3s ease}
.bz-faq__icon::before{width:14px;height:2.4px;transform:translate(-50%,-50%)}
.bz-faq__icon::after{width:2.4px;height:14px;transform:translate(-50%,-50%)}
.bz-faq__q:hover .bz-faq__toggle{background:rgba(200,16,46,.16);border-color:rgba(200,16,46,.55);transform:scale(1.07)}
.bz-faq__q:active .bz-faq__toggle{transform:scale(.93)}
.bz-faq__item.bz-open .bz-faq__toggle{background:linear-gradient(135deg,#c8102e,#ff2d55);border-color:rgba(255,255,255,.28);box-shadow:0 8px 22px -8px rgba(200,16,46,.65),inset 0 1px 0 rgba(255,255,255,.28);transform:rotate(180deg)}
.bz-faq__item.bz-open .bz-faq__q:hover .bz-faq__toggle{transform:rotate(180deg) scale(1.07)}
.bz-faq__item.bz-open .bz-faq__q:active .bz-faq__toggle{transform:rotate(180deg) scale(.95)}
.bz-faq__item.bz-open .bz-faq__icon::before,.bz-faq__item.bz-open .bz-faq__icon::after{background:#fff}
.bz-faq__item.bz-open .bz-faq__icon::after{transform:translate(-50%,-50%) rotate(90deg)}
/* ── answer reveal: height + fade + slide ────────────────────── */
.bz-faq__a{display:grid;grid-template-rows:0fr;transition:grid-template-rows .45s cubic-bezier(.22,1,.36,1)}
.bz-faq__item.bz-open .bz-faq__a{grid-template-rows:1fr}
.bz-faq__a>div{overflow:hidden}
.bz-faq__a p{margin:0;padding:0 24px 22px;font-size:.94rem;line-height:1.75;color:#a1a1aa;opacity:0;translate:0 -8px;transition:opacity .28s ease,translate .28s ease}
.bz-faq__item.bz-open .bz-faq__a p{opacity:1;translate:0 0;transition:opacity .4s ease .12s,translate .4s ease .12s}
@media (max-width:900px){.bz-faq__inner{grid-template-columns:1fr;gap:40px}}
@media (max-width:640px){.bz-faq{padding:80px 18px}.bz-faq__q{font-size:.96rem;padding:17px 14px 17px 18px;gap:14px}.bz-faq__toggle{width:36px;height:36px}.bz-faq__a p{padding:0 18px 18px}}
@media (prefers-reduced-motion:reduce){.bz-faq__item{opacity:1;translate:0 0;transition:none}.bz-faq__item::before{transition:none}.bz-faq__a{transition:none}.bz-faq__toggle,.bz-faq__icon::before,.bz-faq__icon::after,.bz-faq__a p{transition:none}}
</style>

<section class="bz-faq">
  <div class="bz-faq__inner">
    <div class="bz-faq__head">
      <span class="bz-eyebrow" style="font-size:.74rem;font-weight:700;letter-spacing:.2em;color:#ff5a6e;text-transform:uppercase;display:inline-block;margin:0 0 14px">FAQ</span>
      <h2>Answers, before you even ask</h2>
      <p>Everything about enrolling, payments, certificates and refunds — in plain language.</p>
      <!-- ✏️ EDIT: contact email -->
      <a class="bz-faq__contact" href="mailto:hello@bicelearning.com">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
        hello@bicelearning.com
      </a>
    </div>

    <div class="bz-faq__list">
      <!-- ✏️ EDIT: Q&A items -->
      <div class="bz-faq__item" style="--d:0">
        <button class="bz-faq__q" type="button" id="bz-faq-q1" aria-expanded="false" aria-controls="bz-faq-a1">How do I enrol in a course?<span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
        <div class="bz-faq__a" id="bz-faq-a1" role="region" aria-labelledby="bz-faq-q1"><div><p>Create your free account, open the course page and complete checkout. Payments are processed securely through Cashfree, and your enrolment unlocks instantly — no waiting, no manual approval.</p></div></div>
      </div>

      <div class="bz-faq__item" style="--d:1">
        <button class="bz-faq__q" type="button" id="bz-faq-q2" aria-expanded="false" aria-controls="bz-faq-a2">Is there a free way to start?<span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
        <div class="bz-faq__a" id="bz-faq-a2" role="region" aria-labelledby="bz-faq-q2"><div><p>Yes — Power BI Foundations is completely free, no card required. It's the perfect on-ramp before you commit to a paid track, and it counts toward your BICE certificate progress.</p></div></div>
      </div>

      <div class="bz-faq__item" style="--d:2">
        <button class="bz-faq__q" type="button" id="bz-faq-q3" aria-expanded="false" aria-controls="bz-faq-a3">Are the certificates actually verified?<span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
        <div class="bz-faq__a" id="bz-faq-a3" role="region" aria-labelledby="bz-faq-q3"><div><p>Every BICE certificate carries a unique verifiable ID. Recruiters can confirm your credential in one click — the certificate page shows your name, course, capstone score and issue date.</p></div></div>
      </div>

      <div class="bz-faq__item" style="--d:3">
        <button class="bz-faq__q" type="button" id="bz-faq-q4" aria-expanded="false" aria-controls="bz-faq-a4">What if a course isn't right for me?<span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
        <div class="bz-faq__a" id="bz-faq-a4" role="region" aria-labelledby="bz-faq-q4"><div><p>Paid courses come with a 7-day refund window. If the course isn't what you expected, reach out within seven days of purchase and we'll return the full amount — no questions, no friction.</p></div></div>
      </div>

      <div class="bz-faq__item" style="--d:4">
        <button class="bz-faq__q" type="button" id="bz-faq-q5" aria-expanded="false" aria-controls="bz-faq-a5">Do I need prior experience?<span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
        <div class="bz-faq__a" id="bz-faq-a5" role="region" aria-labelledby="bz-faq-q5"><div><p>Each course is labelled Beginner → Pro with its prerequisites listed on the landing page. If you can use a browser and a spreadsheet, you can start — the fundamentals modules bring everyone to the same level.</p></div></div>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* v2.1 — clicks use ONE delegated document listener, so the accordion
     keeps working no matter when this script runs (cache plugins that
     defer/combine JS, late DOM, or re-rendered markup). */
  if (!document.bzFaqWired) {
    document.bzFaqWired = true;
    document.addEventListener('click', function (e) {
      var el = e.target;
      if (!el || !el.closest) return;
      var btn = el.closest('.bz-faq__q');
      var item = el.closest('.bz-faq__item');
      var root = el.closest('.bz-faq');
      if (!btn || !item || !root) return;
      var items = root.querySelectorAll('.bz-faq__item');
      var isOpen = item.classList.contains('bz-open');
      items.forEach(function (other) {
        other.classList.remove('bz-open');
        var b = other.querySelector('.bz-faq__q');
        if (b) b.setAttribute('aria-expanded', 'false');
      });
      if (!isOpen) {
        item.classList.add('bz-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  }

  /* Entrance: arm → reveal on scroll (IntersectionObserver), initialized
     DOM-ready-safe with a watchdog so items can never stay invisible if
     the observer is delayed, blocked, or unavailable. */
  function bzFaqInit(root) {
    if (root.dataset.bzInit) return;
    root.dataset.bzInit = '1';
    if (reduce) { root.classList.add('bz-in'); return; }
    root.classList.add('bz-armed');
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { root.classList.add('bz-in'); io.disconnect(); }
        });
      }, { threshold: 0.1 });
      io.observe(root);
    } else {
      root.classList.add('bz-in');
    }
    var ticks = 0;
    var guard = setInterval(function () {
      if (root.classList.contains('bz-in') || ++ticks > 75) { clearInterval(guard); return; }
      var r = root.getBoundingClientRect();
      if (r.top < window.innerHeight && r.bottom > 0) {
        root.classList.add('bz-in');
        clearInterval(guard);
      }
    }, 800);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.bz-faq').forEach(bzFaqInit);
    });
  } else {
    document.querySelectorAll('.bz-faq').forEach(bzFaqInit);
  }
})();
</script>
