<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SnapInsta.fun – Baixar vídeos, fotos e reels do Instagram</title>
<meta name="description" content="Baixe vídeos, fotos e reels públicos do Instagram em alta qualidade. Grátis, sem registo.">
<link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
<header><a class="logo" href="/">Snap<span>Insta</span>.fun</a></header>
<main>
  <section class="hero">
    <h1>Baixar vídeos, fotos e Reels do Instagram</h1>
    <p>Cole o link de um post público e baixe em segundos.</p>
    <form id="form" data-extract="{{ route('extract') }}" data-dl="{{ route('dl') }}">
      <input id="url" type="url" required placeholder="https://www.instagram.com/reel/..." autocomplete="off">
      <button type="button" id="paste">Colar</button>
      <button type="submit" id="go">Baixar</button>
    </form>
    <p id="msg" role="alert"></p>
    <div id="result"></div>
  </section>
  <section class="how">
    <h2>Como usar</h2>
    <ol>
      <li>Abra o Instagram e copie o link do post, reel ou vídeo.</li>
      <li>Cole-o na caixa acima e clique em <b>Baixar</b>.</li>
      <li>Escolha o ficheiro e guarde no dispositivo.</li>
    </ol>
    <h2>Perguntas frequentes</h2>
    <details><summary>Funciona com contas privadas?</summary><p>Não. Apenas conteúdo público.</p></details>
    <details><summary>É grátis?</summary><p>Sim, sem registo.</p></details>
    <details><summary>Posso reutilizar o conteúdo?</summary><p>Respeite os direitos de autor: baixe apenas o que tem permissão para usar.</p></details>
  </section>
</main>
<footer>SnapInsta.fun não é afiliado ao Instagram ou à Meta. Use apenas conteúdo a que tem direito.</footer>
<script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
