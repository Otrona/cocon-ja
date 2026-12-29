<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - リリースガイド</title>
	<meta name="description" content="SliTaz のリリース手順：Cooking ISO、リリース候補、安定版、各種ツール">
	<meta name="keywords" lang="ja" content="slitaz, devel, release, cooking, stable, metier">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
</head>
<body>

<?php
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>リリースガイド</h2>

<div class="box">
	<p>
		<strong>要点。</strong> パッケージと ISO は wok から継続的にビルドされます。
		これが <em>Cooking</em> です。Cooking の準備が整うと、テスト用のリリース候補が公開され、
		やがて独自の wok とミラーパスを持つ安定版としてフリーズされます。現在は SliTaz 5.1 安定版が
		公開されており修正のみが入ります。Cooking は新しいツールチェーンで 6.0 に向けて進んでいます。
		フリーズ期間中に入るのは修正のみです。見つけた不具合は
		<a href="https://filature.slitaz.org/bugs">Filature</a> に報告し、既知の問題は
		リリースノートに記載します。
	</p>
</div>

<p>
	このページはリリースマネージャ向けです。ローリング型の Cooking ISO、リリース候補、
	安定版、プロジェクトのツールをどのようにリリースするかを説明します。すべては Mercurial を通じて行われ、
	タグ付けと push に基づいてビルドホストがビルドし、リポジトリの状態どおりに公開します。
</p>

<ul>
	<li><a href="#channels">チャネルとミラー構成</a></li>
	<li><a href="#check">チェッカーツール slitaz-release</a></li>
	<li><a href="#cooking">Cooking ISO</a></li>
	<li><a href="#rc">リリース候補</a></li>
	<li><a href="#stable">安定版リリース</a></li>
	<li><a href="#project">SliTaz ツールのリリース</a></li>
</ul>

<h2 id="channels">チャネルとミラー構成</h2>

<p>
	SliTaz は i486 と x86_64 の 2 アーキテクチャで Stable + Cooking モデルを採用しています。
	ミラーはまずアーキテクチャごとに構成されます。
</p>

<pre>
&lt;arch&gt;/cooking/packages            wok からビルドされるローリングパッケージ
&lt;arch&gt;/cooking/iso                 Cooking およびリリース候補の ISO
&lt;arch&gt;/&lt;version&gt;/packages          安定版リリースの凍結パッケージ
&lt;arch&gt;/&lt;version&gt;/iso               安定版 ISO
&lt;arch&gt;/stable                      現在の安定版へのリンク
</pre>

<ul>
	<li><strong>Cooking</strong> はローリングブランチです。<code>wok</code> と
		<code>flavors</code> リポジトリから成り、push のたびにビルドホストがビルドします。</li>
	<li><strong>リリース候補は Cooking 上にとどまります</strong>。wok もパッケージもミラーパスも
		同じで、変わるのは ISO の名称だけです。</li>
	<li><strong>安定版リリースはすべてが独立しています</strong>。<code>wok-stable</code> と
		<code>flavors-stable</code> リポジトリ、専用のミラーパス、専用のビルド chroot を持ちます。
		リリース後はセキュリティ修正とバグ修正のみを受け付けます。</li>
</ul>

<h2 id="check">チェッカーツール slitaz-release</h2>

<p>
	<code>slitaz-release</code>（リポジトリは
	<a href="https://hg.slitaz.org/slitaz-dev-tools">slitaz-dev-tools</a>）は、
	リリースに何が不足しているかを教えてくれます。ドライランとして動作し、ローカルリポジトリと
	SSH 経由のビルドホスト・Mercurial ホストを読み取って、完了済みの項目と残りの項目を
	それぞれのコマンドとともに出力します。書き込みは一切行いません。タグ付け、wok の複製、
	ミラーディレクトリの作成は、1 ステップずつ人が判断して進めます。
</p>

<pre>
$ slitaz-release 5.1 --rc=5.1-rc1     # Cooking 上のリリース候補
$ slitaz-release 5.1                  # 安定版リリース
$ slitaz-release 5.1 --no-net         # ローカル確認のみ
</pre>

<pre>
SliTaz release check: stable 5.1

Tags
[todo] wok not tagged 5.1 (latest: 5.0)
         -&gt; hg -R wok tag 5.1 &amp;&amp; hg -R wok push
Release notes
[ ok ] relnotes.en.html present
[ ok ] relnotes have a known issues section
...
Not ready: 6 item(s) left for stable 5.1
</pre>

<p>
	開始前、各ステップの後、そして <code>Ready</code> と表示されるまで繰り返し実行してください。
	オプションとして、ローカルクローン用の <code>--repos=DIR</code> と <code>--wok=DIR</code>、
	SSH コマンド用の <code>MARMITE</code> および <code>FOYER</code> 変数があります。
</p>

<h2 id="cooking">Cooking ISO</h2>

<p>
	Cooking はローリングリリースであり、パッケージが更新されたタイミングでミラーから新しい ISO 群を
	作成します。ISO は <a href="https://hg.slitaz.org/metier">metier</a> を使い、
	フレーバーから両アーキテクチャ向けにビルドします。
</p>

<pre>
$ metier flavors
$ metier build core-x86_64          # 64 ビット（アーキテクチャはフレーバーから決定）
$ metier build core --arch i486     # 32 ビット
</pre>

<p>
	ファイル名は <code>slitaz-&lt;flavor&gt;-&lt;arch&gt;-cooking.iso</code> になります。
	<code>&lt;arch&gt;/cooking/iso</code> へ公開する前に、次を実施してください。
</p>

<ul>
	<li>ローカルパッケージではなく、公開されたミラーのみからビルドします。</li>
	<li>すべての ISO を CD および USB メモリから BIOS・UEFI 両方で起動確認します。</li>
	<li>各アーキテクチャで少なくとも 1 つのデスクトップ ISO をディスクへインストールします。</li>
	<li>前回セットからのインストールをミラー経由でアップグレードし、再起動します。</li>
	<li>各 ISO を <code>.md5</code> とともに公開し、ミラー上のチェックサムを確認します。</li>
</ul>

<h2 id="rc">リリース候補</h2>

<ol>
	<li><strong>フリーズ。</strong> wok に入るのは修正のみとします。大きな変更は一度に 1 件とし、
		ビルド前に告知します。</li>
	<li><strong>リリースノート。</strong>
		<a href="https://hg.slitaz.org/slitaz-doc">slitaz-doc</a> に
		<code>releases/&lt;version&gt;/relnotes.en.html</code> を作成し、
		<em>Known issues</em> 節を含めます。公開先は
		<a href="https://doc.slitaz.org/releases/">doc.slitaz.org</a> です。</li>
	<li><strong>タグなし・バージョン文字列変更なし。</strong> タグ付けは安定版リリースのみで行い、
		パッケージは Cooking のままなので <code>/etc/slitaz-release</code> は
		<code>cooking</code> のままとします。候補の追跡は wok と flavors のリビジョン、
		および ISO のパッケージ一覧で行い、告知文に記載します。</li>
	<li><strong>ISO。</strong> metier にリリース名を渡します。
<pre>
$ metier build core-x86_64 --release 5.1-rc1
  -&gt; slitaz-5.1-rc1-core-x86_64.iso
</pre></li>
	<li><strong>検証と公開。</strong> Cooking セットと同様に
		<code>&lt;arch&gt;/cooking/iso</code> へ公開します。</li>
	<li><strong>告知。</strong> ウェブサイトのダウンロードページとニュース、フォーラム、
		DistroWatch で案内します。</li>
</ol>

<h2 id="stable">安定版リリース</h2>

<p>
	安定版リリースは、ある時点の Cooking にタグを付け、専用リポジトリへ複製し、
	専用ミラーパスで凍結して公式 ISO としてビルドしたものです。各ステップの間に
	<code>slitaz-release &lt;version&gt;</code> を実行しながら、順番に進めてください。
</p>

<h3>1. リリースノートとドキュメント</h3>

<p>
	slitaz-doc の <code>releases/&lt;version&gt;/relnotes.en.html</code> を仕上げます
	（新機能、パッケージ更新、既知の問題、アップグレード手順）。フランス語・ドイツ語・
	ポルトガル語のノートは任意です。同リポジトリのハンドブックは、リリースタグでビルドされる
	<code>slitaz-handbook</code> パッケージを通じて安定版デスクトップ ISO に同梱されます。
</p>

<h3>2. リポジトリへのタグ付け</h3>

<p>
	リリース地点で Cooking の wok、flavors、ドキュメントにタグを付けて push します。
</p>

<pre>
$ for r in wok flavors slitaz-doc; do
    hg -R $r pull -u &amp;&amp; hg -R $r tag &lt;version&gt; &amp;&amp; hg -R $r push
  done
</pre>

<h3>3. wok-stable と flavors-stable</h3>

<p>
	Mercurial ホスト上でこれまでの <code>wok-stable</code> と
	<code>flavors-stable</code> をアーカイブし、リリースタグ時点の wok と flavors で
	置き換えます。これ以降、2 つのブランチは別々に歩み、Cooking は次のバージョンへ進みます。
</p>

<h3>4. バージョン文字列（wok-stable のみ）</h3>

<p>
	<code>/etc/slitaz-release</code> は <code>slitaz-base-files</code> から提供されます。
	wok では <code>cooking</code>、wok-stable ではバージョン番号になります。
</p>

<pre>
$ echo &lt;version&gt; &gt; rootfs/etc/slitaz-release
</pre>

<p>
	安定版 cooker が再ビルドするよう、wok-stable の <code>slitaz-base-files</code>
	パッケージを更新します。
</p>

<h3>5. 安定版リリースの flavors</h3>

<p>
	flavors-stable では、Cooking を指しているファイル
	（<code>var/lib/tazpkg/mirror</code>、<code>etc/slitaz-release</code>）を
	<code>&lt;arch&gt;/&lt;version&gt;/packages</code> とバージョン番号に向けるよう更新します。
	デスクトップ向けフレーバーには <code>slitaz-handbook</code> を追加します。
</p>

<h3>6. ミラーパス</h3>

<p>
	両アーキテクチャで同じディレクトリ構成を作成します。
</p>

<pre>
&lt;arch&gt;/&lt;version&gt;/packages
&lt;arch&gt;/&lt;version&gt;/iso
</pre>

<h3>7. ビルドホスト上の安定版 cooker</h3>

<p>
	アーキテクチャごとに 1 つの安定版 cooker を用意します。パッケージとログを残すため、
	リリース時点で Cooking 用を複製して作成し、次の安定版リリース時に置き換えます。
	その後、次を設定します。
</p>

<ul>
	<li><code>wok-hg</code> クローンが <code>wok-stable</code> を pull するよう設定します。</li>
	<li><code>cook.conf</code> の <code>WOK_URL</code> と <code>FLAVORS_URL</code> に
		<code>-stable</code> リポジトリを指定します。</li>
	<li>cron を動作させ、パッケージを <code>&lt;arch&gt;/&lt;version&gt;/packages</code> へ同期します。</li>
</ul>

<h3>8. 安定版 ISO</h3>

<p>
	metier の stable チャネルにはリリース名が必要です。ミラー上の
	<code>&lt;arch&gt;/&lt;version&gt;</code> を参照し、リリース名に基づいたファイル名で
	出力します。
</p>

<pre>
$ metier build core-x86_64 --channel stable --release 5.1
  -&gt; slitaz-5.1-core-x86_64.iso
</pre>

<p>
	両アーキテクチャですべてのフレーバーをビルドし、Cooking セットと同様に検証したうえで、
	<code>.md5</code> とともに <code>&lt;arch&gt;/&lt;version&gt;/iso</code> へ公開します。
</p>

<h3>9. ウェブサイトと告知</h3>

<p>
	ダウンロードページ（<code>&lt;lang&gt;/get/index.php</code>）とホームページを更新し、
	ニュースがある言語ごとにニュースを公開したうえで、<a href="https://maille.slitaz.org/">フォーラム</a>、
	DistroWatch、SNS アカウントで告知します。
</p>

<h3>リマインダー</h3>

<ul>
	<li>流れは常に同じです。ローカルで receipt 作成・cook・commit・push を行い、
		ビルドホストがビルドして公開します。サーバー上で手作業編集や cook は行いません。</li>
	<li>サーバーへの書き込み（タグの push、リポジトリの差し替え、ミラーディレクトリ、cooker）は、
		リリースマネージャが 1 ステップずつ判断します。</li>
	<li>リリース後、wok-stable に入るのはセキュリティ修正とバグ修正のみです。
		新バージョンは Cooking へ進みます。</li>
	<li><code>slitaz-release &lt;version&gt;</code> が
		<code>Ready: stable &lt;version&gt;</code> を表示したらリリース完了です。</li>
</ul>

<h2 id="project">SliTaz ツールのリリース</h2>

<p>
	プロジェクトのツール（spk、cookutils、tazinst、metier など）は、Mercurial のタグ付けと
	receipt 更新によってリリースされます。ビルドホストは<strong>タグ</strong>のアーカイブ
	（hg.slitaz.org の <code>archive/$VERSION.tar.gz</code>）をビルドするため、
	タグ後のコミットは次のタグまで反映されません。以下は spk 4.8 の例です。
</p>

<pre>
$ cd spk
$ hg pull -u
  (ソース内のバージョンを更新して commit)
$ hg tag 4.8
$ hg push
</pre>

<p>
	続いて wok 内の receipt を更新し、ローカルで cook して push します。
</p>

<pre>
$ cd ../wok
$ hg pull -u
$ vi spk/receipt          # VERSION="4.8"
$ cook spk
$ hg commit -m "spk: update to 4.8"
$ hg push
</pre>

<p>
	<a href="https://cook.slitaz.org/">Cooker</a> がコミットを拾い、両アーキテクチャ向けに
	パッケージをビルドしてミラーへ公開します。ログはそちらで確認してください。
</p>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
