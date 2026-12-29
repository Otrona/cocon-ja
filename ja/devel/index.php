<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - 開発者コーナー</title>
	<meta name="description" content="SliTaz GNU/Linux 開発、貢献方法、リポジトリ">
	<meta name="keywords" lang="ja" content="slitaz, devel, hg, mercurial, contribute">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
</head>
<body>

<?php
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>開発</h2>

<p>
	SliTaz は世界中の多くの人々によって作られるコミュニティベースのディストリビューションです。
	どなたでもプロジェクトに参加し、貢献することができます。
</p>

<ul>
	<li><a href="forge.php">Forge</a> - 共同開発の進め方、KISS 原則、
		ガイドライン、Mercurial や各種サービス</li>
	<li><a href="release.php">リリースガイド</a> - Cooking、Stable、
		サブプロジェクト向けの手順書</li>
	<li><a href="services.php">サービス</a> - コントリビュータ向けメール、
		Web メール、個人 Web スペース</li>
	<li><a href="/en/devel/sponsor.php">スポンサー</a> - SliTaz の開発を支援する
		個人・団体</li>
	<li><a href="/ja/i18n.php">国際化プロジェクト</a> -
		翻訳、目標、運営</li>
	<li><a href="/en/artwork/">アートワーク</a> - SliTaz ロゴ、スパイダー、
		デザイン資料とダウンロード</li>
	<li><a href="https://hg.slitaz.org/?sort=lastchange">Mercurial リポジトリ</a>
		- ソースコードリポジトリ</li>
	<li><a href="https://filature.slitaz.org/bugs">Filature</a> -
		バグ報告、テスターレポート、パッチ</li>
</ul>

<h2>参加するには</h2>

<p>
	SliTaz はオープンソースでコミュニティ主導のディストリビューションです。
	一般ユーザーから上級者、開発者まで誰でも参加して貢献できます。
	ISO のテスト、バグ報告、パッケージ更新、ドキュメント作成、翻訳、
	<a href="https://maille.slitaz.org/">フォーラム</a>での助け合いなど、
	やることはたくさんあります。SliTaz は小さなコミュニティであり、
	ユーザーの声に耳を傾けます。
</p>

<h3 id="start">始め方</h3>

<ol>
	<li><a href="https://doc.slitaz.org/manuals/cookutils/cookutils.en.html">cookutils マニュアル</a>
		と <a href="https://wiki.slitaz.org/en/build/receipt">receipt の書式</a> を読みます。</li>
	<li>SliTaz 上でツールをインストールします：<code>spk-add cookutils mercurial</code></li>
	<li>wok をクローンします：<code>hg clone https://hg.slitaz.org/wok</code></li>
	<li>receipt を編集または追加し、root で <code>cook &lt;package&gt;</code> してビルドし、
		<code>spk-add</code> でインストールして実機検証します。</li>
	<li>送信します：<code>hg export -r tip</code> でコミットをエクスポートし、
		<a href="https://filature.slitaz.org/bugs">Filature</a> のバグに添付します
		（<a href="forge.php#send-patch">パッチの送信</a> 参照）。継続的なコントリビュータは
		開発者アカウントを取得して自分で push できます
		（<a href="forge.php#sshkey">SSH 鍵</a> 参照）。</li>
</ol>

<h3 id="first">最初の貢献におすすめの作業</h3>

<ul>
	<li>手元のハードウェアで Cooking ISO をテストし、デスクトップの TazHelper から
		レポートを送ります。</li>
	<li>パッケージを新しいアップストリーム版へ更新するか、
		<a href="https://cook.slitaz.org/">cook.slitaz.org</a> で失敗しているパッケージを修正します。</li>
	<li>ウェブサイトやツールを翻訳します：<a href="/ja/i18n.php">国際化プロジェクト</a> を参照してください。</li>
	<li><a href="https://maille.slitaz.org/">フォーラム</a>で質問に答えます。</li>
</ul>

<h2>アクティビティ</h2>

<?php require_once("../../lib/get-feeds.php"); ?>

<div class="activity-card">
	<h3>
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><line x1="1.05" y1="12" x2="7" y2="12"/><line x1="17.01" y1="12" x2="22.96" y2="12"/></svg>
		wok の最新コミット
	</h3>
	<ul class="activity-list">
		<?php get_feed("wok.xml"); ?>
	</ul>
	<p class="text-center mt-2">
		<a href="https://hg.slitaz.org/?sort=lastchange" class="btn btn-secondary">さらにコミットを見る</a>
	</p>
</div>


<h2 id="slitaz-core">SliTaz Core - コントリビュータグループ</h2>

<p>
	SliTaz Core は、開発者・パッケージャ・翻訳者・テスターなど活発なコントリビュータ向けの
	Signal グループです。開発の調整や技術方針の議論を素早く行います。
</p>
<p>
	パッケージング、インフラ、リリース、AI ツールなど、コード・ドキュメント・翻訳・テストに
	関わっているなら同期に最適な場です。公開の議論は
	<a href="https://maille.slitaz.org/" target="_blank" rel="noopener noreferrer">フォーラム</a> と
	<a href="/en/mailing-list.php">メーリングリスト</a> で行われます。
</p>

<div class="box" style="display: flex; align-items: flex-start; gap: var(--space-md); margin: var(--space-xl) 0;">
	<div class="icon">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="11.01"/><line x1="8" y1="11" x2="8" y2="11.01"/><line x1="16" y1="11" x2="16" y2="11.01"/></svg>
	</div>
	<div>
		<a href="https://signal.group/#CjQKII-q9r70WOMwHW9HjXbPRdOJZQnrx5yfOlYWjXoenQCEEhCDErF0XFUslqW-If5oEn5F" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Signal で SliTaz Core に参加</a>
		<p style="margin: var(--space-sm) 0 0; font-size: var(--font-size-sm); color: var(--text-light);">公開グループ - すべてのコントリビュータに開放</p>
	</div>
</div>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
