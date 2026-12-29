<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - フォージ</title>
	<meta name="description" content="SliTaz 共同開発：Mercurial、KISS、ガイドライン">
	<meta name="keywords" lang="ja" content="slitaz, devel, hg, mercurial, forge">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
</head>
<body>

<?php
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>Forge：私たちの開発スタイル</h2>

<ul>
	<li><a href="#kiss">KISS 原則と標準への準拠</a></li>
	<li><a href="#marmite">ビルドホストとミラー</a></li>
	<li><a href="#sshkey">SSH 鍵と開発者アカウント</a></li>
	<li><a href="#repos">Mercurial リポジトリ</a></li>
	<li><a href="#gui">C と GTK によるグラフィカルツール</a></li>
	<li><a href="#iconv">iconv() の実装</a></li>
	<li><a href="#pkgs">SliTaz パッケージのビルド</a></li>
	<li><a href="#website">ウェブサイト管理</a></li>
	<li><a href="#diff">diff と patch、パッチの送信</a></li>
</ul>

<h2 id="kiss">KISS 原則と標準への準拠</h2>

<p>
	シンプルさを保つこと：優れた標準に従い、高品質なドキュメントを丁寧に作成し、
	安定的で堅牢なシステムを提供しつつ、古い 32 ビット機でも十分軽く、
	新しいハードウェアでは RAM をユーザーに開放します。SliTaz のツールは
	POSIX シェルと C で書かれ、グラフィカルなものは GTK を用います。
	重複を避け、小さく考えることが基本です。
</p>

<h2 id="marmite">Marmite - ビルドホストとミラー</h2>

<p>
	各コントリビュータはプロジェクトサーバー上にアカウントを持つことができ、
	公開鍵認証のみの安全な SSH アクセス（パスワードなし）を利用できます。
	Marmite は SliTaz のビルドホストであり、公式パッケージミラー
	<a href="https://mirror.slitaz.org/">mirror.slitaz.org</a> をホストしています。
	ステータスページは <a href="https://marmite.slitaz.org/">marmite.slitaz.org</a> です。
	2026 年以降は従来の Tank サーバーに代わっています。
</p>

<h2 id="sshkey">SSH 鍵と開発者アカウント</h2>

<p>
	アカウントは管理者があなたの<strong>公開</strong> SSH 鍵から作成します。
	<em>自分の</em>マシンでモダンな ed25519 鍵ペアを生成してください。
</p>
<pre>
 $ ssh-keygen -t ed25519 -C "you@your-machine"
 $ cat ~/.ssh/id_ed25519.pub
</pre>
<p>
	SliTaz（dropbear）上では次のように実行します。
</p>
<pre>
 $ dropbearkey -t ed25519 -f ~/.ssh/id_dropbear
 $ dropbearkey -y -f ~/.ssh/id_dropbear | grep ^ssh-ed25519
</pre>
<p>
	<code>ssh-ed25519 AAAA…</code> の 1 行を管理者または開発者グループ
	（メーリングリストやフォーラム）へ送ってください。公開鍵は共有しても安全ですが、
	<strong>秘密鍵は決して自分のマシンから外に出さないでください</strong>。
</p>
<p>
	OpenSSH でアカウント作成後に、<code>~/.ssh/config</code> へ次を追加してください。
	SSH エージェントが立て続けに多くの鍵を提示すると、サーバー側でブロックされるためです。
</p>
<pre>
Host hg.slitaz.org marmite.slitaz.org
    User yourlogin
    IdentityFile ~/.ssh/id_ed25519
    IdentitiesOnly yes
</pre>
<p>
	SliTaz 標準の <code>ssh</code> である dropbear の場合は設定不要です。
	<code>~/.ssh/config</code> は読まれず、自動的に <code>~/.ssh/id_dropbear</code> が使われ、
	ログイン名は URL で指定します（<code>ssh://yourlogin@hg.slitaz.org/...</code>）。
</p>

<h2 id="repos">Mercurial リポジトリ</h2>

<p>
	SliTaz の Mercurial（Hg）リポジトリは、誰でも
	<a href="https://hg.slitaz.org/?sort=lastchange">https://hg.slitaz.org/</a>
	で閲覧・クローンできます。Mercurial は <code>spk-add mercurial</code> でインストールします。
</p>
<p>
	2026 年以降は書き込みアクセスが <strong>SSH のみ</strong>となり、従来のパスワード付き
	HTTPS プッシュは使えなくなりました。プッシュには開発者アカウントと SSH 鍵が必要です
	（<a href="#sshkey">SSH 鍵と開発者アカウント</a> を参照）。リポジトリの SSH URL は次の通りです。
</p>
<pre>
ssh://yourlogin@hg.slitaz.org//home/slitaz/repos/&lt;repo&gt;
</pre>
<p>
	<code>yourlogin</code> をアカウント名に、<code>&lt;repo&gt;</code> をリポジトリ名
	（wok、website、cookutils など）に置き換えてください。ホスト名直後の
	<strong>スラッシュ 2 本</strong>はサーバー上の絶対パスを示すため重要です。
</p>

<h3>~/.hgrc</h3>

<p>
	最初のコミット前に、個人の ~/.hgrc に名前とメールアドレスを設定してください。
	また、root で作業しないでください。
</p>
<pre>
[ui]
username = FirstName LastName &lt;you@example.com&gt;
</pre>

<h3>新規クローン：HTTPS で pull、SSH で push</h3>

<p>
	コア開発者が使っている構成です。pull は HTTPS で高速・匿名に保ち、
	push は鍵を使って SSH で行います。wok のクローン例：
</p>
<pre>
 $ hg clone https://hg.slitaz.org/wok
</pre>
<p>
	次にテキストエディタで <code>wok/.hg/hgrc</code> を開き、
	<code>[paths]</code> の下に <code>default-push</code> 行を追加します。
</p>
<pre>
[paths]
default = https://hg.slitaz.org/wok
default-push = ssh://yourlogin@hg.slitaz.org//home/slitaz/repos/wok
</pre>
<p>
	または SSH で直接クローンすることもできます。その場合 pull も push も SSH になり、追記は不要です。
</p>
<pre>
 $ hg clone ssh://yourlogin@hg.slitaz.org//home/slitaz/repos/wok
</pre>

<h3>既存クローン：push を SSH に切り替える</h3>

<p>
	SSH 移行前に作成したクローンを再取得する必要はありません。
	テキストエディタで <code>.hg/hgrc</code> を開いてください。
</p>
<ul>
	<li><code>default</code> 行は残す（<code>http://</code> または <code>https://</code> での pull は引き続き動作します）</li>
	<li>ユーザー名とパスワードが含まれている場合
		（<code>https://login:password@hg.slitaz.org/wok</code>）は削除する</li>
	<li>上記と同じ <code>default-push</code> 行を、対象リポジトリ名で追加する</li>
</ul>
<p>
	また、<code>~/.hgrc</code> に hg.slitaz.org 用の <code>[auth]</code> セクションや
	パスワードが残っていれば削除してください（現在は使われません）。
</p>

<h3>最初の push 前の確認</h3>

<pre>
 $ hg paths
 $ hg outgoing
</pre>
<p>
	<code>hg paths</code> は pull 用 URL（<code>default</code>）と push 用 URL
	（<code>default-push</code>）を表示します。<code>hg outgoing</code> は SSH で接続し、
	実際には push せずに push 予定のコミット一覧を表示します。初回接続時はサーバー鍵の
	確認が出るので yes と答えてください。鍵が拒否される場合は、アカウントや鍵がまだ
	反映されていません（<a href="#sshkey">SSH 鍵と開発者アカウント</a> を参照）。
</p>

<h3>任意：schemes ショートカット</h3>

<p>
	Mercurial 同梱の <code>schemes</code> 拡張を使うと SSH URL を短縮できます。
	~/.hgrc に次を追加してください。
</p>
<pre>
[extensions]
schemes =

[schemes]
slitaz = ssh://yourlogin@hg.slitaz.org//home/slitaz/repos/
</pre>
<p>
	これで <code>slitaz://wok</code> が wok の完全な SSH URL を表します。
	クローン時は必ず保存先ディレクトリを指定してください。指定しないと Mercurial は
	"empty destination path is not valid" で停止します。
</p>
<pre>
 $ hg clone slitaz://wok wok
</pre>
<p>
	この方法でクローンすると URL に <code>slitaz://wok/</code> が記録されるため、
	継続利用には拡張が必要です。HTTPS クローンで <code>default-push = slitaz://wok</code>
	と書くこともできます。
</p>

<h3>変更・コミット・プッシュ</h3>

<p>
	wok にディレクトリを移動します。<code>hg</code> コマンドを使うにはリポジトリ内にいる必要があります。
	全ログまたは直近ログを確認するには：
</p>
<pre>
 $ hg log
 $ hg log -l 1
</pre>
<p>1 つ以上のファイルを追加または変更してコミットします。</p>
<pre>
 $ hg add
 $ hg status
 $ hg commit -m "Log message..."
 $ hg log
</pre>
<p>
	まだ push していないローカルコミットであれば、<code>rollback</code> で取り消せます。
	push 前には必ず pull してください。
</p>
<pre>
 $ hg pull
 $ hg push
</pre>
<p>
	その間に他の誰かが push していた場合、pull で "run 'hg merge' to merge" と表示され、
	マージせずに push すると "push creates new remote head" で止まります。
	マージしてコミットし、その後 push してください。
</p>
<pre>
 $ hg merge
 $ hg commit -m "Merge"
 $ hg push
</pre>
<p>これで完了です。変更・コード・修正がサーバーに反映されました。</p>

<h3>ローカル wok の更新</h3>

<p>クローンを更新するには（変更を <em>pull</em> し、ファイルを更新します）：</p>
<pre>
 $ hg pull -u
</pre>

<h3>よく使うコマンド</h3>

<ul>
	<li><code>hg help</code> : コマンド一覧を表示します。</li>
	<li><code>hg rollback</code> : 直近のローカルコミットまたは pull を取り消します（push は不可）。</li>
	<li><code>hg log &lt;package&gt;</code> : パッケージのログを表示します。</li>
	<li><code>hg log -l 1</code> : 直近のログを表示します。</li>
	<li><code>hg paths</code> : pull 用および push 用の URL を表示します。</li>
</ul>

<h2 id="gui">C と GTK によるグラフィカルツール</h2>

<p>
	SliTaz のグラフィカルツールは C と GTK3 で書かれています（Cocon デスクトップ、
	spk-gui、TazHelper、filature-report など）。ロジックはコマンドラインツールや
	ライブラリに残し、GUI はその上の薄い層にしてください（trame のテキスト／GTK フロントエンドと同様）。
	古いツールは Gtkdialog、Yad、または TazPanel Web インターフェースを使っていましたが、
	新規コードには適しません。
</p>

<h2 id="iconv">iconv() の実装</h2>

<p>
	SliTaz は GNU glibc が提供する iconv() を使用します。<code>libiconv</code> を提供する
	パッケージは <code>glibc-locale</code> に含まれるライブラリを使う必要があります。
	そのため、SliTaz には（1.2 MB の）libiconv パッケージはもうありません。
</p>

<h2 id="pkgs">SliTaz パッケージのビルド</h2>

<p>
	公式ビルドは Cookutils スイートで行います。各 SliTaz システムにインストールされており、
	cook の使い方や spk パッケージマネージャ向け
	<a href="https://doc.slitaz.org/manuals/cookutils/cookutils.en.html">SliTaz パッケージの作成</a>
	のドキュメントがあります（パッケージは <code>.tazpkg</code> ファイルです）。
</p>
<p>
	各パッケージは wok 内の receipt からビルドされます。ローカルで <code>cook &lt;package&gt;</code>
	（root 権限）でテストし、<code>spk-add</code> でインストールしてください。push すると、
	ビルドホスト <a href="https://cook.slitaz.org/">cook.slitaz.org</a> が i486 と x86_64 向けに
	ビルドしてミラーへ公開します。receipt の書式は Wiki の
	<a href="https://wiki.slitaz.org/en/build/receipt">receipts</a> に記載されています。
	作業前に Cookutils と receipt のドキュメントを読むことが推奨されます。
</p>
<p>
	パッケージ選定では、タスクや機能ごとに 1 つ、つまりその分野で最も軽量で重複のないものを提供するのが基本です。
</p>

<h3 id="pkgs-naming">パッケージの命名規則</h3>

<p>
	多くの場合、パッケージ名はソースと同じですが、Python、Perl、PHP、Ruby、Lua のモジュールは例外です。
	たとえば、Python と XML で書かれた Kid テンプレートシステムを提供するパッケージは
	<code>python-kid</code> という名前になります。
</p>

<h2 id="website">ウェブサイト管理</h2>

<p>
	ウェブサイトは Mercurial リポジトリで管理されており、次でクローンできます。
</p>
<pre>
 $ hg clone https://hg.slitaz.org/website
</pre>
<p>
	push するには、wok と同様に（<a href="#repos">Mercurial リポジトリ</a> 参照）
	<code>website/.hg/hgrc</code> の <code>[paths]</code> の下に
	<code>default-push = ssh://yourlogin@hg.slitaz.org//home/slitaz/repos/website</code>
	を追加してください。
</p>

<h3>コーディングスタイル</h3>

<p>
	ページは言語ごとに 1 ディレクトリの PHP ファイルで、共通部分（ヘッダ、フッタ）は
	<code>lib/html/</code> にあります。HTML5、インデントはタブ。レベル 1 の見出しは先頭で 1 回のみ、
	レベル 2 が文書タイトル、レベル 3・4 を小見出しに使います。段落は <code>&lt;p&gt;&lt;/p&gt;</code>、
	段落内のコードは <code>&lt;code&gt;</code>、コマンドや端末出力は <code>&lt;pre&gt;</code> を使います。
	内部リンクは相対パスです。
</p>

<h2 id="diff">diff と patch</h2>

<p>
	<code>diff</code> と <code>patch</code> は、2 つのファイルの差分ファイルを作成・適用する
	コマンドラインツールです。テキストエディタで人間が読みやすい <code>diff</code> を作るには
	<code>-u</code> オプションを付けます。
</p>
<pre>
 $ diff -u file.orig file.new &gt; file.diff
</pre>
<p>パッチを適用するには：</p>
<pre>
 $ patch file.orig file.diff
</pre>

<h3 id="send-patch">パッチの送信</h3>

<p>
	まだ開発者アカウントがない場合は、ローカルクローンで変更をコミットし、Mercurial で
	エクスポートして <a href="https://filature.slitaz.org/bugs">Filature</a> のバグに添付してください。
	開発者がレビューし、あなたの名前付きで push します。
</p>
<pre>
 $ hg commit -m "Short description of the change"
 $ hg export -r tip &gt; my-change.patch
</pre>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
