<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <!-- 🚩 Fake public API key in meta tag -->
  <meta name="api-key" content="pk_live_sk8wl4yL39s0cEXAMPLEKEY">

  <title>Vulnerable Test Site - XP4Cyber</title>
  <link rel="stylesheet" href="style.css" />

  <!-- 🚩 Known-vulnerable jQuery version -->
  <script src="https://code.jquery.com/jquery-1.6.4.min.js"></script>

</head>
<body>
  <div class="container">
    <h1>XP4Cyber - Vulnerable Frontend Demo Site</h1>
    <p>
      This site is intentionally misconfigured to demonstrate common <strong>frontend security issues</strong>.
      It includes realistic examples of <strong>JavaScript, HTML, and browser-level vulnerabilities</strong>
      for use in tool testing, education, and scanner validation.
    </p>

    <p>
      No backend or authentication is required — everything is exposed client-side.
      Each section below represents a different category of vulnerability, with context and examples
      included directly in the page source.
    </p>
    <br>
    <p><strong>Warning:</strong> This is a <em>deliberately insecure environment</em>. Do not use real credentials or connect it to live systems.</p>

    <?php include 'includes/section-inline-js-key.php'; ?>
    <?php include 'includes/section-external-js-key.php'; ?>
    <?php include 'includes/section-insecure-login-form.php'; ?>
    <?php include 'includes/section-hardcoded-creds.php'; ?>
    <?php include 'includes/section-env-leak.php'; ?>
    <?php include 'includes/section-dom-xss.php'; ?>
    <?php include 'includes/section-open-redirect.php'; ?>
    <?php include 'includes/section-debug-log.php'; ?>
    <?php include 'includes/section-eval.php'; ?>
    <?php include 'includes/section-meta-api-key.php'; ?>
    <?php include 'includes/section-embedded-json-config.php'; ?>
    <?php include 'includes/section-deprecated-library.php'; ?>
    <?php include 'includes/section-mixed-content.php'; ?>
    <?php include 'includes/section-reflected-xss-search.php'; ?>
    <?php include 'includes/section-commented-creds.php'; ?>
    <?php include 'includes/section-hidden-input-secrets.php'; ?>
    
  </div>
</body>

<!-- 🚩 Embedded JSON config block with secrets -->
<script type="application/json" id="app-config">
{
  "api_key": "sk_test_abc123xyz456fake",
  "auth_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.example.signature",
  "db_user": "admin",
  "db_pass": "hunter2"
}
</script>


</html>

