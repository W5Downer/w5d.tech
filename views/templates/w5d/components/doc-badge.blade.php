@props(['kind' => 'status', 'value' => ''])
@php
  $labels = [
    'status' => ['draft' => tr3('Draft', 'Brouillon', 'مسودة'), 'review' => tr3('Under review', 'En revue', 'قيد المراجعة'), 'owner_approval' => tr3('Owner approval required', 'Approbation du propriétaire requise', 'بانتظار اعتماد المالك'),
      'approved' => tr3('Approved', 'Approuvé', 'معتمد'), 'published' => tr3('Published', 'Publié', 'منشور'), 'superseded' => tr3('Superseded', 'Remplacé', 'مُستبدل'), 'archived' => tr3('Archived', 'Archivé', 'مؤرشف')],
    'vis' => ['public' => tr3('Public', 'Public', 'عام'), 'account' => tr3('Signed-in accounts', 'Comptes connectés', 'الحسابات المسجّلة'), 'customer' => tr3('Customers', 'Clients', 'العملاء'), 'team' => tr3('Team', 'Équipe', 'الفريق'), 'owner' => tr3('Owner only', 'Propriétaire uniquement', 'المالك فقط')],
  ];
@endphp
<span class="tier-badge">{{ $labels[$kind][$value] ?? $value }}</span>
