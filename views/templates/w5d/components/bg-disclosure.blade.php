@php $state = (string)\W5D\Variables::get('bg.site_state'); @endphp
<aside class="rounded-2xl border border-brand-500/40 bg-brand-500/10 p-5 max-w-4xl" role="note" data-bg-disclosure>
  <p class="font-display font-semibold flex items-center gap-2 text-brand-700 dark:text-brand-300">{{ icon('scale', 'w-5 h-5') }} {{ __('bg.disclosure_title') }}</p>
  <p class="mt-2 text-sm text-slate-700 dark:text-slate-300">{{ \W5D\SiteMessages::html('group_footer') }}</p>
  <p class="mt-3 text-xs text-slate-600 dark:text-slate-400">{{ __('bg.state_label') }} <strong>{{ __('bg.state_' . ($state === 'open' ? 'open' : 'coming')) }}</strong>. {{ __('bg.state_note_' . ($state === 'open' ? 'open' : 'coming')) }}</p>
  @if($state === 'open')<a class="btn-link mt-3" rel="noopener" href="https://businesses.group">{{ __('bg.visit') }} {{ icon('arrow-right', 'w-4 h-4 rtl:rotate-180') }}</a>@endif
</aside>
