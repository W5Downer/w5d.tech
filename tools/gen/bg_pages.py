#!/usr/bin/env python3
"""Generates the W5D pages about Businesses.group (docs/businesses-group-website-build-prompt.md, Part A + the pyramid model of file 00).
Re-runnable: python3 tools/gen/bg_pages.py   Writes data/content/pages/businesses-group*.json and the P4 block of partners.json."""
import json, os
R = os.path.join(os.path.dirname(__file__), '..', '..')
P = os.path.join(R, 'data/content/pages')
def T(en, fr, ar): return {'en': en, 'fr': fr, 'ar': ar}
def w(slug, title, desc, sections):
    json.dump({'slug': slug, 'title': title, 'description': desc, 'sections': sections}, open(f'{P}/{slug}.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    print('wrote', slug)
DIS = lambda i: {'type': 'bg-disclosure', 'id': i, 'tier': 'e', 'focus': 4}
def cta(i, title, body, label, href, style='peak', grad='built'):
    return {'type': 'cta', 'id': i, 'gradient': grad, 'title': title, 'body': body, 'ctas': [{'label': label, 'href': href, 'style': style, 'arrow': True}]}
LIMITS = T('Reality today: one developer in Tunisia, no certified experts yet. No job, income or return is promised. Businesses.group is {{ bg.site_state_label }}.',
           'Réalité aujourd’hui : un développeur en Tunisie, aucun expert certifié pour l’instant. Aucun emploi, revenu ou rendement n’est promis. Businesses.group est {{ bg.site_state_label }}.',
           'الواقع اليوم: مطوّر واحد في تونس ولا خبراء معتمدون بعد. لا وعد بوظيفة أو دخل أو عائد. حالة Businesses.group: {{ bg.site_state_label }}.')
def hero(i, eyebrow, title, lead, ctas=None, note=None):
    h = {'type': 'hero', 'id': i, 'variant': 'classic', 'gradient': 'built', 'icon': 'network', 'eyebrow': eyebrow, 'title': title, 'lead': lead}
    if ctas: h['ctas'] = ctas
    if note: h['note'] = note
    return h
EB = T('Businesses.group', 'Businesses.group', 'Businesses.group')
LNK = lambda lbl, href, style='ghost': {'label': lbl, 'href': href, 'style': style, 'arrow': True}

# ---------------------------------------------------------------- P1 hub
w('businesses-group', T('W5D and Businesses.group', 'W5D et Businesses.group', 'W5D وBusinesses.group'),
  T('How W5D relates to Businesses.group: a member that aims at the Founder level, a possible partner, and what none of this means.',
    'Comment W5D se rattache à Businesses.group : un membre qui vise le niveau Fondateur, un partenaire possible, et ce que cela ne signifie pas.',
    'كيف ترتبط W5D بمنصة Businesses.group: عضو يستهدف مستوى المؤسس، وشريك محتمل، وما لا تعنيه هذه العلاقة.'), [
  hero('bg-hero', EB, T('W5D and Businesses.group. **Three relations, said plainly.**', 'W5D et Businesses.group. **Trois liens, dits simplement.**', 'W5D وBusinesses.group. **ثلاث علاقات بوضوح.**'),
       T('Businesses.group is a separate platform where businesses complete each other, organised as a pyramid. W5D is one of its members and has a stated goal: reach the Founder level by solving other businesses’ problems. This page explains how, and what it does not mean.',
         'Businesses.group est une plateforme distincte où les entreprises se complètent, organisée en pyramide. W5D en est un membre et s’est fixé un objectif : atteindre le niveau Fondateur en résolvant les problèmes d’autres entreprises. Cette page explique comment, et ce que cela ne signifie pas.',
         'Businesses.group منصة مستقلة تُكمِّل فيها الأعمال بعضها وتنتظم في هرم. W5D أحد أعضائها ولها هدف معلن: بلوغ مستوى المؤسس بحل مشكلات أعمال أخرى. تشرح هذه الصفحة كيف، وما لا تعنيه العلاقة.'),
       [LNK(T('Read the limits', 'Lire les limites', 'اقرأ الحدود'), '/businesses-group/limits/', 'peak'), LNK(T('See W5D’s categories', 'Voir les catégories de W5D', 'اطّلع على فئات W5D'), '/businesses-group/services/')], LIMITS),
  {'type': 'cards', 'id': 'bg-relations', 'tier': 'i', 'focus': 4, 'cols': 4,
   'title': T('Four pages, four questions', 'Quatre pages, quatre questions', 'أربع صفحات وأربعة أسئلة'),
   'items': [
     {'icon': 'crown', 'href': '/businesses-group/founder/', 'title': T('Founder: a goal and a seat', 'Fondateur : un objectif et un siège', 'المؤسس: هدف ومقعد'),
      'body': T('The Founder level is where W5D wants to go. The founding seat of category C01 is a different, time-limited thing.', 'Le niveau Fondateur est la destination de W5D. Le siège fondateur de la catégorie C01 est autre chose, limité dans le temps.', 'مستوى المؤسس هو وجهة W5D. أما مقعد التأسيس لفئة C01 فشيء آخر محدود بالزمن.'), 'cta': T('Read', 'Lire', 'اقرأ')},
     {'icon': 'handshake', 'href': '/businesses-group/partner/', 'title': T('Partner: work with W5D', 'Partenaire : travailler avec W5D', 'الشريك: اعمل مع W5D'),
      'body': T('How another business can propose an exchange to W5D, using only services whose status permits it.', 'Comment une autre entreprise peut proposer un échange à W5D, avec les seuls services dont le statut le permet.', 'كيف تقترح شركة أخرى تبادلًا مع W5D، بالخدمات التي تسمح بها حالتها فقط.'), 'cta': T('Read', 'Lire', 'اقرأ')},
     {'icon': 'id-card', 'href': '/businesses-group/member/', 'title': T('Member: W5D’s profile', 'Membre : le profil de W5D', 'العضو: ملف W5D'),
      'body': T('The same fields as every business: categories, capabilities, needs, verification state, affiliation badge.', 'Les mêmes champs que toute entreprise : catégories, capacités, besoins, état de vérification, badge d’affiliation.', 'الحقول نفسها لكل شركة: الفئات والقدرات والاحتياجات وحالة التحقق وشارة الانتساب.'), 'cta': T('Read', 'Lire', 'اقرأ')},
     {'icon': 'triangle', 'href': '/businesses-group/pyramid/', 'title': T('The pyramid', 'La pyramide', 'الهرم'),
      'body': T('Member, Leader, Partner, Founder: how a business climbs, and where W5D stands today.', 'Membre, Leader, Partenaire, Fondateur : comment une entreprise monte, et où en est W5D aujourd’hui.', 'عضو وقائد وشريك ومؤسس: كيف ترتقي الشركة، وأين تقف W5D اليوم.'), 'cta': T('Read', 'Lire', 'اقرأ')},
   ]},
  DIS('bg-disclosure'),
  cta('bg-final', T('Start with the **limits.**', 'Commencez par **les limites.**', 'ابدأ **بالحدود.**'), T('Two minutes, plain words, nothing promised.', 'Deux minutes, des mots simples, rien de promis.', 'دقيقتان بكلمات بسيطة ولا وعود.'),
      T('Read the limits', 'Lire les limites', 'اقرأ الحدود'), '/businesses-group/limits/'),
])

# ---------------------------------------------------------------- P2 founder
w('businesses-group-founder', T('W5D and the Founder level', 'W5D et le niveau Fondateur', 'W5D ومستوى المؤسس'),
  T('W5D’s goal is the Founder level of the Businesses.group pyramid. A goal is not a status. The founding seat of category C01 is a separate, time-limited matter.',
    'L’objectif de W5D est le niveau Fondateur de la pyramide de Businesses.group. Un objectif n’est pas un statut. Le siège fondateur de la catégorie C01 est une question distincte, limitée dans le temps.',
    'هدف W5D هو مستوى المؤسس في هرم Businesses.group. الهدف ليس صفة قائمة. ومقعد التأسيس لفئة C01 مسألة منفصلة ومحدودة بالزمن.'), [
  hero('bgf-hero', EB, T('The Founder level. **A goal, not a crown.**', 'Le niveau Fondateur. **Un objectif, pas une couronne.**', 'مستوى المؤسس. **هدف لا تاج.**'),
       T('W5D starts at {{ bg.w5d_level_label }} and works toward the {{ bg.w5d_goal_label }} tier by resolving other businesses’ problems, sharing solutions and exchanging services and tools. It gets no shortcut.',
         'W5D commence au niveau {{ bg.w5d_level_label }} et vise le palier {{ bg.w5d_goal_label }} en résolvant les problèmes d’autres entreprises, en partageant des solutions et en échangeant des services et des outils. Elle n’a aucun raccourci.',
         'تبدأ W5D من مستوى {{ bg.w5d_level_label }} وتسعى إلى مرتبة {{ bg.w5d_goal_label }} بحل مشكلات أعمال أخرى ومشاركة الحلول وتبادل الخدمات والأدوات. ولا اختصار لها.'),
       [LNK(T('See the pyramid', 'Voir la pyramide', 'اطّلع على الهرم'), '/businesses-group/pyramid/', 'peak')], LIMITS),
  {'type': 'definitions', 'id': 'bgf-two', 'tier': 'i', 'focus': 4, 'title': T('Two different things that share a word', 'Deux choses différentes qui partagent un mot', 'أمران مختلفان يتشاركان كلمة'),
   'items': [
     {'term': T('Founder level (the goal)', 'Niveau Fondateur (l’objectif)', 'مستوى المؤسس (الهدف)'), 'def': T('The top tier of the pyramid. Any business can reach it, only by confirmed evidence. W5D’s current level is {{ bg.w5d_level_label }}; the goal is {{ bg.w5d_goal_label }}.', 'Le palier supérieur de la pyramide. Toute entreprise peut l’atteindre, uniquement par des preuves confirmées. Le niveau actuel de W5D est {{ bg.w5d_level_label }} ; l’objectif est {{ bg.w5d_goal_label }}.', 'المرتبة العليا في الهرم. يمكن لأي شركة بلوغها بأدلة مؤكدة فقط. مستوى W5D الحالي {{ bg.w5d_level_label }} والهدف {{ bg.w5d_goal_label }}.')},
     {'term': T('Founding seat of C01 (a programme)', 'Siège fondateur de C01 (un programme)', 'مقعد التأسيس لفئة C01 (برنامج)'), 'def': T('One time-limited seat per category. Reservation expires and unused seats are released publicly. It gives a badge and a number, and nothing else. State today: {{ bg.founding_state_label }}.', 'Un siège limité dans le temps par catégorie. La réservation expire et les sièges inutilisés sont libérés publiquement. Il donne un badge et un numéro, et rien d’autre. État aujourd’hui : {{ bg.founding_state_label }}.', 'مقعد محدود بالزمن لكل فئة. ينتهي الحجز وتُعاد المقاعد غير المستعملة علنًا. يمنح شارة ورقمًا ولا شيء غير ذلك. الحالة اليوم: {{ bg.founding_state_label }}.')},
     {'term': T('What W5D is not', 'Ce que W5D n’est pas', 'ما ليست عليه W5D'), 'def': T('W5D is not described here as the legal operator of Businesses.group. The operator is a separate entity, named only when its legal notice is published.', 'W5D n’est pas présentée ici comme l’opérateur juridique de Businesses.group. L’opérateur est une entité distincte, nommée seulement quand son avis légal est publié.', 'لا تُعرَّف W5D هنا بأنها المشغّل القانوني لـ Businesses.group. المشغّل كيان مستقل لا يُسمّى إلا عند نشر إشعاره القانوني.')},
   ]},
  {'type': 'steps', 'id': 'bgf-path', 'tier': 'i', 'focus': 3, 'title': T('W5D’s plan for the climb', 'Le plan de W5D pour monter', 'خطة W5D للارتقاء'),
   'lead': T('These are plans, labelled as plans. Nothing below has happened yet.', 'Ce sont des plans, présentés comme tels. Rien de ce qui suit n’a encore eu lieu.', 'هذه خطط وهي معنونة كخطط. لا شيء مما يلي قد حدث بعد.'),
   'items': [
     {'title': T('Resolve problems', 'Résoudre des problèmes', 'حل المشكلات'), 'body': T('Offer help on small businesses’ software problems in Tunisia; record each closed problem with the owner’s confirmation.', 'Proposer de l’aide sur les problèmes logiciels de petites entreprises en Tunisie ; enregistrer chaque problème clos avec la confirmation de son propriétaire.', 'تقديم المساعدة في مشكلات البرمجيات لدى الأعمال الصغيرة في تونس وتسجيل كل مشكلة مُغلقة بتأكيد صاحبها.')},
     {'title': T('Share solutions', 'Partager des solutions', 'مشاركة الحلول'), 'body': T('Publish checklists and templates from W5D’s own delivery work in the commons library, only what can be reused.', 'Publier dans la bibliothèque commune des listes de contrôle et des modèles issus du travail de W5D, seulement ce qui est réutilisable.', 'نشر قوائم تحقق ونماذج من عمل W5D في المكتبة المشتركة، وما يمكن إعادة استعماله فقط.')},
     {'title': T('Exchange services and tools', 'Échanger services et outils', 'تبادل الخدمات والأدوات'), 'body': T('Hand over documented scripts and tools; give services only when their status permits it.', 'Remettre des scripts et outils documentés ; ne fournir des services que si leur statut le permet.', 'تسليم نصوص وأدوات موثقة؛ وعدم تقديم خدمة إلا إذا سمحت بها حالتها.')},
     {'title': T('Be reviewed like everyone', 'Être évaluée comme tout le monde', 'الخضوع للمراجعة كغيرها'), 'body': T('Tier-up decisions come from a reviewer of another business; W5D’s own reviewers are excluded by a conflict-of-interest block.', 'Les décisions de changement de palier viennent d’un évaluateur d’une autre entreprise ; les évaluateurs de W5D sont exclus par un blocage des conflits d’intérêts.', 'تصدر قرارات الارتقاء من مراجع من شركة أخرى، ويُستبعد مراجعو W5D بقاعدة منع تعارض المصالح.')},
   ]},
  {'type': 'prose', 'id': 'bgf-honest', 'tier': 'i', 'focus': 2, 'title': T('What is not on this page', 'Ce qui n’est pas sur cette page', 'ما ليس في هذه الصفحة'),
   'paragraphs': [T('Founding seat number: assigned by the platform when it opens. Not yet assigned. No member count, no “first”, no “leading”, no “largest”, and no biography used as a credential.', 'Numéro de siège fondateur : attribué par la plateforme à son ouverture. Pas encore attribué. Aucun nombre de membres, aucun « premier », aucun « leader », aucun « plus grand », et aucune biographie utilisée comme titre.', 'رقم مقعد التأسيس: تمنحه المنصة عند افتتاحها. لم يُمنح بعد. لا عدد أعضاء ولا «الأول» ولا «الرائد» ولا «الأكبر» ولا سيرة تُستعمل كشهادة.')]},
  DIS('bgf-disclosure'),
  cta('bgf-final', T('See how the **pyramid** works.', 'Voyez comment fonctionne **la pyramide.**', 'اطّلع على طريقة عمل **الهرم.**'), T('Evidence, not payment.', 'Des preuves, pas un paiement.', 'أدلة لا مال.'), T('Open the pyramid', 'Ouvrir la pyramide', 'افتح الهرم'), '/businesses-group/pyramid/'),
])

# ---------------------------------------------------------------- P3 partner
w('businesses-group-partner', T('Work with W5D through Businesses.group', 'Travaillez avec W5D via Businesses.group', 'اعمل مع W5D عبر Businesses.group'),
  T('How another business can propose an exchange to W5D on Businesses.group, and what W5D can offer today.', 'Comment une autre entreprise peut proposer un échange à W5D sur Businesses.group, et ce que W5D peut offrir aujourd’hui.', 'كيف تقترح شركة أخرى تبادلًا مع W5D على Businesses.group، وما تستطيع W5D تقديمه اليوم.'), [
  hero('bgp-hero', EB, T('Work with W5D **through Businesses.group.**', 'Travaillez avec W5D **via Businesses.group.**', 'اعمل مع W5D **عبر Businesses.group.**'),
       T('Four ways to transact exist on the platform. W5D can only offer what its service status allows, and today that list is short.', 'Quatre façons de transiger existent sur la plateforme. W5D ne peut offrir que ce que le statut de ses services permet, et cette liste est courte aujourd’hui.', 'توجد أربع طرق للتعامل على المنصة. ولا تقدّم W5D إلا ما تسمح به حالة خدماتها، وهذه القائمة قصيرة اليوم.'),
       [LNK(T('See W5D’s services and categories', 'Voir les services et catégories de W5D', 'اطّلع على خدمات W5D وفئاتها'), '/businesses-group/services/', 'peak')], LIMITS),
  {'type': 'cards', 'id': 'bgp-models', 'tier': 'i', 'focus': 4, 'cols': 4, 'title': T('Four ways to transact', 'Quatre façons de transiger', 'أربع طرق للتعامل'),
   'items': [
     {'icon': 'repeat', 'title': T('Direct reciprocal', 'Réciprocité directe', 'تبادل مباشر'), 'body': T('Two businesses exchange services or tools with each other.', 'Deux entreprises s’échangent des services ou des outils.', 'شركتان تتبادلان الخدمات أو الأدوات.')},
     {'icon': 'share-2', 'title': T('Multilateral', 'Multilatéral', 'متعدد الأطراف'), 'body': T('Three or more businesses close a loop of contributions.', 'Trois entreprises ou plus bouclent un cycle de contributions.', 'ثلاث شركات أو أكثر تُغلق حلقة من المساهمات.')},
     {'icon': 'blend', 'title': T('Hybrid', 'Hybride', 'مختلط'), 'body': T('Part non-cash exchange, part money.', 'Une part d’échange non monétaire, une part en argent.', 'جزء تبادل غير نقدي وجزء مال.')},
     {'icon': 'receipt', 'title': T('Conventional', 'Conventionnel', 'تجاري تقليدي'), 'body': T('An ordinary commercial transaction, recorded on the platform.', 'Une transaction commerciale ordinaire, enregistrée sur la plateforme.', 'معاملة تجارية عادية تُسجَّل على المنصة.')},
   ], 'ctas': []},
  {'type': 'bg-crosswalk', 'id': 'bgp-offer', 'mode': 'offer', 'tier': 'i', 'focus': 5, 'title': T('What W5D can offer today', 'Ce que W5D peut offrir aujourd’hui', 'ما تستطيع W5D تقديمه اليوم'),
   'lead': T('Computed from the service catalogue: only services with the status Available on request or Delivered with evidence appear here.', 'Calculé à partir du catalogue de services : seuls les services au statut Disponible sur demande ou Livrée avec preuves apparaissent ici.', 'محسوب من كتالوج الخدمات: لا تظهر هنا إلا الخدمات بحالة «متاحة عند الطلب» أو «نُفِّذت بأدلة».'),
   'empty': T('No service is available on request yet.', 'Aucun service n’est encore disponible sur demande.', 'لا توجد خدمة متاحة عند الطلب بعد.')},
  {'type': 'steps', 'id': 'bgp-how', 'tier': 'i', 'focus': 3, 'title': T('How a request starts', 'Comment démarre une demande', 'كيف يبدأ الطلب'),
   'items': [
     {'title': T('Check the status', 'Vérifier le statut', 'تحقق من الحالة'), 'body': T('Only an offerable service can be proposed. Planned services cannot.', 'Seul un service proposable peut être proposé. Les services planifiés ne le peuvent pas.', 'لا يُقترح إلا ما كان قابلًا للعرض. والخدمات المخطط لها لا تُقترح.')},
     {'title': T('One door per job', 'Une porte par mission', 'باب واحد لكل مهمة'), 'body': T('Use either the Businesses.group exchange proposal or the W5D engagement flow, never both for the same job.', 'Utilisez soit la proposition d’échange de Businesses.group, soit le parcours de mission de W5D, jamais les deux pour la même mission.', 'استعمل إما اقتراح التبادل في Businesses.group أو مسار التعاقد في W5D، ولا تجمع بينهما للمهمة نفسها.')},
     {'title': T('Regulated activity: ask a member', 'Activité réglementée : demandez à un membre', 'نشاط منظّم: اسأل عضوًا'), 'body': T('For work W5D does not deliver, ask a licensed member in that category. W5D only refers or coordinates.', 'Pour ce que W5D ne livre pas, demandez à un membre agréé de la catégorie. W5D se limite à orienter ou coordonner.', 'لما لا تنفذه W5D اسأل عضوًا مرخّصًا في تلك الفئة. تكتفي W5D بالإحالة أو التنسيق.')},
   ]},
  {'type': 'notice', 'id': 'bgp-limits', 'tier': 'e', 'focus': 3, 'title': T('No internal currency', 'Pas de monnaie interne', 'لا عملة داخلية'),
   'items': [T('No internal currency. No transferable credits. W5D’s own part, price and payment rules apply to W5D services and are not Businesses.group rules.', 'Pas de monnaie interne. Pas de crédits transférables. Les règles de parts, de prix et de paiement de W5D s’appliquent aux services de W5D ; ce ne sont pas des règles de Businesses.group.', 'لا عملة داخلية ولا أرصدة قابلة للتحويل. قواعد W5D للأجزاء والأسعار والدفع تخص خدمات W5D وليست قواعد Businesses.group.'),
             T('Recording an exchange does not make it enforceable or tax-exempt.', 'Enregistrer un échange ne le rend ni exécutoire ni exonéré d’impôt.', 'تسجيل التبادل لا يجعله ملزمًا ولا معفى من الضريبة.')]},
  DIS('bgp-disclosure'),
  cta('bgp-final', T('Tell us the **problem.**', 'Décrivez-nous **le problème.**', 'أخبرنا **بالمشكلة.**'), T('A scoping call is free and starts the W5D flow, not a Businesses.group exchange.', 'Un entretien de cadrage est gratuit et lance le parcours W5D, pas un échange Businesses.group.', 'مكالمة تحديد النطاق مجانية وتبدأ مسار W5D لا تبادلًا على Businesses.group.'),
      T('Open the partners desk', 'Ouvrir le bureau des partenaires', 'افتح مكتب الشركاء'), '/partners/'),
])

# ---------------------------------------------------------------- P5 member
w('businesses-group-member', T('W5D as a member: profile, categories, status', 'W5D comme membre : profil, catégories, statut', 'W5D كعضو: الملف والفئات والحالة'),
  T('W5D’s member profile on Businesses.group: the same fields as every business.', 'Le profil de membre de W5D sur Businesses.group : les mêmes champs que toute entreprise.', 'ملف W5D كعضو في Businesses.group: الحقول نفسها لكل شركة.'), [
  hero('bgm-hero', EB, T('W5D as a member. **Same fields as everyone.**', 'W5D comme membre. **Les mêmes champs que tous.**', 'W5D كعضو. **الحقول نفسها كغيرها.**'),
       T('The profile below is what W5D declares. The platform shows it with an operator-affiliated badge, always, and with no ranking or fee advantage.', 'Le profil ci-dessous est ce que W5D déclare. La plateforme l’affiche avec un badge d’affiliation à l’opérateur, toujours, sans avantage de classement ni de frais.', 'الملف أدناه هو ما تعلنه W5D. تعرضه المنصة دائمًا بشارة الانتساب إلى المشغّل، دون أفضلية في الترتيب أو الرسوم.'), None, LIMITS),
  {'type': 'table', 'id': 'bgm-profile', 'tier': 'i', 'focus': 5, 'title': T('The profile', 'Le profil', 'الملف'),
   'columns': [T('Field', 'Champ', 'الحقل'), T('Value', 'Valeur', 'القيمة')],
   'rows': [
     [T('Primary category', 'Catégorie principale', 'الفئة الرئيسية'), T('{{ bg.w5d_primary }} Software Development', '{{ bg.w5d_primary }} Développement logiciel', '{{ bg.w5d_primary }} تطوير البرمجيات')],
     [T('Secondary categories', 'Catégories secondaires', 'الفئات الثانوية'), T('{{ bg.w5d_secondary }}', '{{ bg.w5d_secondary }}', '{{ bg.w5d_secondary }}')],
     [T('Pyramid level today', 'Niveau dans la pyramide aujourd’hui', 'المستوى في الهرم اليوم'), T('{{ bg.w5d_level_label }}. Goal: {{ bg.w5d_goal_label }}.', '{{ bg.w5d_level_label }}. Objectif : {{ bg.w5d_goal_label }}.', '{{ bg.w5d_level_label }}. الهدف: {{ bg.w5d_goal_label }}.')],
     [T('Business type', 'Type d’entreprise', 'نوع النشاط'), T('Platform business and consultancy (declared by W5D)', 'Entreprise de plateforme et conseil (déclaré par W5D)', 'نشاط منصّة واستشارات (بإعلان من W5D)')],
     [T('Capabilities', 'Capacités', 'القدرات'), T('Computed from catalogue rows above Planned: {{ bg.offered }} today. Not yet evidenced.', 'Calculées à partir des lignes du catalogue au-dessus de Planifiée : {{ bg.offered }} aujourd’hui. Pas encore prouvées.', 'محسوبة من صفوف الكتالوج الأعلى من «مخطط لها»: {{ bg.offered }} اليوم. لم تُثبت بعد.')],
     [T('Needs', 'Besoins', 'الاحتياجات'), T('Written by the owner; empty until written.', 'Rédigés par le propriétaire ; vides tant qu’ils ne sont pas rédigés.', 'يكتبها المالك وهي فارغة حتى تُكتب.')],
     [T('Verification', 'Vérification', 'التحقق'), T('Not yet verified. Read from Businesses.group once it is open.', 'Pas encore vérifiée. Lue depuis Businesses.group une fois ouverte.', 'لم يُتحقق منها بعد. تُقرأ من Businesses.group بعد افتتاحها.')],
     [T('Operator affiliation', 'Affiliation à l’opérateur', 'الانتساب إلى المشغّل'), T('Operator-affiliated member badge, always shown', 'Badge de membre affilié à l’opérateur, toujours affiché', 'شارة عضو منتسب إلى المشغّل تُعرض دائمًا')],
     [T('Languages', 'Langues', 'اللغات'), T('English, French, Arabic', 'Anglais, français, arabe', 'الإنجليزية والفرنسية والعربية')],
     [T('Location', 'Lieu', 'الموقع'), T('{{ company.country }}', '{{ company.country }}', '{{ company.country }}')],
   ], 'note': T('Figures as of {{ dates.as_of }}. The profile is a declaration by W5D; it becomes a verified fact only when Businesses.group verifies it.', 'Chiffres au {{ dates.as_of }}. Le profil est une déclaration de W5D ; il ne devient un fait vérifié que lorsque Businesses.group le vérifie.', 'الأرقام بتاريخ {{ dates.as_of }}. الملف إعلان من W5D ولا يصير حقيقة موثّقة إلا إذا تحققت منه Businesses.group.')},
  DIS('bgm-disclosure'),
  cta('bgm-final', T('See the **services** behind the categories.', 'Voyez les **services** derrière les catégories.', 'اطّلع على **الخدمات** خلف الفئات.'), T('Each row carries its status.', 'Chaque ligne porte son statut.', 'كل صف يحمل حالته.'), T('Open the crosswalk', 'Ouvrir la correspondance', 'افتح جدول التصنيف'), '/businesses-group/services/'),
])

# ---------------------------------------------------------------- P6 services
w('businesses-group-services', T('Which W5D services belong to which category', 'Quels services de W5D relèvent de quelle catégorie', 'أي خدمات W5D تتبع أي فئة'),
  T('W5D’s services against the Businesses.group categories, each with its status.', 'Les services de W5D face aux catégories de Businesses.group, chacun avec son statut.', 'خدمات W5D مقابل فئات Businesses.group وكل منها بحالته.'), [
  hero('bgs-hero', EB, T('Where each W5D service belongs. **With its status.**', 'Où se place chaque service de W5D. **Avec son statut.**', 'أين تقع كل خدمة من W5D. **مع حالتها.**'),
       T('{{ bg.touched }} of the {{ bg.categories_total }} categories are touched by a W5D service; the others belong to Businesses.group members, not to W5D. These numbers are computed, not typed.', '{{ bg.touched }} des {{ bg.categories_total }} catégories sont touchées par un service de W5D ; les autres appartiennent aux membres de Businesses.group, pas à W5D. Ces nombres sont calculés, pas saisis.', 'تمسّ خدمة من W5D عدد {{ bg.touched }} من أصل {{ bg.categories_total }} فئة؛ والبقية تخص أعضاء Businesses.group لا W5D. هذه الأرقام محسوبة لا مكتوبة.'), None, LIMITS),
  {'type': 'bg-crosswalk', 'id': 'bgs-table', 'mode': 'all', 'tier': 'i', 'focus': 5, 'title': T('The crosswalk', 'La correspondance', 'جدول التصنيف'),
   'note': T('Every row is declared by W5D and can be changed from the owner dashboard. {{ bg.regulated }} services touch regulated professions and show Referral or coordination only. No row says “available” unless its status says so. Taxonomy version {{ bg.taxonomy_version }}.', 'Chaque ligne est déclarée par W5D et modifiable depuis le tableau de bord du propriétaire. {{ bg.regulated }} services touchent des professions réglementées et affichent Orientation ou coordination seulement. Aucune ligne ne dit « disponible » sans que son statut le dise. Taxonomie version {{ bg.taxonomy_version }}.', 'كل صف بإعلان من W5D ويمكن تعديله من لوحة المالك. تمسّ {{ bg.regulated }} خدمة مهنًا منظّمة وتظهر «إحالة أو تنسيق فقط». لا يقول أي صف «متاحة» ما لم تقل حالته ذلك. إصدار التصنيف {{ bg.taxonomy_version }}.')},
  DIS('bgs-disclosure'),
  cta('bgs-final', T('Read **what this does not mean.**', 'Lisez **ce que cela ne signifie pas.**', 'اقرأ **ما لا يعنيه هذا.**'), T('Plain bullets, three languages.', 'Des points simples, trois langues.', 'نقاط بسيطة بثلاث لغات.'), T('Read the limits', 'Lire les limites', 'اقرأ الحدود'), '/businesses-group/limits/'),
])

# ---------------------------------------------------------------- P7 limits
w('businesses-group-limits', T('What this relationship does not mean', 'Ce que ce lien ne signifie pas', 'ما لا تعنيه هذه العلاقة'),
  T('The limits of W5D’s relationship with Businesses.group, in plain words.', 'Les limites du lien entre W5D et Businesses.group, en mots simples.', 'حدود علاقة W5D بـ Businesses.group بكلمات بسيطة.'), [
  hero('bgl-hero', EB, T('What this relationship **does not mean.**', 'Ce que ce lien **ne signifie pas.**', 'ما **لا تعنيه** هذه العلاقة.'), T('Seven plain statements. They apply to every page about Businesses.group on this site.', 'Sept énoncés simples. Ils s’appliquent à toute page sur Businesses.group de ce site.', 'سبعة بيانات بسيطة. تسري على كل صفحة عن Businesses.group في هذا الموقع.'), None, LIMITS),
  {'type': 'prose', 'id': 'bgl-list', 'tier': 'e', 'focus': 5, 'title': T('The limits', 'Les limites', 'الحدود'),
   'list': [
     T('W5D is not the legal operator of Businesses.group unless and until a page says so.', 'W5D n’est pas l’opérateur juridique de Businesses.group tant qu’une page ne le dit pas.', 'W5D ليست المشغّل القانوني لـ Businesses.group ما لم تُعلن صفحة ذلك.'),
     T('Membership gives no priority in ranking, visibility, fees, verification or disputes.', 'L’adhésion ne donne aucune priorité de classement, de visibilité, de frais, de vérification ni de litiges.', 'العضوية لا تمنح أولوية في الترتيب أو الظهور أو الرسوم أو التحقق أو النزاعات.'),
     T('A level in the pyramid is earned by confirmed evidence only. It is never bought, and W5D’s goal of the Founder tier is a goal, not a status.', 'Un niveau dans la pyramide se gagne uniquement par des preuves confirmées. Il ne s’achète jamais, et l’objectif de W5D, le palier Fondateur, est un objectif et non un statut.', 'المستوى في الهرم يُكتسب بأدلة مؤكدة فقط ولا يُشترى، وهدف W5D بلوغ مرتبة المؤسس هدف لا صفة قائمة.'),
     T('A recorded exchange is not automatically enforceable or tax-exempt.', 'Un échange enregistré n’est ni automatiquement exécutoire ni exonéré d’impôt.', 'التبادل المسجّل ليس ملزمًا تلقائيًا ولا معفى من الضريبة.'),
     T('Businesses.group has no internal currency and no transferable credits. Pyramid points are not a currency.', 'Businesses.group n’a ni monnaie interne ni crédits transférables. Les points de la pyramide ne sont pas une monnaie.', 'لا عملة داخلية ولا أرصدة قابلة للتحويل في Businesses.group. ونقاط الهرم ليست عملة.'),
     T('W5D’s services follow W5D’s status labels.', 'Les services de W5D suivent les libellés de statut de W5D.', 'خدمات W5D تتبع تسميات الحالة لدى W5D.'),
     T('The registration status of any entity is shown in its own legal notice.', 'Le statut d’immatriculation de toute entité figure dans son propre avis légal.', 'تُعرض حالة تسجيل أي كيان في إشعاره القانوني الخاص.'),
   ]},
  DIS('bgl-disclosure'),
  cta('bgl-final', T('Back to **the hub.**', 'Retour **au hub.**', 'العودة **إلى الصفحة الرئيسية للعلاقة.**'), T('Three relations and the pyramid.', 'Trois liens et la pyramide.', 'ثلاث علاقات والهرم.'), T('Open the hub', 'Ouvrir le hub', 'افتح الصفحة'), '/businesses-group/'),
])

# ---------------------------------------------------------------- P8 pyramid
tier = lambda ic, en, fr, ar, ben, bfr, bar: {'icon': ic, 'title': T(en, fr, ar), 'body': T(ben, bfr, bar)}
w('businesses-group-pyramid', T('The Businesses.group pyramid', 'La pyramide de Businesses.group', 'هرم Businesses.group'),
  T('Member, Leader, Partner, Founder: how a business moves up the Businesses.group pyramid, and where W5D stands.', 'Membre, Leader, Partenaire, Fondateur : comment une entreprise monte dans la pyramide de Businesses.group, et où en est W5D.', 'عضو وقائد وشريك ومؤسس: كيف ترتقي الشركة في هرم Businesses.group وأين تقف W5D.'), [
  hero('bgy-hero', EB, T('A pyramid of businesses. **Climbed by solving problems.**', 'Une pyramide d’entreprises. **Gravie en résolvant des problèmes.**', 'هرم من الأعمال. **يُصعد بحل المشكلات.**'),
       T('Every business starts as a Member. It moves up by resolving other businesses’ complex problems, sharing ideas and solutions, and exchanging services and tools; never by paying.', 'Toute entreprise commence comme Membre. Elle monte en résolvant les problèmes complexes d’autres entreprises, en partageant idées et solutions, et en échangeant services et outils ; jamais en payant.', 'تبدأ كل شركة عضوًا. وترتقي بحل المشكلات المعقدة لدى أعمال أخرى ومشاركة الأفكار والحلول وتبادل الخدمات والأدوات؛ لا بالدفع أبدًا.'),
       [LNK(T('W5D’s place in it', 'La place de W5D', 'موقع W5D فيه'), '/businesses-group/founder/', 'peak')], LIMITS),
  {'type': 'kpis', 'id': 'bgy-kpis', 'tier': 'i', 'focus': 4, 'title': T('The shape, computed from settings', 'La forme, calculée depuis les paramètres', 'الشكل محسوبًا من الإعدادات'),
   'items': [
     {'value': '{{ bg.tiers }}', 'label': T('tiers', 'paliers', 'مراتب')}, {'value': '{{ bg.levels_per_tier }}', 'label': T('levels in each tier', 'niveaux par palier', 'مستويات في كل مرتبة')},
     {'value': '{{ bg.levels_total }}', 'label': T('levels in total', 'niveaux au total', 'مستوى في المجموع')}, {'value': 0, 'label': T('ways to buy a level', 'façons d’acheter un niveau', 'طرق لشراء مستوى'), 'zero_label': T('None', 'Aucune', 'لا توجد')},
   ]},
  {'type': 'cards', 'id': 'bgy-tiers', 'tier': 'i', 'focus': 5, 'cols': 4, 'title': T('Four tiers', 'Quatre paliers', 'أربع مراتب'),
   'items': [
     tier('user', 'Member', 'Membre', 'عضو', 'Takes part, declares capabilities and needs, completes first exchanges. “I can do this, and I need that.”', 'Participe, déclare capacités et besoins, réalise ses premiers échanges. « Je sais faire ceci, et j’ai besoin de cela. »', 'يشارك ويعلن قدراته واحتياجاته وينجز أول تبادلاته. «أستطيع هذا وأحتاج ذاك».'),
     tier('life-buoy', 'Leader', 'Leader', 'قائد', 'Repeatedly resolves other members’ problems and helps others do the same. “I solve problems for others, reliably.”', 'Résout de façon répétée les problèmes d’autres membres et aide à en faire autant. « Je résous les problèmes des autres, de façon fiable. »', 'يحل مرارًا مشكلات أعضاء آخرين ويساعد غيره على ذلك. «أحل مشكلات الآخرين بثبات».'),
     tier('handshake', 'Partner', 'Partenaire', 'شريك', 'Co-designs solutions and tools with other businesses and carries shared work across categories. “I build solutions with others.”', 'Conçoit solutions et outils avec d’autres entreprises et porte des travaux communs entre catégories. « Je construis des solutions avec d’autres. »', 'يصمم حلولًا وأدوات مع أعمال أخرى ويحمل أعمالًا مشتركة بين الفئات. «أبني الحلول مع الآخرين».'),
     tier('landmark', 'Founder', 'Fondateur', 'مؤسس', 'Shapes a category or the platform’s practice, mentors leaders and partners, keeps the commons healthy. “I keep a part of the commons alive.”', 'Façonne une catégorie ou la pratique de la plateforme, accompagne leaders et partenaires, garde les communs en bonne santé. « Je maintiens vivante une part des communs. »', 'يشكّل فئة أو ممارسة المنصة ويرشد القادة والشركاء ويحفظ المشاع سليمًا. «أُبقي جزءًا من المشاع حيًّا».'),
   ]},
  {'type': 'table', 'id': 'bgy-evidence', 'tier': 'i', 'focus': 4, 'title': T('What counts as evidence', 'Ce qui compte comme preuve', 'ما يُحتسب دليلًا'),
   'columns': [T('Evidence', 'Preuve', 'الدليل'), T('Example', 'Exemple', 'مثال'), T('Counts when', 'Compte quand', 'يُحتسب عندما')],
   'rows': [
     [T('Problem resolved', 'Problème résolu', 'مشكلة حُلّت'), T('A complex problem posted by another member is closed with a delivered solution', 'Un problème complexe posté par un autre membre est clos par une solution livrée', 'مشكلة معقدة نشرها عضو آخر أُغلقت بحل مُسلَّم'), T('The problem owner confirms', 'Son propriétaire confirme', 'يؤكد صاحب المشكلة')],
     [T('Idea or solution shared', 'Idée ou solution partagée', 'فكرة أو حل مُشارك'), T('A reusable method, template or checklist in the commons library', 'Une méthode, un modèle ou une liste réutilisables dans la bibliothèque commune', 'منهج أو نموذج أو قائمة قابلة لإعادة الاستعمال في المكتبة المشتركة'), T('Another business confirms it was used', 'Une autre entreprise confirme l’avoir utilisé', 'تؤكد شركة أخرى أنها استعملته')],
     [T('Service exchanged', 'Service échangé', 'خدمة جرى تبادلها'), T('A service given in a recorded exchange', 'Un service fourni dans un échange enregistré', 'خدمة قُدّمت في تبادل مسجّل'), T('Both sides confirm delivery', 'Les deux parties confirment la livraison', 'يؤكد الطرفان التسليم')],
     [T('Tool exchanged', 'Outil échangé', 'أداة جرى تبادلها'), T('A tool, script, dataset or process handed over', 'Un outil, script, jeu de données ou processus remis', 'أداة أو نص برمجي أو بيانات أو عملية سُلّمت'), T('The receiver confirms it works', 'Le destinataire confirme qu’il fonctionne', 'يؤكد المستلم أنها تعمل')],
     [T('Mentoring or stewardship', 'Accompagnement ou intendance', 'إرشاد أو رعاية'), T('Helping a lower-level business through a first exchange; moderating a category commons', 'Aider une entreprise de niveau inférieur lors d’un premier échange ; modérer les communs d’une catégorie', 'مساعدة شركة أدنى مستوى في أول تبادل؛ أو إدارة مشاع فئة'), T('The helped business or a higher-tier reviewer confirms', 'L’entreprise aidée ou un évaluateur de palier supérieur confirme', 'تؤكد الشركة المستفيدة أو مراجع من مرتبة أعلى')],
   ]},
  {'type': 'steps', 'id': 'bgy-rules', 'tier': 'i', 'focus': 4, 'title': T('The rules of the climb', 'Les règles de la montée', 'قواعد الارتقاء'),
   'items': [
     {'title': T('Evidence only', 'Preuves seulement', 'الأدلة فقط'), 'body': T('Points come only from confirmed evidence, weighted by problem complexity and with diminishing returns per counterparty.', 'Les points viennent uniquement de preuves confirmées, pondérées par la complexité du problème et dégressives par contrepartie.', 'تأتي النقاط من الأدلة المؤكدة فقط، موزونة بتعقيد المشكلة ومتناقصة لكل طرف مقابل.')},
     {'title': T('No purchase', 'Aucun achat', 'لا شراء'), 'body': T('Money, fees, ads, operator affiliation, account age and logins never give points.', 'L’argent, les frais, la publicité, l’affiliation à l’opérateur, l’ancienneté du compte et les connexions ne donnent jamais de points.', 'المال والرسوم والإعلانات والانتساب إلى المشغّل وعمر الحساب وعدد الدخول لا تمنح نقاطًا أبدًا.')},
     {'title': T('Breadth gates', 'Seuils de diversité', 'بوابات التنوع'), 'body': T('Between tiers a business also needs several different counterparties, several categories and enough time.', 'Entre deux paliers, il faut aussi plusieurs contreparties différentes, plusieurs catégories et assez de temps.', 'بين المراتب تحتاج الشركة أيضًا إلى عدة أطراف مختلفة وعدة فئات ووقت كافٍ.')},
     {'title': T('Review and appeal', 'Évaluation et recours', 'المراجعة والاعتراض'), 'body': T('A reviewer of the target tier or above, from another business, decides in writing; one appeal.', 'Un évaluateur du palier visé ou supérieur, d’une autre entreprise, décide par écrit ; un recours.', 'يقرر مراجع من المرتبة المستهدفة أو أعلى، من شركة أخرى، كتابةً؛ مع اعتراض واحد.')},
     {'title': T('No leaderboard', 'Pas de classement', 'لا لوحة ترتيب'), 'body': T('A profile shows its tier, level and evidence summary. There is no “top” list.', 'Un profil montre son palier, son niveau et le résumé de ses preuves. Il n’y a pas de liste « top ».', 'يعرض الملف مرتبته ومستواه وملخص أدلته. ولا توجد قائمة «الأوائل».')},
   ]},
  {'type': 'timeline', 'id': 'bgy-w5d', 'tier': 'i', 'focus': 5, 'title': T('W5D’s place', 'La place de W5D', 'موقع W5D'),
   'items': [
     {'when': T('Today ({{ dates.as_of }})', 'Aujourd’hui ({{ dates.as_of }})', 'اليوم ({{ dates.as_of }})'), 'title': T('{{ bg.w5d_level_label }}', '{{ bg.w5d_level_label }}', '{{ bg.w5d_level_label }}'), 'body': T('Nothing recorded yet. Businesses.group is {{ bg.site_state_label }}.', 'Rien d’enregistré pour l’instant. Businesses.group est {{ bg.site_state_label }}.', 'لا شيء مسجّل بعد. حالة Businesses.group: {{ bg.site_state_label }}.')},
     {'when': T('Goal', 'Objectif', 'الهدف'), 'title': T('{{ bg.w5d_goal_label }} tier', 'Palier {{ bg.w5d_goal_label }}', 'مرتبة {{ bg.w5d_goal_label }}'), 'body': T('A stated goal. It becomes a status only when the platform’s reviewers record it.', 'Un objectif affiché. Il ne devient un statut que lorsque les évaluateurs de la plateforme l’enregistrent.', 'هدف معلن. لا يصير صفة إلا إذا سجّله مراجعو المنصة.')},
   ]},
  DIS('bgy-disclosure'),
  cta('bgy-final', T('See W5D’s **profile.**', 'Voyez **le profil** de W5D.', 'اطّلع على **ملف** W5D.'), T('The same fields as every business.', 'Les mêmes champs que toute entreprise.', 'الحقول نفسها لكل شركة.'), T('Open the profile', 'Ouvrir le profil', 'افتح الملف'), '/businesses-group/member/'),
])

# ---------------------------------------------------------------- P4: block on /partners/
f = f'{P}/partners.json'
j = json.load(open(f, encoding='utf-8'))
j['sections'] = [s for s in j['sections'] if s.get('id') not in ('par-bg', 'par-bg-dis')]
blk = {'type': 'cards', 'id': 'par-bg', 'tier': 'i', 'focus': 2, 'cols': 1,
       'title': T('On Businesses.group', 'Sur Businesses.group', 'على Businesses.group'),
       'items': [{'icon': 'network', 'href': '/businesses-group/partner/', 'title': T('Work with W5D through Businesses.group', 'Travailler avec W5D via Businesses.group', 'اعمل مع W5D عبر Businesses.group'),
                  'body': T('W5D is a member of Businesses.group. Partners may propose an exchange there. Only services whose status permits it can be proposed.', 'W5D est membre de Businesses.group. Les partenaires peuvent y proposer un échange. Seuls les services dont le statut le permet peuvent être proposés.', 'W5D عضو في Businesses.group. يمكن للشركاء اقتراح تبادل هناك. لا يُقترح إلا ما تسمح به حالة الخدمة.'),
                  'cta': T('Read how', 'Lire comment', 'اقرأ كيف')}]}
dis = DIS('par-bg-dis')
idx = next(i for i, s in enumerate(j['sections']) if s.get('id') == 'par-limits')
j['sections'][idx:idx] = [blk, dis]
json.dump(j, open(f, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
print('patched partners')
