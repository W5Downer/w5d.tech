<x-section :d="$d" pad="py-10">
  @if(!empty($d['body']))<p class="max-w-3xl mb-5 text-slate-700 dark:text-slate-300">{{ rich($d['body']) }}</p>@endif
  <x-bg-disclosure />
  <x-ctas :list="$d['ctas'] ?? []" />
</x-section>
