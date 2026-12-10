@php $__tg = empty($round) ? \W5D\Integrations::tracking(\W5D\Integrations::path()) : null; @endphp
@if($__tg)
  {{-- Google tag / Tag Manager / Google Ads / Meta Pixel: written into the static HTML so Tag Assistant and Google's tag checkers can find them. tags-boot.js (external, CSP-safe) runs first and sets Consent Mode to "denied" until the visitor accepts the cookie notice. --}}
  <script src="{{ asset('js/tags-boot.js') }}" data-w5d-tags="{{ json_encode($__tg, JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"></script>
  @foreach(\W5D\Integrations::tagScripts($__tg) as $__tu)
  <script async src="{{ $__tu }}"></script>
  @endforeach
@endif
