<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - SliTaz 5.1</title>
	<meta name="description" content="SliTaz 5.1 を公開しました。4.0 以来の安定版で、i486 と x86_64 に対応し、Cocon デスクトップ、パッケージマネージャ spk、Toile ブラウザ、Linux 6.12.123 を収録しています。">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
	<?php
	$og_title = "SliTaz - SliTaz 5.1";
	$og_description = "SliTaz 5.1 を公開しました。4.0 以来の安定版で、i486 と x86_64 に対応し、Cocon デスクトップ、パッケージマネージャ spk、Toile ブラウザ、Linux 6.12.123 を収録しています。";
	$og_type = "article";
	$og_url = "https://www.slitaz.org/ja/news/slitaz-5.1.php";
	include("../../lib/html/og-tags.html");
	?>
</head>
<body>

<?php
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>SliTaz 5.1</h2>
<p class="date">2026年12月22日</p>

<p>皆さま、こんにちは。SliTaz 5.1 を公開しました。2012 年 4 月の 4.0 以来となる初の安定版であり、32 ビット（<code>i486</code>）と 64 ビット（<code>x86_64</code>）の 2 アーキテクチャに初めて同時対応し、どちらでも同じツール、同じデスクトップ、同じパッケージ形式を使えます。数秒で起動し、RAM 上で動作して、実際に動かすアプリのためにメモリを残すという SliTaz 昔ながらの約束を守っています。</p>

<p><a href="/en/get/">ダウンロードページ</a>から入手し、詳しい内容は<a href="https://doc.slitaz.org/releases/5.1/relnotes.en.html">リリースノート</a>をご覧ください。</p>

<h3>SliTaz 5.1 の内容</h3>

<ul>
	<li><strong>Cocon（独自デスクトップ）:</strong> Openbox 上に小さな GTK3 ツールを組み合わせ、パネル、アプリランチャ、ドック、クイック設定、ファイルマネージャ、テキストエディタ、画像ビューア、メディアプレーヤ、画面ロックを備えています。</li>
	<li><strong><code>spk</code>:</strong> <code>tazpkg</code> に代わるパッケージマネージャ。GUI フロントエンド、不具合が出たアップグレードのロールバック、自言語のみの翻訳インストールに対応します。<code>tazpkg</code> コマンドも引き続き使えます。</li>
	<li><strong>Trame 1.4（システム設定）:</strong> ネットワーク、Wi-Fi、Bluetooth、プリンタ、画面、時刻をウィンドウ、テキストモード、またはコマンドラインから設定できます。</li>
	<li><strong>Toile 1.6:</strong> Soie エンジンベースの軽量 Web ブラウザで、すべてのデスクトップ ISO に収録。Toile でまだ扱えないサイト向けに、<code>firefox</code> ISO には Firefox ESR を入れています。</li>
	<li><strong>Linux 6.12.123:</strong> 両アーキテクチャ向けの長期サポート（LTS）カーネル。ごく古い 32 ビット PC 向けの <code>core-retro</code> ISO には Linux 3.16 を残しています。</li>
	<li><strong>新インストーラ <code>tazinst</code>:</strong> ディスク全体、用意したパーティション、USB メモリへ導入可能。BIOS と（<code>x86_64</code> の）UEFI 向けに GRUB に対応します。</li>
	<li><strong><code>reprise</code> と <code>besace</code>:</strong> 壊れたシステムの診断・修復を行う <code>reprise</code>、複数の SliTaz ISO を 1 本の USB メモリにまとめる <code>besace</code> を収録。</li>
	<li><strong>パッケージ数:</strong> <code>i486</code> 約 6,000、<code>x86_64</code> 約 5,700。</li>
</ul>

<h3>RC 版からの変更点</h3>

<p>2026 年 12 月 4 日の SliTaz 5.1-RC1 公開後は、寄せられた報告とテストで見つかった問題の修正のみを行いました。</p>

<ul>
	<li>Linux 6.12.123 が 6.12.120 を置き換え、Asus ノート PC と Realtek RTL8723BS Wi-Fi ドライバの対応を改善。</li>
	<li>Trame 1.4 が EFI パーティションの検査・修復に対応し、アクセント記号や非ラテン文字を含む Wi-Fi 名を表示可能に。</li>
	<li>Toile 1.6 が閲覧履歴の不具合を修正。</li>
	<li><code>spk</code> 4.13: <code>spk-up</code> の確認プロンプトが自言語の文字（フランス語なら <code>[o/N]</code>）になり、<code>--dry-run</code> は変更を行わず報告のみを実行。</li>
	<li>テキストモードのインストーラ <code>tazinst-tui</code> を全デスクトップ ISO に収録。</li>
	<li><code>core</code> と <code>firefox</code> ISO にポルトガル語・トルコ語ロケールを追加。</li>
	<li>各アーキテクチャ向けに <code>core-3in1</code> ISO を新設（1 枚の ISO に 3 構成を収め、ブートメニューが RAM 容量に合う最大構成を選択）。</li>
	<li>Draplater 作成の簡体字中国語 ISO（<code>x86_64</code> 向け <code>core-zh_CN</code>、<code>firefox-zh_CN</code>）を 2 種追加（中国語フォント、Google Pinyin 搭載 Fcitx、中国語ブートメニュー）。韓国語版 <code>firefox-ko</code> とあわせ、初回起動から中国語・韓国語で使える状態に。</li>
	<li>SliTaz の要点を 1 ページにまとめたオフライン対応の Pocket Guide をデスクトップ ISO に収録。</li>
</ul>

<p>テストイメージを検証して匿名ハードウェアレポートを送る <strong>TazHelper</strong> は開発 ISO 向けのため 5.1 イメージには入っていません（パッケージには残り、次の cooking ISO で戻ります）。レポートを送ってくださった皆さまに感謝します。</p>

<h3>安定版と Cooking</h3>

<p>SliTaz は 2 系統を並走させる実績あるモデルへ戻りました。SliTaz 5.1 専用リポジトリはバグ修正とセキュリティ更新のみを受け取り、5.1 ISO から導入したシステムは安定版のまま追従します。開発版の Cooking は別リポジトリで進み、次期版に向けた新しい cooking ISO を順次公開します。</p>

<p>5.1-RC1 や cooking ISO を導入済みの場合、再インストールは不要です。次回アップグレード時に <code>spk-up</code> が安定版公開を通知し、切り替えるか 1 度尋ねます。いつでも切り替え可能です。</p>

<pre><code># spk-mirror --release=5.1
# spk-mirror --release=cooking</code></pre>

<p>SliTaz 4.0 からは、<code>/home</code> を残したクリーンインストールが推奨されます。</p>

<h3>ISO 一覧</h3>

<ul>
	<li><code>core</code>: Toile 付きの Cocon デスクトップ（<code>x86_64</code> 88.7 MB、<code>i486</code> 62.3 MB）</li>
	<li><code>firefox</code>: <code>core</code> ＋ Firefox ESR（<code>x86_64</code> 180.3 MB、<code>i486</code> 150.3 MB）</li>
	<li><code>base</code>: サーバや自作ビルド向けテキストモード（<code>x86_64</code> 31.5 MB、<code>i486</code> 20.3 MB）</li>
	<li><code>core-retro</code>（<code>i486</code>）: ごく古い PC 向け Linux 3.16 版 <code>core</code>（47.3 MB）</li>
	<li><code>core-3in1</code>: <code>core</code>・最小構成 GUI・<code>base</code> コンソールを 1 枚に収録（<code>x86_64</code> 89.7 MB、<code>i486</code> 48.4 MB）</li>
	<li><code>firefox-ko</code>（<code>x86_64</code>）: 韓国語版 Firefox（200.1 MB）</li>
	<li><code>core-zh_CN</code> / <code>firefox-zh_CN</code>（<code>x86_64</code>）: 簡体字中国語版（94.8 MB / 190.5 MB）</li>
</ul>

<p><code>x86_64</code> ISO は BIOS／UEFI、<code>i486</code> ISO は BIOS で起動し、いずれもハイブリッド構成です（<code>dd</code>、Rufus の DD モード、balenaEtcher で書き込み可）。ライブ環境は自動ログインで、求められた場合のアカウントは <code>tux / tux</code> および <code>root / root</code> です。</p>

<h3>既知の問題</h3>

<p>このリリースの Xorg サーバでは OpenGL ハードウェアアクセラレーション（GLX）が動きません。ライブセッションからカーネルを更新しないでください。導入済みシステムではカーネル更新直後に再起動してください。Toile はまだ若いブラウザのため、一部の巨大サイトは未対応で、そうしたサイトでは Firefox を使ってください。</p>

<p>一覧は<a href="https://doc.slitaz.org/releases/5.1/relnotes.en.html">リリースノート</a>に記載されています。不具合を見つけたらデスクトップの <code>filature-report</code> か、フォーラム（<a href="https://maille.slitaz.org">maille.slitaz.org</a>）へお知らせください。</p>

<h3>謝辞</h3>

<p>SliTaz 4.0 以降、39 名が 28,000 件以上のコミットを行い、さらに多くの方が翻訳・テスト・報告に協力してくださいました。氏名は<a href="https://doc.slitaz.org/releases/5.1/relnotes.en.html">リリースノート</a>に掲載されています。皆さまのおかげで今の SliTaz があります。ありがとうございました。</p>

<p>- Christophe Lincoln（Pankso）</p>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
