/* ==========================================================================
   Businesses.group — SINGLE configuration file
   Edit this file only to change the launch date, form endpoint, data source,
   milestone targets or campaign values. Every slide reads from here.
   ========================================================================== */
window.BG_CONFIG = {
  // Force a language for review only ("en" | "fr" | "ar"). Keep null in production
  // so browser detection + the visitor's saved choice apply.
  previewLang: null,

  launch: {
    // ISO-8601 with explicit UTC offset so the countdown is timezone-safe.
    date: "2027-03-01T09:00:00+00:00",
    // false = PLACEHOLDER. Shown with a "to be confirmed" label and never
    // presented as an official launch commitment. Set true only once approved.
    approved: false
  },

  // ---------------------------------------------------------------------------
  // W5D OS integration. Everything the backend needs to plug in lives here.
  // ---------------------------------------------------------------------------
  api: {
    // Base URL prepended to the relative endpoints below. "" = same origin
    // (recommended: serve this page from W5D OS so cookies + CSRF just work).
    baseUrl: "",
    timeoutMs: 8000,             // abort slow requests, then show the retry message
    credentials: "same-origin",  // "include" only if the API is on another origin with CORS
    // Name of the <meta> tag holding the CSRF token rendered by W5D OS,
    // and the header used to send it. Empty token = header not sent.
    csrfMeta: "csrf-token",
    csrfHeader: "X-CSRF-Token"
  },

  form: {
    // POST endpoint for interest registration.
    // Body (JSON): { email, lang, source:"bg-prelaunch", elapsedMs, consent:false }
    // Expected reply: 2xx = recorded, 409 = already registered (shown as success),
    // 422 = invalid email, 429 = rate-limited. Anything else = generic retry message.
    // Empty string = DEMO MODE: validation runs, nothing is sent.
    endpoint: "",                // e.g. "/api/bg/interest"
    minSecondsBeforeSubmit: 2,   // basic bot-timing guard (server must validate too)
    cooldownSeconds: 30          // client-side resubmit throttle
  },

  data: {
    // "static" uses the values in this file. "api" fetches public, approved
    // aggregate stats from W5D OS and falls back to static if unavailable.
    provider: "static",
    endpoint: "",                // e.g. "/api/bg/public-stats.json"
    // Expected JSON (aggregates only, never member records):
    // { validatedSubscriptions:number, campaign:{ allocated:number, verified:boolean },
    //   launch:{ date:"ISO-8601 with offset", approved:boolean } }   // launch is optional
    refreshSeconds: 0            // 0 = load once; >0 = poll (respect the API cache)
  },

  // PUBLIC figure: activated AND validated subscriptions only.
  // Never derived from prospects, invitations, interest or applications.
  validatedSubscriptions: 0,

  // Internal pipeline stages (kept separate; NOT used for public progress).
  pipeline: {
    prospects: null, invitations: null, interested: null,
    applications: null, approved: null, validated: 0
  },

  campaign: {
    positions: 163,
    uniquePrimaryCategories: 163,
    allocated: 0,
    allocationsVerified: false
  },

  milestones: [
    { id:"BG-M001", order:1, target:1, accent:"#8B5CF6", campaign:null,
      title:{en:"First Independent Member", fr:"Premier membre indépendant", ar:"أول عضو مستقل"},
      objective:{en:"Establish the first verified BG membership.", fr:"Établir la première adhésion BG vérifiée.", ar:"تأسيس أول عضوية موثّقة في BG."},
      description:{en:"The founding step: one independent business approved, activated and recorded.", fr:"L’étape fondatrice : une entreprise indépendante approuvée, activée et enregistrée.", ar:"الخطوة التأسيسية: شركة مستقلة واحدة معتمدة ومفعّلة ومسجّلة."} },
    { id:"BG-M010", order:2, target:10, accent:"#7C6CF4", campaign:null,
      title:{en:"First Business Connections", fr:"Premières connexions d’affaires", ar:"أولى الروابط التجارية"},
      objective:{en:"Build the first group of complementary businesses.", fr:"Constituer le premier groupe d’entreprises complémentaires.", ar:"بناء أول مجموعة من الشركات المتكاملة."},
      description:{en:"Ten members make the first exchanges between complementary capabilities possible.", fr:"Dix membres rendent possibles les premiers échanges entre compétences complémentaires.", ar:"عشرة أعضاء يتيحون أولى التبادلات بين القدرات المتكاملة."} },
    { id:"BG-M025", order:3, target:25, accent:"#6366F1", campaign:null,
      title:{en:"Building the First Network", fr:"Bâtir le premier réseau", ar:"بناء الشبكة الأولى"},
      objective:{en:"Expand the diversity of business capabilities.", fr:"Élargir la diversité des compétences.", ar:"توسيع تنوّع القدرات التجارية."},
      description:{en:"A wider mix of sectors, so members find partners for needs they cannot cover alone.", fr:"Plus de secteurs, pour trouver des partenaires là où l’on ne peut agir seul.", ar:"مزيج أوسع من القطاعات ليجد الأعضاء شركاء لاحتياجات لا يغطّونها وحدهم."} },
    { id:"BG-M050", order:4, target:50, accent:"#4F8BEA", campaign:null,
      title:{en:"Expanding Capabilities", fr:"Étendre les compétences", ar:"توسيع القدرات"},
      objective:{en:"Connect more businesses with complementary needs.", fr:"Relier davantage d’entreprises aux besoins complémentaires.", ar:"ربط مزيد من الشركات ذات الاحتياجات المتكاملة."},
      description:{en:"More capabilities in the network means more opportunities developed together.", fr:"Plus de compétences dans le réseau, plus d’opportunités développées ensemble.", ar:"كلما زادت القدرات في الشبكة زادت الفرص التي نطوّرها معًا."} },
    { id:"BG-M100", order:5, target:100, accent:"#22A6DD", campaign:null,
      title:{en:"Strengthening the Ecosystem", fr:"Renforcer l’écosystème", ar:"تعزيز المنظومة"},
      objective:{en:"Develop a broader base of independent businesses.", fr:"Développer une base plus large d’entreprises indépendantes.", ar:"تطوير قاعدة أوسع من الشركات المستقلة."},
      description:{en:"A hundred validated members give the network depth across activities and markets.", fr:"Cent membres validés donnent au réseau de la profondeur entre activités et marchés.", ar:"مئة عضو موثّق يمنحون الشبكة عمقًا عبر الأنشطة والأسواق."} },
    { id:"BG-M163", order:6, target:163, accent:"#22D3EE", campaign:"welcome-163",
      title:{en:"Welcome Business Campaign", fr:"Campagne d’accueil des entreprises", ar:"حملة الترحيب بالشركات"},
      objective:{en:"Work toward the 163 unique primary-category welcome positions.", fr:"Viser les 163 places d’accueil, une par catégorie principale unique.", ar:"السعي نحو 163 مقعد ترحيب، مقعد لكل فئة رئيسية فريدة."},
      description:{en:"A campaign goal, not a count of existing subscriptions.", fr:"Un objectif de campagne, pas un nombre d’adhésions existantes.", ar:"هدف حملة، وليس عددًا لاشتراكات قائمة."} },
    { id:"BG-M250", order:7, target:250, accent:"#06B6D4", campaign:null,
      title:{en:"Expanding the Network", fr:"Élargir le réseau", ar:"توسيع الشبكة"},
      objective:{en:"Extend the network beyond its initial welcome campaign.", fr:"Étendre le réseau au-delà de la campagne d’accueil.", ar:"مدّ الشبكة إلى ما بعد حملة الترحيب الأولى."},
      description:{en:"Opening to more businesses once the welcome positions are addressed.", fr:"S’ouvrir à davantage d’entreprises une fois les places d’accueil traitées.", ar:"الانفتاح على مزيد من الشركات بعد معالجة مقاعد الترحيب."} },
    { id:"BG-M500", order:8, target:500, accent:"#D35BC8", campaign:null,
      title:{en:"Growing the Business Community", fr:"Faire grandir la communauté", ar:"تنمية مجتمع الأعمال"},
      objective:{en:"Build a larger network of complementary businesses.", fr:"Bâtir un réseau plus large d’entreprises complémentaires.", ar:"بناء شبكة أكبر من الشركات المتكاملة."},
      description:{en:"Enough reach for members to find complementary partners in more markets.", fr:"Assez de portée pour trouver des partenaires complémentaires sur plus de marchés.", ar:"انتشار كافٍ ليجد الأعضاء شركاء متكاملين في أسواق أكثر."} },
    { id:"BG-M1000", order:9, target:1000, accent:"#EC4899", campaign:null,
      title:{en:"International Ecosystem", fr:"Écosystème international", ar:"منظومة دولية"},
      objective:{en:"Scale the network toward a thousand validated businesses.", fr:"Porter le réseau vers mille entreprises validées.", ar:"توسيع الشبكة نحو ألف شركة موثّقة."},
      description:{en:"Independent businesses connecting and creating value across borders.", fr:"Des entreprises indépendantes qui se connectent et créent de la valeur au-delà des frontières.", ar:"شركات مستقلة تتواصل وتصنع القيمة عبر الحدود."} }
  ],

  // Illustrative only — equal shares, NOT member statistics.
  sectors: [
    {en:"Technology & IT", fr:"Technologie & IT", ar:"التقنية وتقنية المعلومات"},
    {en:"Finance & professional services", fr:"Finance & services professionnels", ar:"المالية والخدمات المهنية"},
    {en:"Industry & logistics", fr:"Industrie & logistique", ar:"الصناعة والخدمات اللوجستية"},
    {en:"Trade & distribution", fr:"Commerce & distribution", ar:"التجارة والتوزيع"},
    {en:"Education & training", fr:"Éducation & formation", ar:"التعليم والتدريب"},
    {en:"Health & specialized services", fr:"Santé & services spécialisés", ar:"الصحة والخدمات المتخصصة"},
    {en:"Other business categories", fr:"Autres catégories", ar:"فئات أعمال أخرى"}
  ]
};
