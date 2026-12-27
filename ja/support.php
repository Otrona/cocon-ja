<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - サポート</title>
	<meta name="description" content="SliTaz サポート：フォーラム、ドキュメント、Signal グループ、メーリングリスト">
	<meta name="keywords" content="slitaz サポート フォーラム signal メーリングリスト" lang="ja">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../lib/html/meta-link.html"); ?>
</head>
<body>

<?php
include("../lib/i18n-translations.php");
include("../lib/html/header.html");
?>

<section class="features">
	<h2>サポート</h2>
	<p class="text-center" style="max-width: 600px; margin: 0 auto var(--space-xl);">SliTaz プロジェクトでは、いくつかの方法でサポートを受けることができます。コミュニティによるサポートは無料です。有償のサポートをご希望の場合は、<a href="https://atelier.slitaz.org/">Atelier</a> をご利用ください。</p>
	<div class="features-grid" style="grid-template-columns: repeat(2, 1fr);">

		<div class="feature-card">
			<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
			<h3>ドキュメント</h3>
			<p>ハンドブック、リリースノート、各種ツールのマニュアル、コミュニティ Wiki。</p>
			<div class="feature-card-links">
				<a href="https://doc.slitaz.org/handbook/" target="_blank" rel="noopener noreferrer">ハンドブック</a>
				<a href="https://doc.slitaz.org/releases/" target="_blank" rel="noopener noreferrer">リリースノート</a>
				<a href="https://wiki.slitaz.org/en:start" target="_blank" rel="noopener noreferrer">コミュニティ Wiki</a>
				<a href="https://arm.slitaz.org/codex" target="_blank" rel="noopener noreferrer">ARM Codex</a>
			</div>
		</div>

		<div class="feature-card">
			<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
			<h3>フォーラム</h3>
			<p>質問や便利な情報、コミュニティでの交流ができるメインの場です。</p>
			<div class="feature-card-links">
				<a href="https://maille.slitaz.org/" target="_blank" rel="noopener noreferrer">maille.slitaz.org</a>
			</div>
		</div>

		<div class="feature-card">
			<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
			<h3>メーリングリスト</h3>
			<p>2007年開設。現在の投稿数は少なめですが、過去のアーカイブには約20年分の SliTaz の歴史が詰まっています。開発チームが現在も目を通しており、パッチや正式なリクエストも受け付けています。</p>
			<div class="feature-card-links">
				<a href="/en/mailing-list.php">購読・アーカイブ</a>
			</div>
		</div>

		<div class="feature-card">
			<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="11.01"/><line x1="8" y1="11" x2="8" y2="11.01"/><line x1="16" y1="11" x2="16" y2="11.01"/></svg></div>
			<h3>SliTaz Core</h3>
			<p>開発の調整や技術的な議論、プロジェクトの方向性を担うアクティブな貢献者グループです。</p>
			<div class="feature-card-links">
				<a href="https://signal.group/#CjQKII-q9r70WOMwHW9HjXbPRdOJZQnrx5yfOlYWjXoenQCEEhCDErF0XFUslqW-If5oEn5F" target="_blank" rel="noopener noreferrer">SliTaz Core に参加</a>
				<span style="font-size: var(--font-size-sm); color: var(--text-light);">Signal</span>
			</div>
		</div>

	</div>
</section>

<article class="content">

<h2>その他のリソース</h2>

<h3>バグトラッカー</h3>
<p>バグを見つけたら、SliTaz のバグトラッカー <a href="https://filature.slitaz.org/bugs" target="_blank" rel="noopener noreferrer">Filature</a> からご報告ください。バージョンやハードウェア構成、再現手順を添えていただくと、修正が早まります。</p>
<p>SliTaz のデスクトップ上からなら、さらに簡単です。<strong>filature-report</strong> を使えば匿名のシステム情報を添付してバグを報告でき、Cooking ISO では <strong>TazHelper</strong> がハードウェアを確認して匿名レポートを送信し、より多くのマシンへの対応に役立てられます。</p>

<h3>質問する前に</h3>
<p>まずは <a href="https://wiki.slitaz.org/" target="_blank" rel="noopener noreferrer">Wiki</a> や <a href="https://maille.slitaz.org/" target="_blank" rel="noopener noreferrer">フォーラムアーカイブ</a> を軽く検索してみると、すぐに解決することがよくあります。SliTaz は2006年から続いており、よくある質問の多くはすでに回答が見つかります。</p>

<h3>有償サポート</h3>
<p>期限が決まっている場合や、自分専用のものが必要な場合にご利用ください。<a href="https://atelier.slitaz.org/#order">Atelier</a> では、SliTaz 開発者がパッケージ作成やカスタム ISO のビルド、または問題解決への1時間対応を固定価格でお引き受けします。売上の70%は開発者に、30%はプロジェクトの運営に還元されます。</p>

</article>

<?php include("../lib/html/footer.html"); ?>

</body>
</html>
