<?php
/**
 * Template Name: BICE FAQ
 * Dedicated template for the FAQ page: dark glass card + the animated
 * accordion component (v2.1 — +/- chips, single-open, delegated clicks,
 * never-invisible watchdog). Force-applied to /faq and /faqs pages by
 * inc/content-pages.php, so the page's legacy DB markup is intentionally
 * not rendered — zero manual step, the accordion always works.
 *
 * @package bice-lms
 */

get_header();
while ( have_posts() ) :
	the_post();
	bice_bz_page_hero( array(
		'crumb'   => array(
			array( get_bloginfo( 'name' ), home_url( '/' ) ),
			array( __( 'FAQ', 'bice-lms' ), '' ),
		),
		'eyebrow' => __( 'FAQ', 'bice-lms' ),
		'title'   => bice_bz_grad_last_word( __( 'Your questions, answered', 'bice-lms' ) ),
		'sub'     => __( 'Payments, certificates, refunds, team training — the short version.', 'bice-lms' ),
	) );
	?>
	<section class="bzpg">
		<div class="bzpg__wrap">
			<div class="bzpg__card" data-bzr style="--d:1">
<!-- BZ-FAQ-COMPONENT-START -->
<style>
.bz-faq{position:relative;font-family:'Inter',sans-serif;color:#fff}
.bz-faq *,.bz-faq *::before,.bz-faq *::after{box-sizing:border-box}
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
.bz-faq__a{display:grid;grid-template-rows:0fr;transition:grid-template-rows .45s cubic-bezier(.22,1,.36,1)}
.bz-faq__item.bz-open .bz-faq__a{grid-template-rows:1fr}
.bz-faq__a>div{overflow:hidden}
.bz-faq__a p{margin:0;padding:0 24px 22px;font-size:.94rem;line-height:1.75;color:#a1a1aa;opacity:0;translate:0 -8px;transition:opacity .28s ease,translate .28s ease}
.bz-faq__item.bz-open .bz-faq__a p{opacity:1;translate:0 0;transition:opacity .4s ease .12s,translate .4s ease .12s}
.bz-faq--page{background:transparent;padding:0}
.bz-faq__contact{display:inline-flex;align-items:center;gap:10px;font-size:.9rem;color:#d8d8de;text-decoration:none;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.14);border-radius:999px;padding:12px 20px;transition:background .25s,border-color .25s;margin-top:26px}
.bz-faq__contact:hover{background:rgba(200,16,46,.15);border-color:rgba(200,16,46,.5)}
.bz-faq__contact svg{color:#ff5a6e}
@media (max-width:640px){.bz-faq__q{font-size:.96rem;padding:17px 14px 17px 18px;gap:14px}.bz-faq__toggle{width:36px;height:36px}.bz-faq__a p{padding:0 18px 18px}}
@media (prefers-reduced-motion:reduce){.bz-faq__item{opacity:1;translate:0 0;transition:none}.bz-faq__item::before{transition:none}.bz-faq__a{transition:none}.bz-faq__toggle,.bz-faq__icon::before,.bz-faq__icon::after,.bz-faq__a p{transition:none}}
</style>

<section class="bz-faq bz-faq--page">
  <div class="bz-faq__list">
    <div class="bz-faq__item" style="--d:0">
      <button class="bz-faq__q" type="button" id="bz-pfaq-q1" aria-expanded="false" aria-controls="bz-pfaq-a1"><span class="bz-faq__qtxt">How long do I have access to a course?</span><span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
      <div class="bz-faq__a" id="bz-pfaq-a1" role="region" aria-labelledby="bz-pfaq-q1"><div><p>Forever. Once you enrol, the course stays in your dashboard with lifetime access, including future updates to the same course.</p></div></div>
    </div>

    <div class="bz-faq__item" style="--d:1">
      <button class="bz-faq__q" type="button" id="bz-pfaq-q2" aria-expanded="false" aria-controls="bz-pfaq-a2"><span class="bz-faq__qtxt">Which payment methods do you accept?</span><span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
      <div class="bz-faq__a" id="bz-pfaq-a2" role="region" aria-labelledby="bz-pfaq-q2"><div><p>UPI, debit cards, credit cards and net banking through Cashfree Payments. All prices are in INR, and your payment details never touch our servers.</p></div></div>
    </div>

    <div class="bz-faq__item" style="--d:2">
      <button class="bz-faq__q" type="button" id="bz-pfaq-q3" aria-expanded="false" aria-controls="bz-pfaq-a3"><span class="bz-faq__qtxt">Do I get a certificate?</span><span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
      <div class="bz-faq__a" id="bz-pfaq-a3" role="region" aria-labelledby="bz-pfaq-q3"><div><p>Yes. Complete all lessons and pass the module quizzes to receive a BICE certificate with a public verification link you can share on LinkedIn.</p></div></div>
    </div>

    <div class="bz-faq__item" style="--d:3">
      <button class="bz-faq__q" type="button" id="bz-pfaq-q4" aria-expanded="false" aria-controls="bz-pfaq-a4"><span class="bz-faq__qtxt">Can I download the videos?</span><span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
      <div class="bz-faq__a" id="bz-pfaq-a4" role="region" aria-labelledby="bz-pfaq-q4"><div><p>Videos stream securely inside your learning dashboard and cannot be downloaded — this protects our instructors' work. Notes, practice files and cheat sheets are fully downloadable.</p></div></div>
    </div>

    <div class="bz-faq__item" style="--d:4">
      <button class="bz-faq__q" type="button" id="bz-pfaq-q5" aria-expanded="false" aria-controls="bz-pfaq-a5"><span class="bz-faq__qtxt">What if the course is not right for me?</span><span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
      <div class="bz-faq__a" id="bz-pfaq-a5" role="region" aria-labelledby="bz-pfaq-q5"><div><p>Request a refund within 7 days if you have completed under 30% of lessons. Email us and we process it back through the same gateway — no questions, no friction.</p></div></div>
    </div>

    <div class="bz-faq__item" style="--d:5">
      <button class="bz-faq__q" type="button" id="bz-pfaq-q6" aria-expanded="false" aria-controls="bz-pfaq-a6"><span class="bz-faq__qtxt">I need training for my team. Do you offer that?</span><span class="bz-faq__toggle" aria-hidden="true"><span class="bz-faq__icon"></span></span></button>
      <div class="bz-faq__a" id="bz-pfaq-a6" role="region" aria-labelledby="bz-pfaq-q6"><div><p>Yes — write to hello@bicelearning.com with your team size and requirements and we will put together corporate pricing.</p></div></div>
    </div>
  </div>

  <!-- ✏️ EDIT: contact email -->
  <a class="bz-faq__contact" href="mailto:hello@bicelearning.com">
    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
    Still stuck? Write to us — hello@bicelearning.com
  </a>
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
<!-- BZ-FAQ-COMPONENT-END -->
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
