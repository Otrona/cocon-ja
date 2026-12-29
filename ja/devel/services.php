<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<title>SliTaz - サービス</title>
	<meta name="description" content="SliTaz コントリビュータ向けサービス：メール、個人ページなど">
	<meta name="keywords" lang="ja" content="slitaz, devel, services, mail, webmail, people">
	<meta name="author" content="Christophe Lincoln">
	<?php include("../../lib/html/meta-link.html"); ?>
</head>
<body>

<?php
include("../../lib/i18n-translations.php");
include("../../lib/html/header.html");
?>

<article class="content">

<h2>コントリビュータ向けサービス</h2>

<p>
	SliTaz はコントリビュータ向けに、SliTaz が稼働する自社サーバー上で各種サービスを運用しています。
	アカウントは SSH 鍵をもとに管理者が作成します（<a href="forge.php#sshkey">SSH 鍵と開発者アカウント</a>を参照）。
	<a href="index.php#slitaz-core">Signal グループ</a>またはフォーラムでお問い合わせください。
</p>

<p>アカウント不要の公開サービス：</p>

<ul>
	<li><a href="https://hg.slitaz.org/">hg.slitaz.org</a> - Mercurial
		リポジトリ（wok、ツール群、ウェブサイト）。</li>
	<li><a href="https://cook.slitaz.org/">cook.slitaz.org</a> - ビルドホスト。
		Cooking の状態やビルドログを確認し、push したものがビルドされたか確かめられます。</li>
	<li><a href="https://mirror.slitaz.org/">mirror.slitaz.org</a> -
		パッケージと ISO。</li>
	<li><a href="https://lab.slitaz.org/">lab.slitaz.org</a> - 開発者向けテスト ISO。</li>
	<li><a href="https://doc.slitaz.org/">doc.slitaz.org</a> および
		<a href="https://wiki.slitaz.org/">wiki.slitaz.org</a> - マニュアルと
		コミュニティ Wiki。</li>
	<li><a href="https://maille.slitaz.org/">maille.slitaz.org</a> - フォーラム。</li>
</ul>

<p>アカウントが必要なサービス：</p>

<ul>
	<li><a href="#mail">Mail - @slitaz.org アドレス。</a></li>
	<li><a href="#people">People - 個人用 Web 領域。</a></li>
	<li><a href="#filature">Filature - バグ、レポート、ディスカッション。</a></li>
</ul>

<h2 id="mail">Mail</h2>

<p>
	コントリビュータは <code>@slitaz.org</code> アドレスを取得できます。サーバー上のメールボックスとして
	利用することも、既存アドレスへのシンプルな転送として設定することも可能です。
	本サービスは Marmite 上で Stalwart により稼働しています。
</p>

<h3>Webmail</h3>

<p>
	ブラウザからメールの送受信や連絡先・カレンダーの管理を行えます：
	<a href="https://mail.slitaz.org/webmail/">mail.slitaz.org/webmail</a>。
	<code>you@slitaz.org</code> のようにフルアドレスでサインインしてください。
</p>

<h3>パスワードとセキュリティ</h3>

<p>
	アカウント管理画面は
	<a href="https://mail.slitaz.org/account/">mail.slitaz.org/account</a> です。
	管理者から渡されたパスワードの変更（初回ログイン時に必ず実施してください）、
	二要素認証の有効化、メールクライアント用アプリパスワードの作成を行います。
</p>

<h3>メールクライアント</h3>

<p>
	Thunderbird、K-9 / Thunderbird for Android、iOS Mail などは以下の設定で利用できます。
	ユーザー名は常にフルアドレスを指定してください。
</p>

<pre>
 Incoming  IMAP  mail.slitaz.org  port 993  SSL/TLS
 Outgoing  SMTP  mail.slitaz.org  port 465  SSL/TLS
 Auth      normal password (or an app password)
</pre>

<p>
	<code>@slitaz.org</code> からのメールは DKIM で署名され、SPF と DMARC で保護されています。
	別のプロバイダ経由ではなく、必ず当サーバー経由で送信してください。拒否されたり迷惑メール扱いされたりするおそれがあります。
</p>

<h2 id="people">People</h2>

<p>
	プロジェクトサーバーにアカウントを持つ開発者は、
	<a href="https://people.slitaz.org/">people.slitaz.org</a> に個人用 Web 領域を持てます。
	アカウントの <code>~/Public</code> ディレクトリに静的ファイル（HTML、画像、tarball など）を置くと、
	<code>https://people.slitaz.org/~login/</code> で公開されます。一覧ページは自動生成されます。
	静的コンテンツのみ対応しており、PHP や CGI は使えません。
</p>

<h2 id="filature">Filature</h2>

<p>
	<a href="https://filature.slitaz.org/">filature.slitaz.org</a> は SliTaz の開発者プラットフォームです。
	公開部分はアカウント不要で、全 Mercurial リポジトリの最新コミット、バグトラッカー、
	テスターから送られたレポート、開発ニュースを閲覧できます。
</p>

<h3>バグとテストレポート</h3>

<p>
	テスターは Cooking ISO 上で TazHelper を実行します。システムを確認し、短いチェックリストに沿って案内したうえで、
	匿名のレポートを Filature へ送信します。開発者は各レポートを確認してテスターに質問し、
	実際の不具合をバグとして登録します。コミットメッセージに <code>fix #1234</code> と書いて
	hg.slitaz.org へ push すると、バグ 1234 がクローズされます。
</p>

<h3>ディスカッションとニュース</h3>

<p>
	開発者はグループスレッドやプライベートメッセージを共有し、Web または <code>fil</code> コマンドから
	閲覧・返信できます。プッシュ通知は
	<a href="https://ntfy.slitaz.org/">ntfy.slitaz.org</a> で受け取れます。ニュースページには
	開発ニュースとコミットの週次サマリーが掲載されます。
</p>

<p>
	開発者アカウントはプロジェクトサーバー上の developers グループ所属アカウントと共通で、
	追加のパスワードは不要です。<code>fil login</code> を実行するとブラウザでセッションが開きます。
</p>

</article>

<?php include("../../lib/html/footer.html"); ?>

</body>
</html>
