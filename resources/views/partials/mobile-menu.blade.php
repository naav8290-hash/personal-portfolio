<div class="mobile-menu" id="mobile-menu" data-mobile-menu aria-hidden="true" inert>
  <nav class="mobile-nav container" aria-label="Navigasi seluler">
    <p class="mobile-nav-title" aria-hidden="true">Indeks</p>
    <ul>
      @foreach ($nav as $item)
        <li>
          <a
            href="#{{ $item['id'] }}"
            data-mobile-link
          ><span class="mobile-index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><span class="mobile-label">{{ $item['label'] }}</span></a>
        </li>
      @endforeach
    </ul>
  </nav>
  <div class="mobile-menu-footer container">
    <a class="mobile-contact-cta" href="#contact" data-mobile-link>
      Hubungi Saya
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
        <path d="M2 8h11M9 3.5 13.5 8 9 12.5" stroke="currentColor" stroke-width="1.3"/>
      </svg>
    </a>
    <div class="mobile-socials">
      <a href="{{ $contact['instagram'] }}" target="_blank" rel="noopener noreferrer">Instagram</a>
      <a href="{{ $contact['github'] }}" target="_blank" rel="noopener noreferrer">GitHub</a>
    </div>
  </div>
</div>
