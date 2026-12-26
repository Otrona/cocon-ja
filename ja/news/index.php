<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - ニュース</title>
	<meta name="description" content="SliTaz のニュースとアーカイブ">
	<meta name="keywords" lang="ja" content="slitaz, linux, news, release, rolling">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
	<?php
	$og_title = "SliTaz - ニュース";
	$og_description = "SliTaz のニュースとアーカイブ";
	$og_type = "website";
	$og_url = "https://www.slitaz.org/ja/news/";
	include("../../lib/html/og-tags.html");
	?>
</head>
<body>

<?php
include("../../config.php");
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>SliTaz ニュース</h2>

<div class="news-list">

	<div class="news-item">
		<h3><a href="slitaz-5.1.php">2026年12月 - SliTaz 5.1</a></h3>
		<p class="date">2026年12月</p>
		<p>SliTaz 5.1 を公開しました。4.0 以来の安定版で、<code>i486</code> と <code>x86_64</code> に対応し、Cocon デスクトップ、パッケージマネージャ <code>spk</code>、Toile ブラウザ、Linux 6.12.123 を収録しています。パッケージはバグ修正とセキュリティ更新のみを提供し、その脇で <code>cooking</code> の開発が続きます。</p>
		<p><a href="slitaz-5.1.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/december-2026.php">2026年12月 - SliTaz 5.1-RC1</a></h3>
		<p class="date">2026年12月</p>
		<p>SliTaz 5.1 のリリース候補版です。プレーヤ・エディタ・画像ビューア・画面ロックを備えた独自デスクトップ Cocon、ロールバック対応のパッケージマネージャ <code>spk</code>、高速化した Toile ブラウザ、韓国語版と中国語入力、zstd 圧縮の ISO、Linux 6.12.120 を盛り込みました。</p>
		<p><a href="/en/news/december-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/november-2026.php">2026年11月 - 5.1-RC1 前の最終 Cooking ISO</a></h3>
		<p class="date">2026年11月</p>
		<p>SliTaz 5.1-RC1 前の最終 Cooking ISO です。<code>dd</code> で書き込んだ USB メモリが UEFI で再び起動するようになり、GRUB の言語メニュー、インストーラ 4.7、ログイン画面 <code>lxtaz-dm</code>、btrfs と追加 Wi-Fi ファームウェアを備えた Linux 6.12.115 を収録しています。多くの修正は寄せられた報告から生まれました。</p>
		<p><a href="/en/news/november-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/october-2026.php">2026年10月 - 5.1 へ向かう新しい SliTaz Cooking ISO</a></h3>
		<p class="date">2026年10月</p>
		<p>SliTaz 5.1 へ向けた、数年ぶりの新鮮な Cooking ISO です。<code>i486</code>／<code>x86_64</code> 向けの 7 枚の ISO、LXTaz デスクトップ、フリュガル USB モードとシステム修復用 <code>reprise</code> を備えた新インストーラを搭載。ローカル AI ツールは通常の CPU 上で動作し、コミュニティには Maille と Filature という新しい居場所ができました。</p>
		<p><a href="/en/news/october-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/september-2026.php">2026年9月 - 新インストーラ、spk-gui、LXTaz、そして 1679 コミット</a></h3>
		<p class="date">2026年9月</p>
		<p><code>tazinst</code> 4.0 を TUI／GTK フロントエンドと BIOS／UEFI 両対応の GRUB2 で書き直しました。<code>spk-gui</code> で GTK 版パッケージマネージャ、LXTaz でモダンな LXDE デスクトップを提供し、<code>wok</code> は 8 月からの累計コミット数が 1,000 件を突破しました。</p>
		<p><a href="/en/news/september-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/july-2026.php">2026年7月 - 現行 Firefox、新しいハードウェア、641 コミット</a></h3>
		<p class="date">2026年7月</p>
		<p>GTK スタックの引き上げを経て、SliTaz 上でついに Firefox ESR 153 が動作しました。6.12 カーネルはタッチスクリーン、SOF オーディオ、Wi-Fi 6E に対応し、<code>llama.cpp</code> と <code>navette</code> がリポジトリに加わりました。</p>
		<p><a href="/en/news/july-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/rebuild-2026.php">2026年6月 - SliTaz 5.1 に向けたパッケージ総再ビルド</a></h3>
		<p class="date">2026年6月</p>
		<p>新しい安定版 SliTaz 5.1 を送り出し、実績ある「安定版＋Cooking」の開発モデルを取り戻すため、すべての <code>cooking</code> パッケージをゼロから再ビルドしています。</p>
		<p><a href="/en/news/rebuild-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/may-2026.php">2026年5月 - TazLab、フロッピー起動、Cook 4.1、428 コミット</a></h3>
		<p class="date">2026年5月</p>
		<p>あらゆる Linux ホストから SliTaz を <code>cook</code> できる TazLab を公開。全サブドメインを 2026 年スタイルに刷新し、<code>floppy.slitaz.org</code> も稼働しました。Cook 4.1 では BSD 風のツール分割と新しい ncurses TUI を導入しています。</p>
		<p><a href="/en/news/may-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/slitaz-2026.php">2026年3月 - 新サイト、64 ビット化が最優先、そして SliTaz 2046</a></h3>
		<p class="date">2026年3月</p>
		<p>SliTaz は 20 周年を迎えました。新サイトを公開し、64 ビット化を最優先課題に設定。SliTaz Core の Signal グループも始動しました。あわせて、2046 年の SliTaz はどうなっているかという未来予想も添えています。</p>
		<p><a href="/en/news/slitaz-2026.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/infra-2025.php">2025年12月 - インフラ移行とドメイン更新</a></h3>
		<p class="date">2025年12月</p>
		<p>Shann が SliTaz の全インフラを新サーバへ無事移行し、Pankso が今後のためにプロジェクトドメインを更新しました。プロジェクトの土台は盤石です。</p>
		<p><a href="/en/news/infra-2025.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/dev-2024.php">2024年 - 開発状況と 64 ビット作業</a></h3>
		<p class="date">2024年</p>
		<p>古くなったパッケージも見られますが、開発は継続中です。Stanislas Leduc（Shann）がネイティブ 64 ビット版 SliTaz に取り組んでおり、純粋な 64 ビット向けツールチェーンと <code>wok</code> の全面再構築を進めています。</p>
		<p><a href="/en/news/dev-2024.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3><a href="/en/news/community-2022.php">2022年12月 - コミュニティ近況</a></h3>
		<p class="date">2022年12月</p>
		<p>Stanislas Leduc（Shann）がインフラ管理を引き受け、<code>wok-current</code> ブランチを開始しました。Pankso や貢献者たちがプロジェクトを支え、Pascal Bellard や Hans-Günter Theisgen らも活発に寄稿を続けています。フォーラムとコミュニティは健在です。</p>
		<p><a href="/en/news/community-2022.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3>2020年4月15日 - 世界のコミュニティとともに</h3>
		<p class="date">2020年4月15日</p>
		<p>世界的なパンデミックという困難な時期にあたり、SliTaz チームは影響を受けたすべての方々と地域社会へ連帯の意を表します。皆さまの安全と健康を願うとともに、医療従事者やエッセンシャルワーカー、最前線で支える方々に思いを寄せます。教育現場や資源の限られた環境など、必要とする人のために自由で軽量な OS を届け続けます。</p>
	</div>

	<div class="news-item">
		<h3>2018年3月16日 - SliTaz はローリングリリース版へ移行</h3>
		<p class="date">2018年3月16日</p>
		<p>SliTaz はローリングリリースモデルへ移行し、従来の番号付きリリースではなく継続的な更新へと切り替わりました。現在は、毎週テスト・安定化する Rolling（安定版）と、最新機能をリアルタイムに反映する Cooking（開発版）の 2 ブランチを提供しています。</p>
		<p><a href="/en/news/rolling-release.php">続きを読む…</a></p>
	</div>

	<div class="news-item">
		<h3>2015年5月20日 - SliTaz 5.0-RC3 公開</h3>
		<p class="date">2015年5月20日</p>
		<p>SliTaz チームは新リリース候補版 SliTaz 5.0-RC3 を公開しました。Mercurial リポジトリで約 2,500 コミットに及ぶ作業を行い、RC2 からの不具合修正に大きく取り組みました。</p>
	</div>

	<div class="news-item">
		<h3>2014年2月16日 - 新しい SliTaz Cooking 版を公開</h3>
		<p class="date">2014年2月16日</p>
		<p>SliTaz チームは SliTaz 5.0 へ道を開く新しい Cooking 版を公開しました。約 2 年分の成果と膨大な ChangeLog を収めています。</p>
	</div>

</div>

<h2 id="archives">ニュースアーカイブ</h2>

<p>
	<a href="/en/news/2007.php">2007</a> |
	<a href="/en/news/2008.php">2008</a> |
	<a href="/en/news/2009.php">2009</a> |
	<a href="/en/news/2010.php">2010</a> |
	<a href="/en/news/2011.php">2011</a> |
	<a href="/en/news/2012.php">2012</a> |
	<a href="index.php">2014</a>
</p>

<p>
	年別アーカイブです。サイト構造の変更（主にドキュメントの独自ドメイン移行）により、一部リンクが切れている場合があります。
</p>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
