<?php

$site = [
  "name" => "Daman Game",
  "title" => "Daman Game Landing Page - Download the App Now",
  "description" => "Curious about diving into the world of mobile gaming with the Daman Game app? Well, look no further! With just a few simple steps, you can unlock a treasure trove of exciting games right at your fingertips. By logging in using your phone number and a secure password, you're instantly connected to a diverse collection of games that promise endless entertainment. Plus, the convenience of round-the-clock support ensures that help is always within reach whenever you need it.",
];

$nav = [
  ["label" => "Home", "href" => "#top"],
  ["label" => "Download", "href" => "#download"],
  ["label" => "Specs", "href" => "#specs"],
  ["label" => "FAQ", "href" => "#faq"],
  ["label" => "Contact", "href" => "#contact"],
];

$cta = [
  ["label" => "Register", "href" => "#register", "class" => "btn btn-primary"],
  ["label" => "Login", "href" => "#login", "class" => "btn btn-ghost"],
  ["label" => "Download", "href" => "#download", "class" => "btn btn-outline"],
];

$specs = [
  ["App Name", "Daman Game"],
  ["APK Version", "1.0.0 (Example)"],
  ["Category", "Mobile gaming"],
  ["Sign-up Bonus", "Example offer"],
  ["Support", "24/7"],
  ["APK Size", "Small and lightweight"],
  ["Minimum Deposit", "Varies by region"],
];

$overview = [
  "title" => "Overview of the Daman Game App",
  "features" => [
    [
      "title" => "Variety of Games",
      "text" => "The app provides access to a diverse range of exciting games, ensuring there is something for every type of gamer."
    ],
    [
      "title" => "User-Friendly Interface",
      "text" => "Navigating through the app is a breeze with its intuitive and user-friendly interface, allowing for a seamless gaming experience."
    ],
    [
      "title" => "24/7 Customer Support",
      "text" => "One of the standout features is round-the-clock customer support, ensuring assistance is always available when needed."
    ],
  ],
  "requirements" => [
    ["Platform", "Designed for Android devices, offering compatibility across various brands and models."],
    ["Operating System", "Compatible with Android 13.0 and above."],
    ["Language Support", "Primary language is English."],
  ]
];

$faqs = [
  ["Is this available on iOS?", "Daman Games is currently available only for Android devices. There is no official release for iOS devices at the moment."],
  ["How do I contact support?", "You can contact Daman Games customer support 24/7 through the in-app chat feature or by emailing info@damanapp.download for assistance."],
  ["Is my data safe?", "Daman Games prioritizes data privacy and security. Your personal information is encrypted, and the app follows strict privacy guidelines to safeguard user data."],
  ["Trouble installing the APK?", "Check Internet Connection, Check storage, enable installs from trusted sources, and retry the download."],
];

$downloadUrl = "assets/downloads/daman.apk";

function h(string $value): string {
  return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= h($site["title"]) ?></title>
  <meta name="description" content="<?= h($site["description"]) ?>" />

  <link rel="preload" href="assets/style.css" as="style" />
  <link rel="stylesheet" href="assets/style.css" />
  <script src="assets/app.js" defer></script>
</head>

<body id="top">
    <div class="bg-effects" aria-hidden="true">
        <span class="lines"></span>

        <span class="diamond d1"></span>
        <span class="diamond d2"></span>
        <span class="diamond d3"></span>

        <span class="streak s1"></span>
        <span class="streak s2"></span>
        <span class="streak s3"></span>
    </div>
  <a class="skip-link" href="#main">Skip to content</a>

  <header class="header">
    <div class="container header-inner">
      <a class="brand" href="#top" aria-label="<?= h($site["name"]) ?> home">
        <img class="brand-logo" src="assets/img/daman-logo.png" alt="<?= h($site["name"]) ?> logo" width="28" height="28" />
        <span class="brand-text"><?= h($site["name"]) ?></span>
      </a>

      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
        <span class="sr-only">Open menu</span>
        <span aria-hidden="true">☰</span>
      </button>

      <nav class="nav" id="site-nav" aria-label="Primary">
        <ul class="nav-list">
          <?php foreach ($nav as $item): ?>
            <li><a href="<?= h($item["href"]) ?>"><?= h($item["label"]) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main">
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <h1><?= h($site["title"]) ?></h1>
          <p class="lead"><?= h($site["description"]) ?></p>

          <div class="cta-row">
            <?php foreach ($cta as $btn): ?>
              <a class="<?= h($btn["class"]) ?>" href="<?= h($btn["href"]) ?>"><?= h($btn["label"]) ?></a>
            <?php endforeach; ?>
          </div>

          <p class="note">
            If you encounter any issues during installation, please refer to the troubleshooting section below.
          </p>
        </div>

        <div class="hero-media" aria-hidden="true">
          <!-- Optional image. If you add it, use a compressed WebP and keep size small. -->
          <img
            src="assets/img/daman-hero.jpg"
            alt=""
            loading="lazy"
            width="640"
            height="420"
            onerror="this.style.display='none'"
          />
        </div>
      </div>
    </section>

    <section class="section" id="specs">
      <div class="container">
        <h2>Technical Specifications</h2>

        <div class="card">
          <div class="table-wrap" role="region" aria-label="Technical specs table" tabindex="0">
            <table class="table">
              <thead>
                <tr>
                  <th scope="col">Feature</th>
                  <th scope="col">Details</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($specs as $row): ?>
                  <tr>
                    <th scope="row"><?= h($row[0]) ?></th>
                    <td><?= h($row[1]) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="overview">
        <div class="container">
            <h2><?= h($overview["title"]) ?></h2>

            <div class="card overview-card">
            <div class="overview-header">
                <div class="overview-logo" aria-hidden="true">
                <!-- Optional: replace src with your logo path -->
                <img
                    src="assets/img/logo.png"
                    alt=""
                    width="120"
                    height="120"
                    loading="lazy"
                    onerror="this.style.display='none'"
                />
                </div>
            </div>

            <h3>Key Features</h3>
            <p class="muted">I found some of the outstanding key features that set it apart in the world of mobile gaming:</p>

            <ul class="bullets">
                <?php foreach ($overview["features"] as $f): ?>
                <li><strong><?= h($f["title"]) ?>:</strong> <?= h($f["text"]) ?></li>
                <?php endforeach; ?>
            </ul>

            <h3 class="mt">System Requirements</h3>
            <p class="muted">To ensure optimal performance and seamless gameplay, the app has the following system requirements:</p>

            <ul class="bullets">
                <?php foreach ($overview["requirements"] as $r): ?>
                <li><strong><?= h($r[0]) ?>:</strong> <?= h($r[1]) ?></li>
                <?php endforeach; ?>
            </ul>

            <p class="muted mt">
                These key features and system requirements make the Daman Game app a must-have for gaming enthusiasts looking for a diverse and engaging mobile gaming experience.
            </p>
            </div>
        </div>
    </section>

    <section class="section" id="download">
      <div class="container">
        <h2>How to Download and Install</h2>

        <div class="grid-2">
          <div class="card">
            <h3>Step-by-step</h3>
            <ol class="steps">
              <li>Open the official download page.</li>
              <li>Tap the download button to get the APK.</li>
              <li>Allow installation from trusted sources (if prompted).</li>
              <li>Install, then open the app.</li>
              <li>Register or log in.</li>
            </ol>
            <div class="download-cta">
                <a class="btn btn-download" href="<?= h($downloadUrl) ?>">Download Daman App</a>
            </div>
          </div>
        

          <div class="card">
            <h3>Troubleshooting</h3>
            <ul class="bullets">
              <li>Confirm storage space is available.</li>
              <li>Check your internet connection.</li>
              <li>Retry after clearing browser cache.</li>
              <li>Download again if the file is incomplete.</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section" id="faq">
      <div class="container">
        <h2>Frequently Asked Questions</h2>

        <div class="accordion card">
          <?php foreach ($faqs as $i => $qa): ?>
            <div class="faq-item">
              <button class="faq-q" type="button" aria-expanded="false" aria-controls="faq-a-<?= $i ?>">
                <?= h($qa[0]) ?>
              </button>
              <div class="faq-a" id="faq-a-<?= $i ?>" hidden>
                <p><?= h($qa[1]) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section" id="contact">
      <div class="container">
        <h2>Contact</h2>
        <div class="card">
          <p>Email: <a href="mailto:support@example.com">support@example.com</a></p>
          <p class="muted">Replace with the official support channel.</p>
        </div>
      </div>
    </section>

    <section class="section subtle" id="disclaimer">
      <div class="container">
        <p class="muted">
          Disclaimer: This is a sample landing page template. Use only content and branding you have rights to use.
        </p>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer-inner">
      <small>© <?= date("Y") ?> <?= h($site["name"]) ?>. Built with PHP.</small>
      <a class="to-top" href="#top">Back to top</a>
    </div>
  </footer>
</body>
</html>