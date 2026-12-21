<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
mbh_send_security_headers(false);
if (!headers_sent()) {
    header('X-MBH-Public-Cacheable: 1');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community Charter &amp; Free-Forever Guarantee — Mzito Business Hub</title>
<?= mbh_head_meta_tags('Community Charter & Free-Forever Guarantee — Mzito Business Hub', 'Businesses owned by BCom Entrepreneurship students affiliated with the Mzito Case Study.', '/charter.php') ?>
  <link rel="stylesheet" href="/assets/css/app.css?v=<?= urlencode(mbh_app_version()) ?>">
</head>
<body>
  <header class="site-header">
    <div class="header-inner">
      <a href="/" class="brand-group">
        <div class="brand-crest" aria-hidden="true">MBH</div>
        <div>
          <h1 class="brand-title">Mzito Business Hub</h1>
          <p class="brand-subtitle">Community Charter &amp; Free-Forever Core Guarantee</p>
        </div>
      </a>
      <nav class="header-actions" aria-label="Charter Navigation">
        <a href="/" class="btn btn-outline-light">&larr; Back to Directory</a>
        <a href="/privacy.php" class="btn btn-outline-light">🔒 Privacy Notice</a>
        <a href="/submit.php" class="btn btn-gold">+ List Your Business</a>
      </nav>
    </div>
  </header>

  <main style="max-width:920px;margin:2rem auto;padding:0 1.25rem;">
    <article data-testid="community-charter-article" style="background:#fff;border:1px solid #E5E7EB;border-radius:14px;padding:2rem;box-shadow:0 2px 10px rgba(0,0,0,0.04);line-height:1.6;">
      <div style="display:inline-flex;align-items:center;gap:0.4rem;background:#ECFDF3;color:#055A2D;border:1px solid #86EFAC;border-radius:999px;padding:0.22rem 0.75rem;font-size:0.76rem;font-weight:800;margin-bottom:0.75rem;">
        📜 Community Charter &bull; Keep the Front Door 100% Free
      </div>
      <h2 style="margin:0 0 0.55rem 0;color:#067A3D;font-size:1.45rem;">Our Promise to Every Mzito Student Founder &amp; Visitor</h2>
      <p style="margin:0 0 1.35rem 0;color:#374151;font-size:0.95rem;">
        <strong>Mzito Business Hub</strong> showcases <strong>businesses owned by BCom Entrepreneurship students affiliated with the Mzito Case Study</strong> so peers, mentors, and clients can discover, trust, and support student-built ventures without paywalls at the door. Here are the four clear commitments governing listings, bookings, optional tools, and verification integrity:
      </p>

<?= mbh_render_community_charter_clauses() ?>

      <hr style="border:none;border-top:1px solid #E5E7EB;margin:1.75rem 0;">

      <section id="mzito-case-study" data-testid="mzito-case-study-section" style="background:#F8FAF9;border:1px solid #D1FAE5;border-left:5px solid #067A3D;border-radius:12px;padding:1.35rem 1.45rem;margin-bottom:1.75rem;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:0.45rem;margin-bottom:0.6rem;">
          <span style="display:inline-flex;align-items:center;background:#111111;color:#FFFFFF;border-radius:999px;padding:0.18rem 0.7rem;font-size:0.72rem;font-weight:800;letter-spacing:0.04em;text-transform:uppercase;">Mzito Case Study</span>
          <span style="display:inline-flex;align-items:center;background:#ECFDF3;color:#055A2D;border:1px solid #86EFAC;border-radius:999px;padding:0.18rem 0.65rem;font-size:0.72rem;font-weight:700;">17 SDGs</span>
          <span style="display:inline-flex;align-items:center;background:#EFF6FF;color:#04548F;border:1px solid #93C5FD;border-radius:999px;padding:0.18rem 0.65rem;font-size:0.72rem;font-weight:700;">Creating Shared Value (CSV)</span>
          <span style="display:inline-flex;align-items:center;background:#FEF2F2;color:#B50E10;border:1px solid #FECACA;border-radius:999px;padding:0.18rem 0.65rem;font-size:0.72rem;font-weight:700;">Supply Chain &amp; SME Network</span>
        </div>
        <h3 style="margin:0 0 0.55rem 0;color:#111827;font-size:1.18rem;">About the Mzito Case Study: JM&rsquo;s SME &amp; JW&rsquo;s Company on a Global Sustainability Journey</h3>
        <p style="margin:0 0 0.75rem 0;color:#374151;font-size:0.9rem;">
          The directory takes its name and spirit from the EnAdin case study <em>&ldquo;JM&rsquo;s SME and JW&rsquo;s company embark on a global Sustainability journey with Mzito.&rdquo;</em> In the case, <strong>Mzito</strong> is a blue-chip firm with a continental footprint and global legacy that has made <strong>Sustainability</strong> a pillar of strategic growth &mdash; anchored in the <strong>17 Sustainable Development Goals (SDGs)</strong> and the purpose-driven approach of <strong>Creating Shared Value (CSV)</strong>.
        </p>
        <p style="margin:0 0 0.75rem 0;color:#374151;font-size:0.9rem;">
          Working through its CEO and dedicated Sustainability Manager, Mzito cascades sustainability commitments across its entire supply chain and SME network via new corporate policies and a structured capacity-building programme. Two key Mzito suppliers step into this transformation: <strong>John M. (JM)</strong>, Founder and Managing Director of a thriving service SME aiming to expand into continental markets, and <strong>Jane W. (JW)</strong>, a Senior Manager leading a 10-person team at a product supplier aiming to pioneer global innovation.
        </p>
        <p style="margin:0;color:#374151;font-size:0.9rem;">
          Tasked as consultants guiding JM&rsquo;s SME and JW&rsquo;s company toward policy compliance, capacity building, and entry into an elite continental and global Sustainability network, BCom Entrepreneurship students bring those same principles of responsible enterprise, shared value, and supply-chain readiness into the real-world student ventures featured here on <strong>Mzito Business Hub</strong>.
        </p>
      </section>

      <h3 style="margin:0 0 0.85rem 0;color:#067A3D;font-size:1.12rem;">Founder Frequently Asked Questions</h3>
      <div style="display:grid;gap:0.9rem;">
        <div style="background:#FAF8F5;border:1px solid #E5E7EB;border-radius:10px;padding:0.95rem 1.1rem;">
          <strong style="color:#111827;display:block;margin-bottom:0.25rem;">Will my free listing ever be placed behind a paywall later?</strong>
          <span style="font-size:0.88rem;color:#374151;">No. Standard verified alumni listings &mdash; including your Primary + Secondary specialties, up to 10 photos, live map pin, road directions, and direct Call / WhatsApp / Email / Website / Booking links &mdash; remain 100% free forever.</span>
        </div>
        <div style="background:#FAF8F5;border:1px solid #E5E7EB;border-radius:10px;padding:0.95rem 1.1rem;">
          <strong style="color:#111827;display:block;margin-bottom:0.25rem;">Do you charge a fee or commission when someone books an appointment or exports my firm on a B2B shortlist?</strong>
          <span style="font-size:0.88rem;color:#374151;">Never on direct bookings or self-served leads. Whether a client opens your external scheduler (Calendly, Cal.com, Google) or sends a built-in WhatsApp/Email slot request, 100% of that relationship is directly between you and your client with zero platform fee.</span>
        </div>
        <div style="background:#FAF8F5;border:1px solid #E5E7EB;border-radius:10px;padding:0.95rem 1.1rem;">
          <strong style="color:#111827;display:block;margin-bottom:0.25rem;">Can a corporate sponsor or Pro upgrade override organic search or alumni verification?</strong>
          <span style="font-size:0.88rem;color:#374151;">No. Every venture undergoes the exact same one-time BCom Entrepreneurship / Mzito Case Study verification. Outside companies can never buy a student founder listing; any partner spotlight is clearly badged and capped so organic discovery stays fair.</span>
        </div>
      </div>

      <div style="margin-top:1.5rem;display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
        <a href="/submit.php" class="btn btn-crimson">+ List Your Business (100% Free)</a>
        <a href="/" class="btn btn-outline">Browse Verified Directory</a>
        <a href="/privacy.php" class="btn btn-outline">Read Full Privacy Notice</a>
      </div>
    </article>
  </main>
  <script src="/assets/js/consent-metrics.js?v=<?= urlencode(mbh_app_version()) ?>"></script>
</body>
</html>
