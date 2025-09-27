<?php
session_start();

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Initialize variables
$errors = [];
$formData = [];

// Form validation and processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // CSRF token validation
  if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF token validation failed');
  }

  // Store form data
  $formData = $_POST;

  // Validation

  // Company name validation
  $company = trim($_POST['company'] ?? '');
  if (empty($company)) {
    $errors['company'] = '企業名は必須項目です。';
  }

  // Name validation
  $fullName = trim($_POST['full_name'] ?? '');

  if (empty($fullName)) {
    $errors['full_name'] = 'ご担当者様 氏名は必須項目です。';
  } elseif (preg_match('/^[a-zA-Z\s]+$/', $fullName) && strlen($fullName) >= 8) {
    $errors['full_name'] = '不正な文字列です。';
  }

  // Department validation
  $department = trim($_POST['department'] ?? '');
  if (empty($department)) {
    $errors['department'] = '部署名は必須項目です。';
  }

  // Position validation
  $position = trim($_POST['position'] ?? '');
  if (empty($position)) {
    $errors['position'] = '役職は必須項目です。';
  }

  // Email validation
  $email = trim($_POST['email'] ?? '');
  if (empty($email)) {
    $errors['email'] = 'メールアドレスは必須項目です。';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'メールアドレスの形式が正しくありません。';
  }

  // Phone validation
  $phone = trim($_POST['phone'] ?? '');
  if (empty($phone)) {
    $errors['phone'] = '電話番号は必須項目です。';
  } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
    $errors['phone'] = '電話番号はハイフン無し英数字のみで入力してください。';
  }

  // Inquiry content validation (now optional)
  $inquiry = trim($_POST['inquiry'] ?? '');

  // Phone validation
  $privacy = trim($_POST['privacy'] ?? '');
  if (empty($privacy)) {
    $errors['privacy'] = 'プライバシーポリシーへの同意は必須です。';
  }

  // If no errors, process the form
  if (empty($errors)) {
    // Prepare data for mail.php
    $_POST['企業名'] = $company;
    $_POST['お名前'] = $fullName;
    $_POST['部署名'] = $department;
    $_POST['役職'] = $position;
    $_POST['Email'] = $email;
    $_POST['電話番号'] = $phone;
    $_POST['備考・ご質問など'] = $inquiry;

    // Include mail.php to send email
    include 'mail.php';

    // Regenerate CSRF token
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    // Redirect to thanks page
    header('Location: thanks/');
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>お問い合わせ | SAPプロジェクトの主導権を握るためのベンダーコントロール術【虎の巻】</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
  <link rel="shortcut icon" href="https://taiziii.com/wp-content/themes/taiziii_theme_en/assets/img/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="./assets/css/style.css">
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-PPKLD6Y7QJ"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-PPKLD6Y7QJ');
  </script>
</head>

<body class="page">
  <header class="c-header">
    <div class="c-header__inner">
      <a href="#" class="c-header__logo">
        <img src="./assets/img/logo.svg" alt="株式会社taiziii">
      </a>
    </div>
  </header>
  <main class="main">
    <div class="main__container">
      <h1 class="main__title" style="margin-right:-8px">
        “ベンダー任せ”から脱却！<br>
        SAPプロジェクトの<br class="br-m">主導権を握るための<br class="br-m">ベンダーコントロール術<br class="br-m">【虎の巻】
      </h1>
      <div class="main__content">
        <section class="info__container">
          <div class="info__body">
            <button class="info__button" type="button">
              <span class="info__button-text">続きを見る</span>
            </button>
            <div class="img">
              <img src="./assets/img/img7.webp" alt="ベンダーコントロール術">
            </div>
            <h2>📌 こんな方におすすめ</h2>
            <ul>
              <li>ベンダー見積もりの妥当性を判断できず不安な方</li>
              <li>要件定義やプロジェクト管理で毎回手戻りが起きている方</li>
              <li>「ベンダー主導から脱却したい」プロジェクトリーダー</li>
            </ul>
            <h2>📖 資料概要</h2>
            <p>SAPプロジェクトは、ベンダーに丸投げした瞬間に炎上リスクが高まります。本資料では、ユーザー企業が主導権を握るための具体的なコントロール術を徹底解説。RFPの書き方、見積もり精査のチェックリスト、要件定義の成功ポイント、進捗管理の勘所まで、現場ですぐ使える実践ノウハウを提供します。</p>
            <h2>🎁 特典</h2>
            <p>資料ダウンロード特典として「ベンダー精査チェックリスト（Word形式）」を差し上げます。</p>
            <div class="img">
              <img src="./assets/img/img8.webp" alt="ベンダー精査チェックリストの中身">
            </div>
            <div class="img" style="margin-top:20px;">
              <img src="./assets/img/img9.webp" alt="ベンダー精査チェックリストの中身">
            </div>
          </div>
        </section>

        <section class="contact" id="contact">
          <?php if (!empty($errors)): ?>
            <div class="error__summary">
              <div class="error__summary-title">入力内容にエラーがあります</div>
              <ul class="error__summary-list">
                <?php foreach ($errors as $error): ?>
                  <li class="error__summary-item"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form class="contact__form" method="POST" action="" id="contactForm">
            <div class="img">
              <img src="./assets/img/img10.webp" alt="">
            </div>
            <input class="contact__csrf-token" type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <!-- Company -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">企業名</span>
                <span class="form-group__asterisk">*</span>
              </label>
              <input type="text" name="company" class="form-group__input <?php echo isset($errors['company']) ? 'form-group__input--error' : ''; ?>"
                placeholder="テスト株式会社"
                value="<?php echo htmlspecialchars($formData['company'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <?php if (isset($errors['company'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['company'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>

            <!-- Name fields -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">ご担当者様 氏名</span>
                <span class="form-group__asterisk">*</span>
              </label>
              <input type="text" name="full_name" class="form-group__input <?php echo isset($errors['full_name']) ? 'form-group__input--error' : ''; ?>"
                placeholder="田中太郎" value="<?php echo htmlspecialchars($formData['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <?php if (isset($errors['full_name'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['full_name'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>
            <!-- Department -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">部署名</span>
                <span class="form-group__asterisk">*</span>
              </label>
              <input type="text" name="department" class="form-group__input <?php echo isset($errors['department']) ? 'form-group__input--error' : ''; ?>"
                placeholder="人事部"
                value="<?php echo htmlspecialchars($formData['department'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <?php if (isset($errors['department'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['department'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>

            <!-- Position -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">役職</span>
                <span class="form-group__asterisk">*</span>
              </label>
              <input type="text" name="position" class="form-group__input <?php echo isset($errors['position']) ? 'form-group__input--error' : ''; ?>"
                placeholder="課長"
                value="<?php echo htmlspecialchars($formData['position'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <?php if (isset($errors['position'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['position'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">メールアドレス</span>
                <span class="form-group__asterisk">*</span>
              </label>
              <input type="email" name="email" class="form-group__input <?php echo isset($errors['email']) ? 'form-group__input--error' : ''; ?>"
                placeholder="test@example.com"
                value="<?php echo htmlspecialchars($formData['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <?php if (isset($errors['email'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>

            <!-- Phone -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">電話番号</span>
                <span class="form-group__asterisk">*</span>
              </label>
              <input type="tel" name="phone" class="form-group__input <?php echo isset($errors['phone']) ? 'form-group__input--error' : ''; ?>"
                placeholder="08000000000" value="<?php echo htmlspecialchars($formData['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <?php if (isset($errors['phone'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['phone'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>


            <!-- Inquiry -->
            <div class="form-group">
              <label class="form-group__label">
                <span class="form-group__label-text">備考・ご質問など</span>
              </label>
              <textarea name="inquiry" class="form-group__textarea"
                placeholder="備考・ご質問などをご記入ください"><?php echo htmlspecialchars($formData['inquiry'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <!-- Privacy -->
            <div class="form-group">
              <label class="form-group__label form-group__label--privacy">
                <input type="checkbox" name="privacy" class="form-group__input form-group__input--checkbox <?php echo isset($errors['privacy']) ? 'form-group__input--error' : ''; ?>"
                  <?php echo !empty($formData['privacy']) ? 'checked' : ''; ?>>
                <span class="form-group__label-text--checkbox">
                  <a href="https://taiziii.com/privacy/" target="_blank" rel="noopener" class="privacy__link">プライバシーポリシー</a>に同意する
                </span>
                <span class="form-group__asterisk">*</span>
              </label>
              <?php if (isset($errors['privacy'])): ?>
                <span class="error__message"><?php echo htmlspecialchars($errors['privacy'], ENT_QUOTES, 'UTF-8'); ?></span>
              <?php endif; ?>
            </div>

            <button type="submit" class="button button--submit">資料をダウンロード</button>
          </form>
        </section>
      </div>
    </div>
  </main>

  <footer class="c-footer">
    <p class="c-footer__copy">&copy; 2025 taiziii Inc.</p>
  </footer>

  <script>
    // Dynamic viewport setting based on screen width
    function setViewport() {
      const viewport = document.querySelector('meta[name="viewport"]');
      if (window.screen.width < 768) {
        // Mobile: Fixed width
        viewport.setAttribute('content', 'width=375, user-scalable=no');
      } else {
        // Desktop/Tablet: Responsive
        viewport.setAttribute('content', 'width=device-width, initial-scale=1.0');
      }
    }

    // Set viewport on load
    setViewport();

    // Update viewport on resize
    window.addEventListener('resize', setViewport);

    // Smooth scroll for anchor links (only for actual anchor links)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        // チェックボックスやフォーム要素のクリックでないことを確認
        if (!this.closest('form') && !this.closest('.checkbox-group')) {
          e.preventDefault();
          window.scrollTo({
            top: 0,
            behavior: 'smooth'
          });
        }
      });
    });
  </script>
  <script src="./assets/js/form-validation.js"></script>
</body>
<script>
  function lazyAnalyticsScript() {
    function oneTimeFunction() {
      if (!scrollFirstTime) {
        return;
      }
      scrollFirstTime = false;
      (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
          'gtm.start': new Date().getTime(),
          event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
          j = d.createElement(s),
          dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
      })(window, document, 'script', 'dataLayer', 'G-PZWCYTX7BE');

      const adScript = document.createElement("noscript");
      const adIframe = document.createElement("iframe");
      adIframe.src = "https://www.googletagmanager.com/ns.html?id=G-PZWCYTX7BE";
      adIframe.style.height = 0;
      adIframe.style.width = 0;
      adIframe.style.display = "none";
      adIframe.style.visibility = "hidden";
      adScript.appendChild(adIframe);
      document.body.insertBefore(adScript, document.body.firstChild);

      window.removeEventListener("scroll", oneTimeFunction, false);
      window.removeEventListener("mousemove", oneTimeFunction, false);
    }
    let scrollFirstTime = true;
    setTimeout(oneTimeFunction, 4000);
    window.addEventListener("scroll", oneTimeFunction, false);
    window.addEventListener("mousemove", oneTimeFunction, false);
  }
  lazyAnalyticsScript();
</script>

</html>