<?php
/**
 * SPRPTA Smart Correspondence — public home page
 *
 * Previously this file only redirected to the login page or a dashboard.
 * It is now the landing page of the system. Signed-in users are not
 * redirected away: the header and hero buttons simply point them to their
 * own workspace (staff dashboard or customer portal).
 */
require_once 'config.php';
require_once 'functions.php';

$me = user();

// Where the primary call-to-action should lead, and how it is labelled.
if (!$me) {
    $cta_href  = 'login.php';
    $cta_si    = 'පිවිසෙන්න';
    $cta_en    = 'Sign in';
} elseif ($me['role'] === 'customer') {
    $cta_href  = 'customer_dashboard.php';
    $cta_si    = 'මගේ ලිපි හුවමාරු';
    $cta_en    = 'My correspondence';
} elseif ($me['role'] === 'sender') {
    $cta_href  = 'sender_dashboards.php';
    $cta_si    = 'යවන්නාගේ දළ පුවරුව';
    $cta_en    = 'Open ' . ($me['sender_position'] ?? 'Sender') . ' Dashboard';
} else {
    $cta_href  = 'dashboard.php';
    $cta_si    = 'කාර්ය ප්‍රදේශය විවෘත කරන්න';
    $cta_en    = 'Open workspace';
}

/**
 * The second argument is the English text shown by the interface.
 */
function hp(string $si, string $en): string
{
    return e($en);
}

// Letter lifecycle — the same five statuses used by the dashboard.
// [Sinhala name, English name, English description, Sinhala description, icon]
$steps = [
    ['ලැබුණු',                'Received',      'Logged with a reference number.',        'යොමු අංකයක් සමඟ සටහන් කර ඇත.',          'bi-inbox'],
    ['යොමු කළ',              'Routed',        'Sent to the responsible division.',      'වගකිව යුතු අංශයට යවා ඇත.',             'bi-signpost-split'],
    ['ක්‍රියාත්මක වෙමින්',    'In Progress',   'An officer is handling it.',             'නිලධාරියෙකු කටයුතු කරමින් සිටී.',      'bi-arrow-repeat'],
    ['පිළිතුර අපේක්ෂාවෙන්',   'Pending Reply', 'The reply is being prepared.',           'පිළිතුර සකස් කරමින් පවතී.',            'bi-hourglass-split'],
    ['සම්පූර්ණයි',            'Completed',     'Reply recorded and the letter closed.',  'පිළිතුර සටහන් කර ලිපිය වසා ඇත.',       'bi-check2-circle'],
];

// Capabilities, taken from the system's feature list.
// [icon, Sinhala title, English title, English text, Sinhala text]
$features = [
    ['bi-journal-plus',  'ලිපි ලියාපදිංචි කිරීම',  'Register letters',       'Log every incoming letter with an automatically generated reference number.',                          'ලැබෙන සෑම ලිපියක්ම ස්වයංක්‍රීය යොමු අංකයක් සමඟ ලියාපදිංචි කරන්න.'],
    ['bi-paperclip',     'මුල් පිටපත අමුණන්න',      'Attach the original',    'Upload the scanned letter as a PDF, JPG or PNG and keep it with the record.',                           'ස්කෑන් කළ ලිපිය PDF, JPG හෝ PNG ලෙස උඩුගත කර වාර්තාව සමඟ තබා ගන්න.'],
    ['bi-diagram-3',     'අංශවලට යොමු කිරීම',      'Route to a division',    'Send letters to Administration, Operations or Accounts and update the officer and status at any time.', 'ලිපි අදාළ අංශයට යවා නිලධාරියා සහ තත්ත්වය ඕනෑම වේලාවක යාවත්කාලීන කරන්න.'],
    ['bi-clock-history', 'කාලරේඛාව සහ භාරදීම්',    'Timeline and handovers', 'See who handled a letter, when, and exactly what changed along the way.',                              'ලිපිය හසුරුවූයේ කවුද, කවදාද සහ කුමක් වෙනස් වූයේද යන්න බලන්න.'],
    ['bi-reply',         'පිළිතුරු වාර්තා',          'Reply records',          'Save the reply details and the reply document against the original letter.',                            'පිළිතුරේ විස්තර සහ ලේඛනය මුල් ලිපිය සමඟ සුරකින්න.'],
    ['bi-qr-code',       'QR හඳුනාගැනීම',           'QR identifier',          'Each letter carries a QR code for quick lookup, with a print-ready view.',                              'සෑම ලිපියකටම ඉක්මන් සෙවීම සඳහා QR කේතයක් සහ මුද්‍රණ දසුනක් ඇත.'],
    ['bi-bar-chart',     'වාර්තා සහ විශ්ලේෂණ',      'Reports and analytics',  'Track workload per division, overdue letters and status mix, with search and filters.',                 'අංශ අනුව කාර්ය ප්‍රමාණය, කල් ඉකුත් ලිපි සහ තත්ත්ව බෙදීම බලන්න.'],
    ['bi-shield-check',  'විගණන වාර්තාව',           'Audit trail',            'Administrators can review a recorded history of sign-ins and changes.',                                 'පරිපාලකයින්ට පිවිසුම් සහ වෙනස්කම් පිළිබඳ වාර්තා ඉතිහාසය බලා ගත හැක.'],
];

// [icon, Sinhala name, English name, English description]
$divisions = [
    ['bi-building',  'පරිපාලන අංශය',  'Administration', 'General administration, staff matters and authority-wide notices.'],
    ['bi-bus-front', 'මෙහෙයුම් අංශය', 'Operations',     'Routes, permits, timetables and day-to-day passenger services.'],
    ['bi-cash-coin', 'ගිණුම් අංශය',   'Accounts',       'Payments, fees, billing and other financial correspondence.'],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SPRPTA | Smart Correspondence</title>
<meta name="description" content="Southern Provincial Road Passenger Transport Authority — register, route and track official correspondence.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/home.css?v=2" rel="stylesheet">
<link href="assets/scrollbar.css" rel="stylesheet">
</head>
<body class="home-page">

<a class="skip-link" href="#main">Skip to content</a>

<!-- ===================================================================
     HEADER
     =================================================================== -->
<header class="hp-header" id="top">
  <div class="hp-container hp-header-inner">
    <a class="hp-brand" href="index.php" aria-label="SPRPTA home">
      <img class="sprpta-logo sprpta-logo-header" src="assets/sprpta-logo.png" alt="SPRPTA">
      <span class="hp-brand-text">
        <b>SPRPTA</b>
        <small><?=hp('ලිපි හුවමාරු මධ්‍යස්ථානය','Correspondence Hub')?></small>
      </span>
    </a>

    <nav class="hp-nav" id="hpNav" aria-label="Primary">
      <a href="#top" class="is-active" data-spy="top"><?=hp('මුල් පිටුව','Home')?></a>
      <a href="#features" data-spy="features"><?=hp('පහසුකම්','Features')?></a>
      <a href="#how" data-spy="how"><?=hp('ක්‍රියාකරන ආකාරය','How it works')?></a>
      <a href="#divisions" data-spy="divisions"><?=hp('අංශ','Divisions')?></a>
      <a href="#access" data-spy="access"><?=hp('ප්‍රවේශය','Access')?></a>
      <!-- Shown inside the mobile menu only -->
      <a class="hp-btn hp-btn-primary hp-nav-cta" href="<?=e($cta_href)?>"><?=hp($cta_si,$cta_en)?></a>
    </nav>

    <div class="hp-header-actions">
      <a class="hp-btn hp-btn-primary hp-header-cta" href="<?=e($cta_href)?>">
        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
        <?=hp($cta_si,$cta_en)?>
      </a>
      <button class="hp-burger" id="hpBurger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="hpNav">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<main id="main">

<!-- ===================================================================
     HERO
     =================================================================== -->
<section class="hp-hero">
  <div class="hp-container hp-hero-grid">

    <div class="hp-hero-copy">
      <p class="hp-authority">
        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
        <?=hp('දකුණු පළාත් මාර්ග මගී ප්‍රවාහන අධිකාරිය','Southern Provincial Road Passenger Transport Authority')?>
      </p>

      <h1>
        <span class="hp-hero-title" lang="en">Follow every letter through to its reply.</span>
      </h1>

      <p class="hp-lede">
        <span class="hp-lede-copy" lang="en">Incoming letters are registered, routed to the right division, and every handover is recorded until a reply goes out.</span>
      </p>

      <div class="hp-hero-actions">
        <a class="hp-btn hp-btn-light hp-btn-lg" href="<?=e($cta_href)?>"><?=hp($cta_si,$cta_en)?></a>
        <a class="hp-btn hp-btn-ghost hp-btn-lg" href="#how"><?=hp('ක්‍රියාකරන ආකාරය බලන්න','See how it works')?></a>
      </div>
    </div>

    <!-- A sample record: the product's most characteristic object is a letter moving through its stages. -->
    <aside class="hp-tracker" aria-label="Sample letter tracking record">
      <div class="hp-tracker-head">
        <div>
          <span class="hp-tracker-label">Reference</span>
          <b class="hp-tracker-ref">SPRPTA/2026/0147</b>
        </div>
        <span class="hp-sample-tag">Sample record</span>
      </div>

      <p class="hp-tracker-subject">Request to extend a route permit</p>

      <dl class="hp-tracker-meta">
        <div><dt>Division</dt><dd>Operations</dd></div>
        <div><dt>Status</dt><dd>In Progress</dd></div>
        <div><dt>Reply expected</dt><dd>Within 14 days</dd></div>
      </dl>

      <ol class="hp-timeline">
        <?php foreach ($steps as $i => $s):
            $state = $i < 2 ? 'done' : ($i === 2 ? 'active' : 'todo'); ?>
        <li class="is-<?=$state?>" style="--i:<?=$i?>">
          <span class="hp-dot" aria-hidden="true"></span>
          <span class="hp-step-name"><?=hp($s[0],$s[1])?></span>
        </li>
        <?php endforeach; ?>
      </ol>

      <div class="hp-tracker-foot">
        <i class="bi bi-qr-code" aria-hidden="true"></i>
        <span>Every record carries a QR code for quick lookup.</span>
      </div>
    </aside>

  </div>
</section>

<!-- ===================================================================
     FEATURES
     =================================================================== -->
<section class="hp-section" id="features">
  <div class="hp-container hp-features">
    <div class="hp-features-intro">
      <h2><?=hp('එක් තැනකින් සියලු ලිපි','All correspondence in one place')?></h2>
      <p class="hp-muted"><?=hp('ලිපිය ලැබෙන මොහොතේ සිට පිළිතුර යන තුරු අවශ්‍ය සියල්ල.','Everything needed from the moment a letter arrives until its reply leaves.')?></p>
    </div>

    <ul class="hp-feature-list">
      <?php foreach ($features as $f): ?>
      <li>
        <span class="hp-feature-icon"><i class="bi <?=e($f[0])?>" aria-hidden="true"></i></span>
        <div>
          <h3><?=hp($f[1],$f[2])?></h3>
          <p lang="en"><?=e($f[3])?></p>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ===================================================================
     HOW A LETTER MOVES (a real sequence, so numbering is meaningful)
     =================================================================== -->
<section class="hp-section hp-section-tint" id="how">
  <div class="hp-container">
    <div class="hp-section-head">
      <h2><?=hp('ලිපියක් ගමන් කරන ආකාරය','How a letter moves')?></h2>
      <p class="hp-muted"><?=hp('සෑම ලිපියක්ම මෙම පියවර පහ හරහා ගමන් කරයි.','Every letter passes through the same five stages.')?></p>
    </div>

    <ol class="hp-flow">
      <?php foreach ($steps as $i => $s): ?>
      <li>
        <span class="hp-flow-no"><?=$i + 1?></span>
        <i class="bi <?=e($s[4])?>" aria-hidden="true"></i>
        <h3><?=hp($s[0],$s[1])?></h3>
        <p lang="en"><?=e($s[2])?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ===================================================================
     DIVISIONS
     =================================================================== -->
<section class="hp-section" id="divisions">
  <div class="hp-container">
    <div class="hp-section-head">
      <h2><?=hp('අංශ තුනක්, එකම ලිපි පෙට්ටියක්','Three divisions, one inbox')?></h2>
      <p class="hp-muted"><?=hp('ලිපියක් යොමු වූ පසු අදාළ අංශයේ නිලධාරීන්ට එය දැකිය හැක.','Once a letter is routed, officers in that division can see and act on it.')?></p>
    </div>

    <div class="hp-divisions">
      <?php foreach ($divisions as $d): ?>
      <article class="hp-division">
        <i class="bi <?=e($d[0])?>" aria-hidden="true"></i>
        <div>
          <h3><?=hp($d[1],$d[2])?></h3>
          <p><?=e($d[3])?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================================================================
     ACCESS (staff and customers)
     =================================================================== -->
<section class="hp-section hp-access" id="access">
  <div class="hp-container hp-access-grid">
    <div class="hp-access-copy">
      <h2><?=hp('ඔබගේ ගිණුමට පිවිසෙන්න','Sign in to your account')?></h2>
      <p><?=hp('කාර්ය මණ්ඩලයට සහ පාරිභෝගිකයින්ට එකම ආරක්ෂිත පිවිසුමකි.','Staff and customers use the same secure sign-in.')?></p>
      <a class="hp-btn hp-btn-light hp-btn-lg" href="<?=e($cta_href)?>"><?=hp($cta_si,$cta_en)?></a>
    </div>

    <div class="hp-access-paths">
      <div class="hp-path">
        <i class="bi bi-person-badge" aria-hidden="true"></i>
        <div>
          <h3><?=hp('කාර්ය මණ්ඩලය','Staff')?></h3>
          <p>Officers, department heads and administrators register letters, update routing and record replies.</p>
        </div>
      </div>
      <div class="hp-path">
        <i class="bi bi-person-check" aria-hidden="true"></i>
        <div>
          <h3><?=hp('පාරිභෝගික ද්වාරය','Customer portal')?></h3>
          <p>Customers see the status and expected date of letters linked to their account. Accounts are created by the Authority.</p>
        </div>
      </div>
    </div>
  </div>
</section>

</main>

<!-- ===================================================================
     FOOTER
     =================================================================== -->
<footer class="hp-footer" id="contact">
  <div class="hp-container hp-footer-grid">

    <div class="hp-footer-brand">
      <a class="hp-brand" href="index.php">
        <img class="sprpta-logo sprpta-logo-header" src="assets/sprpta-logo.png" alt="SPRPTA">
        <span class="hp-brand-text">
          <b>SPRPTA</b>
          <small><?=hp('ස්මාර්ට් ලිපි හුවමාරු කළමනාකරණය','Smart Correspondence Management')?></small>
        </span>
      </a>
      <p><?=hp('දකුණු පළාත් මාර්ග මගී ප්‍රවාහන අධිකාරිය','Southern Provincial Road Passenger Transport Authority')?></p>
    </div>

    <nav class="hp-footer-col" aria-label="Footer navigation">
      <h4><?=hp('පිටු','Explore')?></h4>
      <a href="#top"><?=hp('මුල් පිටුව','Home')?></a>
      <a href="#features"><?=hp('පහසුකම්','Features')?></a>
      <a href="#how"><?=hp('ක්‍රියාකරන ආකාරය','How it works')?></a>
      <a href="#divisions"><?=hp('අංශ','Divisions')?></a>
    </nav>

    <div class="hp-footer-col">
      <h4><?=hp('ප්‍රවේශය','Access')?></h4>
      <a href="<?=e($cta_href)?>"><?=hp($cta_si,$cta_en)?></a>
      <a href="login.php"><?=hp('පාරිභෝගික ද්වාරය','Customer portal')?></a>
    </div>

    <div class="hp-footer-col">
      <h4><?=hp('අධිකාරිය','Authority')?></h4>
      <p class="hp-footer-text"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?=hp('දකුණු පළාත, ශ්‍රී ලංකාව','Southern Province, Sri Lanka')?></p>
      <p class="hp-footer-text"><i class="bi bi-shield-lock" aria-hidden="true"></i> <?=hp('ප්‍රවේශයන් නිරීක්ෂණය කර වාර්තා කරනු ලැබේ.','Access is monitored and recorded.')?></p>
    </div>

  </div>

  <div class="hp-footer-bottom">
    <div class="hp-container hp-footer-bottom-inner">
      <span>© <?=date('Y')?> Southern Provincial Road Passenger Transport Authority</span>
      <span>Smart Correspondence Management</span>
    </div>
  </div>
</footer>

<!-- Floating back-to-top button (revealed by home.js after scrolling) -->
<button class="hp-top" id="hpTop" type="button" aria-label="Back to top">
  <i class="bi bi-arrow-up" aria-hidden="true"></i>
</button>

<script src="assets/home.js?v=1"></script>
</body>
</html>
