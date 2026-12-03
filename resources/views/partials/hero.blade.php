<section class="hero hero--cover" id="home" data-section aria-labelledby="hero-title">
  <div class="hero-cover-backdrop" aria-hidden="true">
    <img
      src="{{ versioned_asset('assets/img/hero-cinematic-bg.webp') }}"
      alt=""
      width="1672"
      height="941"
      loading="eager"
      fetchpriority="high"
      decoding="async"
    >
    <span class="hero-cover-backdrop-shade"></span>
  </div>
  <div class="container hero-cover-inner">
    <div class="hero-cover-mast">
      <p>Edisi Cetak <span aria-hidden="true">—</span> No. 01</p>
      <p>Banjar, Jawa Barat <span aria-hidden="true">·</span> 2026</p>
    </div>

    <div class="hero-cover-grid">
      <div class="hero-cover-head">
        <p class="hero-cover-crumb" data-reveal>
          Beranda
          <span class="hero-cover-crumb-line" aria-hidden="true"></span>
        </p>

        <h1 class="hero-cover-title" id="hero-title">
          <span class="hero-cover-line" data-reveal style="--reveal-delay: 0.04s">Membangun</span>
          <span class="hero-cover-line" data-reveal style="--reveal-delay: 0.12s">web dengan</span>
          <span class="hero-cover-line hero-cover-line--em" data-reveal style="--reveal-delay: 0.2s">makna.</span>
        </h1>

        <nav class="hero-cover-index" data-reveal style="--reveal-delay: 0.24s" aria-label="Daftar isi edisi">
          <p class="hero-cover-index-title">Dalam edisi ini</p>
          <ol>
            @foreach ($nav as $item)
              <li>
                <a href="#{{ $item['id'] }}">
                  <span aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                  {{ $item['label'] }}
                </a>
              </li>
            @endforeach
          </ol>
        </nav>
      </div>

      <figure class="hero-cover-plate" data-reveal style="--reveal-delay: 0.16s">
        <div class="hero-cover-frame">
          <span class="hero-cover-tag" aria-hidden="true">Plat 01</span>
          <img
            src="{{ versioned_asset('assets/img/vina-cover-1152.webp') }}"
            srcset="{{ versioned_asset('assets/img/vina-cover-640.webp') }} 640w, {{ versioned_asset('assets/img/vina-cover-1152.webp') }} 1152w"
            sizes="(min-width: 900px) 400px, 90vw"
            alt="Potret editorial Vina Nuraini"
            width="1152"
            height="1728"
            loading="eager"
            fetchpriority="high"
            decoding="async"
          >
        </div>
        <figcaption class="hero-cover-caption">
          <span><span class="num" aria-hidden="true">01</span> Potret — Vina Nuraini</span>
          <span>Banjar · 2026</span>
        </figcaption>
      </figure>

      <div class="hero-cover-body">
        <p class="hero-cover-desc" data-reveal style="--reveal-delay: 0.26s">
          Pelajar Rekayasa Perangkat Lunak di SMKN 3 Banjar, berfokus pada
          pengembangan web dengan ketertarikan pada desain antarmuka dan multimedia.
        </p>

        <div class="hero-cover-actions" data-reveal style="--reveal-delay: 0.34s">
          <a class="hero-cover-cta" href="#projects">
            Lihat Project
            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.3"/>
            </svg>
          </a>
          <a class="hero-cover-link" href="#about">
            Tentang Saya
            <svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true">
              <path d="M4 12 12 4M6 4h6v6" stroke="currentColor" stroke-width="1.2"/>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <div class="hero-cover-foot">
      <div class="hero-cover-field" data-reveal style="--reveal-delay: 0.42s">
        <div class="hero-cover-field-body">
          <p class="hero-cover-field-label">Bidang yang saya pelajari</p>
          <p class="hero-cover-field-list">RPL · Desain · Multimedia · Komunikasi</p>
        </div>
      </div>

      <div class="hero-cover-social" data-reveal style="--reveal-delay: 0.48s">
        <a href="{{ $contact['github'] }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub (buka di tab baru)">
          <span class="hero-social-icon icon-github" aria-hidden="true"></span>
        </a>
        <a href="{{ $contact['instagram'] }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram (buka di tab baru)">
          <span class="hero-social-icon icon-instagram" aria-hidden="true"></span>
        </a>
      </div>

      <a class="hero-cover-scroll" href="#about" data-reveal style="--reveal-delay: 0.54s">
        <span>Gulir</span>
        <span class="hero-cover-scroll-line" aria-hidden="true"></span>
      </a>
    </div>
  </div>
</section>
