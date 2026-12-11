<?php
$successMsg = '';
$errors     = [];
$fullname = $contact = $score = $comment = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $contact  = trim($_POST['contact'] ?? '');
    $score    = trim($_POST['score'] ?? '');
    $comment  = trim($_POST['comment'] ?? '');

    if (empty($fullname)) {
        $errors['fullname'] = 'このフィールドに入力してください。';
    }

    if (empty($contact)) {
        $errors['contact'] = 'このフィールドに入力してください。';
    }

    if (empty($score)) {
        $errors['score'] = '選択してください。';
    }

    if (empty($comment)) {
        $errors['comment'] = 'このフィールドに入力してください。';
    }

    if (empty($errors)) {
        $savePath = __DIR__ . '/sweets_feedback.txt';
        $content  = "==== " . date('Y-m-d H:i:s') . " ====\n";
        $content .= "フルネーム：{$fullname}\n";
        $content .= "連絡先　：{$contact}\n";
        $content .= "評価　　：{$score}\n";
        $content .= "ご意見　：\n{$comment}\n\n";

        file_put_contents($savePath, $content, FILE_APPEND);
        $successMsg = '送信完了しました！ありがとうございます。';

        $fullname = $contact = $score = $comment = '';
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>スイーツ感想フォーム｜Sweets & Happiness</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            box-sizing: border-box;
        }

        .sweet-form-wrap {
            max-width: 760px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .sweet-form-header {
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 2px dashed #f2d9b1;
        }

        .sweet-form-header h1 {
            font-size: 28px;
            color: #553f2e;
            letter-spacing: 0.06em;
            margin: 0 0 8px;
        }

        .sweet-form-lead {
            font-size: 14px;
            color: #7a6a55;
            margin: 0;
        }

        .sweet-form {
            background: #ffffff;
            border: 1px solid #f0e6d6;
            border-radius: 16px;
            padding: 32px;
            box-shadow: 0 6px 20px rgba(180, 140, 90, 0.06);
        }

        .sweet-notice {
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .sweet-notice.success {
            background-color: #eef8e9;
            color: #2c7b3c;
        }

        .sweet-notice.error {
            background-color: #fff1e9;
            color: #b8442a;
        }

        .sweet-form-item {
            margin-bottom: 24px;
        }

        .sweet-form-label {
            display: block;
            font-size: 14px;
            color: #4a3b2d;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .sweet-required {
            display: inline-block;
            font-style: normal;
            font-size: 12px;
            color: #fff;
            background: #e07a5f;
            padding: 2px 8px;
            border-radius: 999px;
            margin-left: 8px;
            vertical-align: middle;
        }

        .sweet-input,
        .sweet-select,
        .sweet-textarea {
            width: 100%;
            border: 1px solid #e3d5bc;
            border-radius: 12px;
            padding: 13px 16px;
            font-size: 15px;
            color: #4a3b2d;
            background: #fffaf2;
            outline: none;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .sweet-input:focus,
        .sweet-select:focus,
        .sweet-textarea:focus {
            border-color: #e7b97a;
            box-shadow: 0 0 0 4px rgba(231, 185, 122, 0.14);
        }

        .sweet-textarea {
            min-height: 140px;
            resize: vertical;
        }

        .sweet-error-message {
            margin-top: 8px;
            color: #b8442a;
            font-size: 14px;
        }

        .sweet-form-submit {
            margin-top: 8px;
        }

        .sweet-submit-btn {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            background: linear-gradient(135deg, #f2c47d, #d4873a);
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .sweet-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(212, 135, 58, 0.18);
        }

        .sweet-submit-btn:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
  <header>
    <div id="header_area">
      <h1><a href="index.html"><img src="image/logo.webp" alt="Sweets&Happiness"></a></h1>
      <nav>
        <div id="gnavi">
          <ul>
            <li><a href="index.html">ホーム</a></li>
            <li><a href="./bunnkai.html">和菓子洋菓子文化紹介</a></li>
            <li><a href="./tiikibetu.html">地域別スイーツ</a></li>
            <li><a href="./ninnkimeinyu.html">人気メニュー</a></li>
            <li><a href="./kannsou.html">スイーツ感想投稿</a>
            </li>

          </ul>
        </div>
      </nav>

    </div>
  </header>
    <main>
    <div class="sweet-form-wrap">
        <div class="sweet-form-header">
            <h1>スイーツ感想フォーム</h1>
            <p class="sweet-form-lead">お気に入りのスイーツについて、あなたの感想を聞かせてください。</p>
        </div>

        <div class="sweet-form">
            <?php if (!empty($successMsg)): ?>
                <div class="sweet-notice success">
                    <?= htmlspecialchars($successMsg) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="sweet-notice error">
                    入力に誤りがあります。確認してください。
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <!-- フルネーム -->
                <div class="sweet-form-item">
                    <label class="sweet-form-label">
                        フルネーム
                        <span class="sweet-required">必須</span>
                    </label>
                    <input
                        type="text"
                        name="fullname"
                        class="sweet-input"
                        value="<?= htmlspecialchars($fullname ?? '') ?>"
                        placeholder="例：佐藤 はなこ"
                    >
                    <?php if (isset($errors['fullname'])): ?>
                        <div class="sweet-error-message">
                            <?= htmlspecialchars($errors['fullname']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 連絡先 -->
                <div class="sweet-form-item">
                    <label class="sweet-form-label">
                        連絡先（メールまたは電話）
                        <span class="sweet-required">必須</span>
                    </label>
                    <input
                        type="text"
                        name="contact"
                        class="sweet-input"
                        value="<?= htmlspecialchars($contact ?? '') ?>"
                        placeholder="例：test@example.com / 090‑1234‑5678"
                    >
                    <?php if (isset($errors['contact'])): ?>
                        <div class="sweet-error-message">
                            <?= htmlspecialchars($errors['contact']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 評価 -->
                <div class="sweet-form-item">
                    <label class="sweet-form-label">
                        評価（5 点満点）
                        <span class="sweet-required">必須</span>
                    </label>
                    <select name="score" class="sweet-select">
                        <option value="">選択してください</option>
                        <option value="5" <?= $score === '5' ? 'selected' : '' ?>>
                            ⭐ 5 点｜とても良い
                        </option>
                        <option value="4" <?= $score === '4' ? 'selected' : '' ?>>
                            ⭐ 4 点｜良い
                        </option>
                        <option value="3" <?= $score === '3' ? 'selected' : '' ?>>
                            ⭐ 3 点｜普通
                        </option>
                        <option value="2" <?= $score === '2' ? 'selected' : '' ?>>
                            ⭐ 2 点｜少し残念
                        </option>
                        <option value="1" <?= $score === '1' ? 'selected' : '' ?>>
                            ⭐ 1 点｜残念
                        </option>
                    </select>
                    <?php if (isset($errors['score'])): ?>
                        <div class="sweet-error-message">
                            <?= htmlspecialchars($errors['score']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ご意見 -->
                <div class="sweet-form-item">
                    <label class="sweet-form-label">
                        ご意見・ご提案
                        <span class="sweet-required">必須</span>
                    </label>
                    <textarea
                        name="comment"
                        class="sweet-textarea"
                        placeholder="気になった点、おすすめしたい点などを書いてください。"
                    ><?= htmlspecialchars($comment ?? '') ?></textarea>
                    <?php if (isset($errors['comment'])): ?>
                        <div class="sweet-error-message">
                            <?= htmlspecialchars($errors['comment']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 送信ボタン -->
                <div class="sweet-form-submit">
                    <button type="submit" class="sweet-submit-btn">
                        ✉ 感想を送信する
                    </button>
                </div>
            </form>
        </div>
    </div>
    </main>
  <footer>
    <div id="footer_inner">
      <p class="footer_title">Sweets & Happiness</p>
      <p class="footer_subtitle">スイーツ文化紹介サイト</p>



      <p>制作:017 シュユキ</p>
      <div class="footer_line"></div>

      <small>© 2026 スイーツ文化紹介サイト</small>
    </div>
  </footer>
</body>
</html>
