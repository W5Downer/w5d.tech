@php
  $nav = \W5D\Content::get('nav', 'main') ?? ['items' => []];
  $macros = \W5D\Content::all('macros');
  $here = $canonicalPath ?? '/';
  $hereN = rtrim($here, '/') ?: '/';
  // Longest-match wins: exact link hit => aria-current="page"; a section/prefix hit marks the parent item.
  $navBest = -1; $navBestLen = 0; $navExact = null;
  foreach ($nav['items'] as $ni => $nitem) {
    $cands = [];
    if (!empty($nitem['active_prefix'])) $cands[] = [rtrim($nitem['active_prefix'], '/'), false];
    foreach ($nitem['groups'] ?? [] as $ng) {
      foreach ($ng['items'] ?? [] as $nl) { $cands[] = [rtrim($nl['href'], '/') ?: '/', true]; }
      if (($ng['each'] ?? '') === 'macros') $cands[] = ['/macro-works', false];
    }
    foreach ($cands as [$cp, $isLink]) {
      if ($cp === '' || $cp === '/') continue;
      $hit = $hereN === $cp || str_starts_with($hereN . '/', $cp . '/');
      if ($hit && (strlen($cp) > $navBestLen || ($hereN === $cp && $navExact === null && strlen($cp) >= $navBestLen))) {
        $navBest = $ni; $navBestLen = strlen($cp); if ($hereN === $cp) $navExact = $ni;
      }
    }
  }
  if ($navExact !== null) $navBest = $navExact;
  $hc = \W5D\Cta::for($here);
  $navLinkOn = function (string $href) use ($hereN, $navBest, $navBestLen): string {
    $h = rtrim($href, '/') ?: '/';
    return $hereN === $h ? 'page' : ($h !== '/' && str_starts_with($hereN . '/', $h . '/') ? 'true' : '');
  };
@endphp
<header class="fixed top-0 inset-x-0 z-50">
  <div class="max-w-[96rem] mx-auto px-3 sm:px-6 xl:px-4 mt-3">
    <nav class="nav-solid rounded-2xl flex items-center justify-between gap-1 min-[400px]:gap-3 px-2 min-[400px]:px-4 sm:px-6 py-3" aria-label="Primary">
      <a href="{{ url('/') }}" class="flex flex-row items-center gap-2 shrink-0 whitespace-nowrap" aria-label="W5D">
        <img src="{{ asset('images/logo.svg') }}" alt="" width="40" height="19" class="h-8 w-auto shrink-0" decoding="async">
        <span class="font-display font-bold text-lg tracking-tight text-slate-900 dark:text-white">W5D</span>
      </a>

      <ul data-mega-host class="hidden xl:flex items-center gap-2 2xl:gap-3 text-sm font-medium whitespace-nowrap min-w-0">
        @foreach($nav['items'] as $ni => $item)
          <li data-mega-trigger @if($ni === $navBest) data-active @endif>
            <button type="button" class="inline-flex items-center gap-1 py-2 px-1.5 whitespace-nowrap hover:text-brand-500 transition" aria-expanded="false" aria-haspopup="true" @if($ni === $navBest) aria-current="{{ $navExact === $ni ? 'page' : 'true' }}" @endif>
              {{ t($item['label']) }} {{ icon('chevron-down', 'w-4 h-4 opacity-60') }}
            </button>
            <div data-mega-panel class="menu-panel mega-panel absolute inset-x-0 top-full pt-2 z-50" aria-hidden="true">
              <div class="mega-surface shadow-2xl whitespace-normal">
              <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 grid gap-8 items-start {{ !empty($item['promo']) ? 'grid-cols-[minmax(0,1fr)_minmax(0,1fr)_16rem]' : 'grid-cols-2' }}">
                @foreach($item['groups'] as $g)
                  <div>
                    <p class="text-[0.68rem] uppercase tracking-[0.18em] text-slate-600 dark:text-slate-400 mb-2 font-semibold">{{ t($g['heading']) }}</p>
                    <ul class="space-y-1">
                      @php
                        $links = $g['items'] ?? [];
                        if (($g['each'] ?? '') === 'macros') {
                          $links = [];
                          foreach ($macros as $m) $links[] = ['icon' => $m['icon'], 'label' => $m['name'], 'desc' => $m['tagline'], 'href' => '/macro-works/' . $m['slug'] . '/'];
                        }
                        // the promo card of this menu already links here: show the destination once on the desktop panel
                        if (!empty($item['promo']['href'])) $links = array_values(array_filter($links, fn($x) => ($x['href'] ?? '') !== $item['promo']['href']));
                      @endphp
                      @foreach($links as $l)
                        <li>
                          @php $lon = $navLinkOn($l['href']); @endphp
                          <a href="{{ link_to($l['href']) }}" @if($lon !== '') data-active-link aria-current="{{ $lon }}" @endif class="flex items-start gap-3 rounded-xl px-3 py-2 hover:bg-brand-500/10 transition">
                            <span class="mt-0.5 text-brand-500">{{ icon($l['icon'], 'w-5 h-5') }}</span>
                            <span class="min-w-0 flex-1 whitespace-normal break-words"><span class="block font-semibold text-slate-900 dark:text-white">{{ t($l['label']) }}</span>
                            <span class="block text-xs leading-snug text-slate-600 dark:text-slate-400 whitespace-normal">{{ t($l['desc']) }}</span></span>
                          </a>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
                @if(!empty($item['promo']))
                  @php $pon = $navLinkOn($item['promo']['href']); @endphp
                  <a href="{{ link_to($item['promo']['href']) }}" @if($pon !== '') data-active-link aria-current="{{ $pon }}" @endif class="rounded-xl p-4 text-white on-grad block self-stretch" style="--grad: var(--g-{{ $item['promo']['gradient'] ?? 'technology' }})">
                    <span class="tier-badge">{{ t($item['promo']['tag']) }}</span>
                    <span class="block font-display font-bold text-lg mt-2">{{ t($item['promo']['title']) }}</span>
                    <span class="block text-sm mt-1 opacity-90">{{ t($item['promo']['body']) }}</span>
                  </a>
                @endif
              </div>
              </div>
            </div>
          </li>
        @endforeach
      </ul>

      @php
        $acctUser = \W5D\Account::user();
        $ownerIn = \W5D\Auth::check();
        $signedIn = $acctUser !== null || $ownerIn;
        $unread = \W5D\Account::unread();
      @endphp
      <div class="flex items-center xl:shrink-0 gap-0.5 min-[400px]:gap-1.5 sm:gap-2">
        @if(\W5D\Social::enabled())
        <button type="button" data-aside-open="aside-share" class="max-[399px]:hidden btn-ghost rounded-lg w-9 h-9 min-[400px]:w-10 min-[400px]:h-10 inline-flex items-center justify-center" aria-label="{{ __('share.open') }}" aria-controls="aside-share" aria-haspopup="dialog">{{ icon('share-2', 'w-5 h-5') }}</button>
        @endif
        <button type="button" data-quick-open class="max-lg:hidden xl:max-[1359px]:hidden btn-ghost rounded-lg w-9 h-9 min-[400px]:w-10 min-[400px]:h-10 inline-flex items-center justify-center" aria-label="{{ __('ux.find') }}" title="{{ __('ux.find_hint') }}">{{ icon('search', 'w-5 h-5') }}</button>
        <button type="button" data-aside-open="aside-user" class="btn-ghost relative rounded-lg w-9 h-9 min-[400px]:w-10 min-[400px]:h-10 inline-flex items-center justify-center {{ $signedIn ? 'text-brand-500' : '' }}" aria-label="{{ __('nav.user') }}" aria-controls="aside-user" aria-haspopup="dialog">
          {{ icon($signedIn ? 'circle-user' : 'user-round', 'w-5 h-5') }}
          @if($unread > 0)<span class="absolute -top-0.5 -end-0.5 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full bg-pink-500 text-white text-[0.65rem] font-bold leading-[1.1rem] text-center">{{ $unread > 9 ? '9+' : $unread }}</span>@elseif($signedIn)<span class="absolute top-1.5 end-1.5 w-2 h-2 rounded-full bg-emerald-400 ring-2 ring-white dark:ring-ink-900"></span>@endif
        </button>
        <button type="button" data-aside-open="aside-lang" class="btn-ghost rounded-lg h-9 min-[400px]:h-10 px-1.5 min-[400px]:px-3 inline-flex items-center gap-1 text-sm" aria-label="{{ __('nav.language') }}">
          {{ icon('languages', 'w-5 h-5') }}<span class="uppercase text-xs font-bold max-[359px]:hidden">{{ lang() }}</span>
        </button>
        <button type="button" data-theme-toggle class="btn-ghost rounded-lg w-9 h-9 min-[400px]:w-10 min-[400px]:h-10 inline-flex items-center justify-center" aria-label="{{ __('nav.theme') }}">
          <span data-theme-icon="sun">{{ icon('sun', 'w-5 h-5') }}</span>
          <span data-theme-icon="moon" class="hidden">{{ icon('moon', 'w-5 h-5') }}</span>
        </button>
        @if(!$signedIn)<a href="{{ url('/account/login/') }}" data-auth-open="login" class="hidden md:inline-flex xl:hidden btn-ghost text-sm !py-2 !px-3 whitespace-nowrap">{{ __('ux.sign_in') }}</a>@endif
        <a href="{{ link_to($hc['href']) }}" data-cta="{{ $hc['key'] }}" class="hidden sm:inline-flex xl:max-[1535px]:hidden btn-focus text-sm !py-2 !px-4 whitespace-nowrap">{{ $hc['label'] }} {{ icon('arrow-right', 'w-4 h-4 rtl-flip') }}</a>
        <button type="button" data-mobile-toggle class="xl:hidden btn-ghost rounded-lg w-9 h-9 min-[400px]:w-10 min-[400px]:h-10 inline-flex items-center justify-center" aria-label="{{ __('nav.menu') }}" aria-expanded="false" aria-controls="mobileMenu">{{ icon('menu', 'w-5 h-5') }}</button>
      </div>
    </nav>

    <div id="mobileMenu" class="menu-panel xl:hidden nav-solid rounded-2xl mt-2" aria-hidden="true">
      <div class="mm-inner p-3 max-h-[calc(100dvh-9rem)] overflow-y-auto overscroll-contain">
        @if(!$signedIn)<div class="grid grid-cols-2 gap-2 mb-3"><a class="btn-ghost justify-center" href="{{ url('/account/login/') }}" data-auth-open="login">{{ __('ux.sign_in') }}</a><a class="btn-ghost justify-center" href="{{ url('/account/register/') }}" data-auth-open="register">{{ __('ux.sign_up') }}</a></div>@endif
        @foreach($nav['items'] as $ni => $item)
          @php
            $secLinks = [];
            foreach ($item['groups'] as $g) {
              $links = $g['items'] ?? [];
              if (($g['each'] ?? '') === 'macros') { $links = []; foreach ($macros as $m) $links[] = ['icon' => $m['icon'], 'label' => $m['name'], 'desc' => $m['tagline'] ?? null, 'href' => '/macro-works/' . $m['slug'] . '/']; }
              // the drawer always ends with the page button: do not list the same destination twice
              $links = array_values(array_filter($links, fn($x) => ($x['href'] ?? '') !== $hc['href']));
              if ($links) $secLinks[] = ['heading' => $g['heading'], 'links' => $links];
            }
            $secOpen = $ni === $navBest;
          @endphp
          <section class="mm-sec {{ $secOpen ? 'is-current' : '' }}" data-mm-sec>
            <button type="button" class="mm-head" data-mm-head aria-expanded="{{ $secOpen ? 'true' : 'false' }}" aria-controls="mm-body-{{ $ni }}" @if($ni === $navBest) aria-current="{{ $navExact === $ni ? 'page' : 'true' }}" @endif>
              <span class="mm-title">{{ t($item['label']) }}</span>
              {{ icon('chevron-down', 'mm-chev w-5 h-5') }}
            </button>
            <div id="mm-body-{{ $ni }}" class="mm-body {{ $secOpen ? 'is-open' : '' }}" data-mm-body>
              <div class="mm-body-in">
                @foreach($secLinks as $sg)
                  @if(count($secLinks) > 1)<p class="mm-group">{{ t($sg['heading']) }}</p>@endif
                  @foreach($sg['links'] as $l)
                    @php $lon = $navLinkOn($l['href']); @endphp
                    <a href="{{ link_to($l['href']) }}" @if($lon !== '') data-active-link aria-current="{{ $lon }}" @endif class="mm-link">
                      <span class="mm-ico">{{ icon($l['icon'], 'w-5 h-5') }}</span>
                      <span class="mm-txt"><span class="mm-lbl">{{ t($l['label']) }}</span>@if(!empty($l['desc']))<span class="mm-desc">{{ t($l['desc']) }}</span>@endif</span>
                    </a>
                  @endforeach
                @endforeach
              </div>
            </div>
          </section>
        @endforeach
        <a href="{{ link_to($hc['href']) }}" data-cta="{{ $hc['key'] }}" class="btn-focus mt-3 w-full justify-center">{{ $hc['label'] }}</a>
      </div>
    </div>
  </div>
</header>
