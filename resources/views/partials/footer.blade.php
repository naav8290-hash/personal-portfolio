<footer class="site-footer footer-editorial">
  <div class="container footer-editorial-main">
    <div class="footer-editorial-identity">
      <a class="footer-editorial-monogram" href="#home" aria-label="Vina Nuraini — kembali ke beranda">
        <svg viewBox="0 0 96 144" aria-hidden="true">
          <path class="footer-monogram-frame" d="M48 12c17 0 31 13 31 30v59c0 17-14 31-31 31s-31-14-31-31V42c0-17 14-30 31-30Z"/>
          <path class="footer-monogram-star" d="m48 1 2.4 8.2L58 12l-7.6 2.6L48 23l-2.5-8.4L38 12l7.5-2.8L48 1Zm0 120 2.4 8.2L58 132l-7.6 2.6L48 143l-2.5-8.4L38 132l7.5-2.8L48 121Z"/>
          <text class="footer-monogram-letters" x="48" y="89">VJ</text>
        </svg>
      </a>
      <div class="footer-editorial-name-group">
        <p class="footer-editorial-name">Vina Nuraini</p>
        <p class="footer-editorial-tagline">Pelajar RPL <span aria-hidden="true">&amp;</span> Creative Enthusiast</p>
      </div>
    </div>

    <div class="footer-editorial-groups">
      <nav class="footer-editorial-nav" aria-label="Menu footer">
        <h2>Menu</h2>
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#skills">Skills</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>

      <nav class="footer-editorial-nav" aria-label="Explore">
        <h2>Explore</h2>
        <ul>
          <li><a href="#journey">My Journey</a></li>
          <li><button type="button" data-open-project="peterp-phi-docs" aria-haspopup="dialog">Documentation</button></li>
          <li><a href="{{ $contact['github'] }}" target="_blank" rel="noopener noreferrer">GitHub</a></li>
        </ul>
      </nav>
    </div>

    <nav class="footer-editorial-socials" aria-label="Media sosial">
      <a href="{{ $contact['github'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub, buka di tab baru">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5a9.5 9.5 0 0 0-3 18.51c.47.09.65-.2.65-.46v-1.66c-2.65.58-3.21-1.12-3.21-1.12-.43-1.1-1.06-1.4-1.06-1.4-.87-.6.07-.59.07-.59.96.07 1.46.99 1.46.99.85 1.46 2.23 1.04 2.78.8.09-.62.33-1.04.6-1.28-2.12-.24-4.35-1.06-4.35-4.72 0-1.04.37-1.89.98-2.56-.1-.24-.43-1.21.09-2.53 0 0 .8-.26 2.61.98a9.1 9.1 0 0 1 4.76 0c1.81-1.24 2.61-.98 2.61-.98.52 1.32.19 2.29.1 2.53.6.67.97 1.52.97 2.56 0 3.67-2.24 4.47-4.37 4.71.35.3.65.88.65 1.78v2.49c0 .26.17.56.65.46A9.5 9.5 0 0 0 12 2.5Z"/></svg>
      </a>
      <a href="{{ $contact['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram, buka di tab baru">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.2" y="3.2" width="17.6" height="17.6" rx="5.2"/><circle cx="12" cy="12" r="4.1"/><circle class="footer-editorial-social-dot" cx="17.7" cy="6.7" r="1"/></svg>
      </a>
    </nav>
  </div>

  <div class="container footer-editorial-divider" aria-hidden="true"><span>✦</span></div>

  <div class="container footer-editorial-bottom">
    <p>© Vina Nuraini <span data-year>2026</span>. All Rights Reserved.</p>
    <a href="#home">Kembali ke atas <span aria-hidden="true">↑</span></a>
  </div>
</footer>
