@php $__int = \W5D\Integrations::pageConfig(); $__cap = $__int['captcha'] ?? null; @endphp
@if($__cap)
  <script src="{{ asset('js/integrations.js') }}" data-w5d-int="{{ json_encode(['captcha' => $__cap], JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}" defer></script>
@endif
