<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - プロジェクトについて</title>
	<meta name="description" content="SliTaz GNU/Linux について：2006年から完全に RAM 上で動作する、100 MB 未満のフリーでミニマルな OS">
	<meta name="keywords" lang="ja" content="slitaz, about, gnu, linux, livecd, minimal, lightweight">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
</head>
<body>

<?php
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>SliTaz について</h2>

<p>
	SliTaz GNU/Linux は、LiveCD や USB メモリから完全に RAM 上で動作し、
	ディスクへもクリーンにインストールできる、フリーでコミュニティ主導の
	オペレーティングシステムです。小さく、速く、ゼロから構築されています。
	無駄な機能も、妥協もありません。
</p>

<div class="features-grid" style="grid-template-columns: repeat(2, 1fr); margin: var(--space-xl) 0;">
	<div class="feature-card" style="text-align: center;">
		<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32" aria-hidden="true"><rect x="2" y="8" width="20" height="8" rx="2"/><line x1="6" y1="8" x2="6" y2="16"/><line x1="10" y1="8" x2="10" y2="16"/><line x1="14" y1="8" x2="14" y2="16"/><line x1="18" y1="8" x2="18" y2="16"/><line x1="2" y1="12" x2="22" y2="12"/></svg></div>
		<div style="font-size: 1.75rem; font-weight: 700; color: var(--color-primary);">&lt; 100 MB</div>
		<p>デスクトップ ISO - 完全に RAM 上で起動・動作</p>
	</div>
	<div class="feature-card" style="text-align: center;">
		<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
		<div style="font-size: 1.75rem; font-weight: 700; color: var(--color-primary);">5000+</div>
		<p>ミラーから spk で利用できるパッケージ数</p>
	</div>
	<div class="feature-card" style="text-align: center;">
		<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
		<div style="font-size: 1.75rem; font-weight: 700; color: var(--color-primary);">2006</div>
		<p>設立 - ミニマリズムを追求して 20 年、現在も継続中</p>
	</div>
	<div class="feature-card" style="text-align: center;">
		<div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" width="32" height="32" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg></div>
		<div style="font-size: 1.75rem; font-weight: 700; color: var(--color-primary);">Stable + Cooking</div>
		<p>ユーザー向けの洗練された安定版と、開発者向けの活発な Cooking ブランチ</p>
	</div>
</div>

<h2 id="philosophy">理念</h2>

<p>
	SliTaz は UNIX の理念に従っています。すべてはテキストファイルであり、
	各ツールは 1 つの仕事を的確にこなし、システム全体が透明で手を加えやすい
	状態に保たれています。設定はプレーンテキストに置かれ、起動スクリプトは
	シェルスクリプトで書かれています。あなたの知らないところで何かが勝手に
	動くことはありません。
</p>
<p>
	目指すところは一貫して変わっていません。ポケットに収まり、古い
	ハードウェアでも軽快に動作し、すべてを自分で制御できる、完全で実用的な
	GNU/Linux システムです。Less is more（少ないことは豊かなこと）。
	シンプルであること（KISS）。そして標準に沿うこと（POSIX）。
</p>

<h2 id="overview">技術概要</h2>

<ul>
	<li>デスクトップ ISO は 100 MB 未満、テキストモードのベース ISO は 30 MB。</li>
	<li>Linux 6.12 LTS カーネル + Busybox ベース - 300 以上の標準 GNU/Linux コマンド。</li>
	<li>Cocon デスクトップ：SliTaz 製の軽量で機能的な GTK デスクトップ（Openbox ベース）。</li>
	<li>spk（SliTaz Packages Toolkit）パッケージマネージャ - wok に 5,000 以上のパッケージ。</li>
	<li>完全に RAM 上で動作：CD を取り出してもシステムは動き続けます。</li>
	<li>USB メモリやマウント済みパーティションによる永続化ストレージに対応。</li>
	<li>CD、USB メモリ、ハードドライブ、ネットワーク（PXE）からの起動に対応。</li>
	<li>Toile ウェブブラウザ（Soie エンジン搭載）、firefox ISO 版には Firefox を収録。</li>
	<li>SSH クライアントおよびサーバー（Dropbear）、テキストモード／GTK 対応の trame システムツール。</li>
	<li>SQLite データベースエンジン、ALSA サウンドサポート。</li>
	<li>同じ wok からビルドされたネイティブ 64-bit（x86_64）および 32-bit（i486）ISO。</li>
	<li>ARM サポート - Raspberry Pi エディションを提供。</li>
</ul>

<h2 id="history">沿革</h2>

<p>
	SliTaz は 2006 年初頭、スイス・フランス語圏の Christophe Lincoln（Pankso）
	によって生み出されました。完全にソースからビルドされた最初の公開バージョン
	（15 MB）は、Libordux.Org への小さな告知とともに静かにリリースされました。
	数か月のうちにコミュニティが形成され、メーリングリストが活発になり、
	プロジェクトは軌道に乗りました。
</p>
<p>
	2008 年 3 月にバージョン 1.0 がリリースされ、Linux Journal、Distrowatch、
	Linux Pro Magazine をはじめ数多くのブログで取り上げられました。2012 年に
	かけてバージョン 2.0、3.0、4.0 が続きました。2018 年以降、SliTaz は
	番号付きリリースを行わないローリングモデルを採用していました。
</p>
<p>
	2022 年 12 月からは、Stanislas Leduc（Shann）がインフラをホスト・運用し、
	貢献者たちとともにプロジェクトを支え続けました。一方、プロジェクトを
	離れていた Pankso はドメインを維持し続けました。2026 年、Pankso が復帰し、
	インフラはチーム自身のサーバーへ移行、新しいウェブサイトが公開され、
	i486 版に加えてネイティブ 64-bit ISO が公開され、<strong>Stable + Cooking</strong>
	モデルも復活しました。<strong>2026 年 12 月に SliTaz 5.1 がリリースされ</strong>、
	その後には新しいツールチェーンを採用した <strong>6.0</strong> が控えています。
	プロジェクトは今年で 20 周年を迎えますが、歩みを止める予定はありません。
</p>

<h2 id="license">ライセンス</h2>

<p>
	SliTaz はフリーソフトウェアであり、
	<a href="https://www.gnu.org/licenses/gpl.html" target="_blank" rel="noopener noreferrer">GNU General Public License</a>
	の下で公開されています。自由に使用、コピー、改変、再配布できます。
	無保証の自由なソフトウェアではありますが、20 年近くにわたりユーザー同士で
	支え合ってきたコミュニティがあります。
</p>

<h2 id="reviews">レビュー</h2>

<p>
	長年にわたって掲載されたレビューの一部です。リンクが古くなっている場合が
	ありますが、これはプレス向け資料ではなく、歴史的な記録です。
</p>

<h3>4.0 - 2012 年 4 月</h3>
<ul>
	<li><a href="http://badalhocando.blogspot.co.uk/2012/04/slitaz-40-review-small-but-fierce.html">Blogspot</a> - Klaus Zimmermann.</li>
	<li><a href="http://linuxblog.darkduck.com/2012/04/slitaz-40-light-and-stable.html">DarkDuck</a> - Dmitry.</li>
	<li><a href="http://frederic.bezies.free.fr/blog/?p=8760">Weblog</a> (fr) - Frederic Bezies.</li>
</ul>

<h3>3.0 - 2010 年 3 月</h3>
<ul>
	<li><a href="http://www.linuxjournal.com/content/spotlight-linux-slitaz-gnulinux-30">Linux Journal</a> - Susan Linton.</li>
	<li><a href="http://distrowatch.com/weekly.php?issue=20100111#feature">Distrowatch</a> - Jesse Smith.</li>
</ul>

<h3>1.0 - 2008 年 3 月</h3>
<ul>
	<li><a href="http://distrowatch.com/weekly.php?issue=20080331">Distrowatch</a> - Ladislav Bodnar.</li>
	<li><a href="http://www.linux-magazine.com/issues/2008/97/slitaz">Linux Pro Magazine</a> - Dimitri Popov.</li>
	<li><a href="http://www.dedoimedo.com/computers/slitaz.html">Dedoimedo</a> - Dedoimedo.</li>
	<li><a href="https://web.archive.org/web/20080817035004/http://www.freesoftwaremagazine.com/columns/slitaz_live_cd_small_beautifully_marked">Free Software Magazine</a> - Gary Richmond (archive).</li>
</ul>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
