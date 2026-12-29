<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="utf-8"/>
	<title>SliTaz - 多言語対応</title>
	<meta name="description" content="SliTaz GNU/Linux の対応言語と多言語対応プロジェクト"/>
	<meta name="keywords" lang="ja" content="SliTaz, 多言語対応, 翻訳"/>
	<meta name="author" content="Christophe Lincoln"/>
	<?php include("../lib/html/meta-link.html"); ?>
	<style>
		/* i18n info table (lib/i18n-info.php): project and POT on the
		 * left, one small pill per language on the right */
		.i18n-table { width: 100%; margin-top: 1rem; }
		.i18n-table .thead td { font-weight: 600; color: var(--muted); }
		.i18n-table td.proj, .i18n-table td.pot { text-align: center; white-space: nowrap; }
		.i18n-table td.proj a, .i18n-table td.pot a,
		.i18n-table td.po a, .i18n-table td.docs a, .i18n-table td.desk a {
			display: inline-block; margin: 1px; padding: 0 .5em;
			background: var(--band); border: 1px solid var(--line);
			border-radius: 999px; text-decoration: none;
		}
	</style>
</head>
<body>

<?php
include("../lib/i18n-translations.php");
include("../lib/html/header.html");
?>

<article class="content">

<h2>多言語対応</h2>

<p>
	SliTaz の主な目標は、ウェブサイト、公式 Wiki ドキュメント、専用フォーラム、
	そして LiveCD GUI ビルダーなどの関連プロジェクト全体にわたって、
	各言語を十分にサポートすることです。
</p>

<p>
	翻訳はコミュニティの取り組みであり、どなたでも参加できます。
	チームへの参加を歓迎します。<a href="https://hg.slitaz.org/?sort=lastchange">Hg</a>
	で POT ファイルを見つけて翻訳し、<a href="/en/mailing-list.php">メーリングリスト</a>へ
	お送りください。
</p>

<p>SliTaz ウェブサイトは以下の言語で利用できます：</p>

<div class="box">
	<p>
		<a href="/en/">English</a> -
		<a href="/fr/">Français</a> -
		<a href="/de/">Deutsch</a> -
		<a href="/es/">Español</a> -
		<a href="/pt/">Português (Portugal)</a> -
		<a href="/pt-br/">Português (Brasil)</a> -
		<a href="/ru/">Русский</a> -
		<a href="/tr/">Türkçe</a> -
		<a href="/ko/">한국어</a> -
		<a href="/ja/">日本語</a> -
		<a href="/cn/">简体中文</a>
	</p>
</div>

<h2>情報</h2>

<p>
	ウェブサイトとドキュメントは複数のコントリビュータによって翻訳・保守されています。
	活発に保守されている言語は、英語、フランス語、ドイツ語、スペイン語、
	ポルトガル語（欧州・ブラジル）、ロシア語です。連絡の多くは
	<a href="/en/mailing-list.php">メーリングリスト</a>で行われています。
</p>

<p>
	一部の追加言語はパッケージマネージャからインストールできますが、サポートやドキュメントの
	提供はできません。SliTaz はコミュニティベースのプロジェクトであり、誰でも協力でき、
	参加を歓迎します。
</p>

<h2 id="howto">参加方法</h2>

<p>
	誤字の修正から HTML ページ全体の翻訳まで、編集や校正の作業は常にあります。
	ウェブサイトは頻繁に移動・更新され、TazPanel などの SliTaz ツールにも新機能の追加に
	応じて新しい文字列が加わります。
</p>
<p>
	翻訳の送付や新しい言語のリクエストは、SliTaz の
	<a href="/en/mailing-list.php">メーリングリスト</a>から行えます。
</p>

<h3>ウェブサイトの翻訳</h3>

<p>
	SliTaz ウェブサイトを新しい言語へ翻訳する手順は次のとおりです。基準は英語です。
	必ず英語ページを自国語向けにコピーし、ウェブサイト構造を崩さないようにしてください。
	website リポジトリをクローンするか、最新アーカイブを取得します。
</p>

<pre>
$ hg clone https://hg.slitaz.org/website
$ wget https://hg.slitaz.org/website/archive/tip.tar.bz2
</pre>

<p>
	作業に満足したら、<a href="/en/mailing-list.php">メーリングリスト</a>へ送るか、
	<a href="https://signal.group/#CjQKII-q9r70WOMwHW9HjXbPRdOJZQnrx5yfOlYWjXoenQCEEhCDErF0XFUslqW-If5oEn5F" target="_blank" rel="noopener noreferrer">SliTaz Core on Signal</a>
	に参加してチームと直接調整してください。
</p>

<h3>システムの翻訳</h3>

<p>
	目標はウェブサイトやフォーラムだけでなく、システム自体を十分に言語対応させることです。
	メニュー項目からシェルスクリプト、GUI ダイアログまで、あらゆる要素を翻訳できます。
	そのため、標準の gettext POT ファイルを使用しています。
</p>
<p>
	各サブプロジェクトの翻訳には言語接頭辞付きのファイルがあり、例として
	<code>pt_BR.po</code> や <code>fr.po</code> などがあります。PO ファイルは SliTaz 上の
	POedit のようなグラフィカルエディタで翻訳できます。
</p>
<p>
	対象言語の PO ファイルが存在しない場合は、ご自身で作成するか、コントリビュータに作成を
	依頼して Hg へコミットしてください。各プロジェクトには翻訳手順を記した README があります。
</p>

<?php require_once("../lib/i18n-info.php"); ?>
<?php get_info(); ?>

</article>

<?php include("../lib/html/footer.html"); ?>

</body>
</html>
