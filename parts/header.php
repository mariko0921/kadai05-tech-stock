<?php
    // 全ページ共通のヘッダー（ロゴとナビゲーション）
    // 今開いているファイル名を取得し、ナビの現在地表示に使う
    $current_page = basename($_SERVER["SCRIPT_NAME"]);
?>
<header class="site-header">
    <div class="site-header__inner">
        <a href="index.php" class="logo">
            <span class="logo__mark">&lt;/&gt;</span>
            <span class="logo__text">TECH STOCK</span>
        </a>
        <nav class="nav">
            <a href="index.php" class="nav__link nav__link--primary<?php if ($current_page === "index.php") echo " is-current"; ?>">＋ 登録</a>
            <a href="read.php" class="nav__link<?php if ($current_page === "read.php") echo " is-current"; ?>">一覧</a>
        </nav>
    </div>
</header>
