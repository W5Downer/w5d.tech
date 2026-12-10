-- Round 10 owner validations.
-- P5 QCM: users choose services; each service has its own scoreboard; a level opens after a minimum score at the previous level of the SAME service;
--         the owner/admin prices rounds by ordinal (first N free, then priced and/or conditional).
CREATE TABLE qcm_user_services (
  user_id INTEGER NOT NULL, service_slug TEXT NOT NULL, created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, service_slug)
);
CREATE TABLE qcm_level_gates (
  id INTEGER PRIMARY KEY AUTOINCREMENT, country_id TEXT NOT NULL DEFAULT 'tn',
  level INTEGER NOT NULL UNIQUE,                   -- the level that is being unlocked (2..4)
  min_prev_pct INTEGER NOT NULL DEFAULT 60,        -- best score needed at level-1 of the same service
  active INTEGER NOT NULL DEFAULT 1
);
INSERT INTO qcm_level_gates (level, min_prev_pct) VALUES (2, 60), (3, 70), (4, 75);

CREATE TABLE qcm_price_tiers (
  id INTEGER PRIMARY KEY AUTOINCREMENT, country_id TEXT NOT NULL DEFAULT 'tn',
  name_en TEXT NOT NULL, name_fr TEXT NOT NULL DEFAULT '', name_ar TEXT NOT NULL DEFAULT '',
  purpose TEXT NOT NULL DEFAULT 'practice',        -- any | practice | certification | upgrade
  from_n INTEGER NOT NULL DEFAULT 1,               -- first round number (per person and service) the tier covers
  to_n INTEGER NOT NULL DEFAULT 0,                 -- last round number it covers (0 = no end)
  fee REAL NOT NULL DEFAULT 0,                     -- 0 = free
  min_best_pct INTEGER NOT NULL DEFAULT 0,         -- condition: best score so far in this service must reach this (0 = none)
  active INTEGER NOT NULL DEFAULT 1, sort INTEGER NOT NULL DEFAULT 100
);
INSERT INTO qcm_price_tiers (name_en, name_fr, name_ar, purpose, from_n, to_n, fee, min_best_pct, sort) VALUES
 ('First two practice rounds of a service: free', 'Deux premières sessions d’entraînement d’un service : gratuites', 'أول جولتي تدريب في خدمة: مجانا', 'practice', 1, 2, 0, 0, 10);
-- Later rounds fall back to the fee of the round rule; the owner can add tiers (price and/or minimum best score) from the portal.

-- P6: tri-lingual text on owner-managed rows shown to people.
ALTER TABLE qcm_rules ADD COLUMN name_fr TEXT NOT NULL DEFAULT '';
ALTER TABLE qcm_rules ADD COLUMN name_ar TEXT NOT NULL DEFAULT '';
ALTER TABLE cert_fees ADD COLUMN name_fr TEXT NOT NULL DEFAULT '';
ALTER TABLE cert_fees ADD COLUMN name_ar TEXT NOT NULL DEFAULT '';
ALTER TABLE plans ADD COLUMN note_fr TEXT NOT NULL DEFAULT '';
ALTER TABLE plans ADD COLUMN note_ar TEXT NOT NULL DEFAULT '';
UPDATE qcm_rules SET name_fr = CASE name WHEN 'Practice L1' THEN 'Entraînement N1' WHEN 'Practice L2' THEN 'Entraînement N2' WHEN 'Practice L3' THEN 'Entraînement N3' WHEN 'Practice L4' THEN 'Entraînement N4'
  WHEN 'Certification L1' THEN 'Certification N1' WHEN 'Upgrade to L2' THEN 'Montée au N2' WHEN 'Upgrade to L3' THEN 'Montée au N3' WHEN 'Upgrade to L4' THEN 'Montée au N4' ELSE name END,
  name_ar = CASE name WHEN 'Practice L1' THEN 'تدريب م1' WHEN 'Practice L2' THEN 'تدريب م2' WHEN 'Practice L3' THEN 'تدريب م3' WHEN 'Practice L4' THEN 'تدريب م4'
  WHEN 'Certification L1' THEN 'اعتماد م1' WHEN 'Upgrade to L2' THEN 'ترقية إلى م2' WHEN 'Upgrade to L3' THEN 'ترقية إلى م3' WHEN 'Upgrade to L4' THEN 'ترقية إلى م4' ELSE name END;
UPDATE cert_fees SET name_fr = name, name_ar = name WHERE name_fr = '';
UPDATE plans SET note_fr = note, note_ar = note WHERE note_fr = '' AND note <> '';

-- P7: a contribution part must carry benefits. Benefits are owner-managed; credits are granted when the order is paid.
CREATE TABLE contribution_benefits (
  id INTEGER PRIMARY KEY AUTOINCREMENT, country_id TEXT NOT NULL DEFAULT 'tn',
  code TEXT NOT NULL UNIQUE,
  kind TEXT NOT NULL DEFAULT 'qcm_credit',         -- qcm_credit (automatic: waives one QCM round fee) | manual (the owner fulfils it, e.g. a cohort seat)
  name_en TEXT NOT NULL, name_fr TEXT NOT NULL DEFAULT '', name_ar TEXT NOT NULL DEFAULT '',
  body_en TEXT NOT NULL DEFAULT '', body_fr TEXT NOT NULL DEFAULT '', body_ar TEXT NOT NULL DEFAULT '',
  units_per_part REAL NOT NULL DEFAULT 1,          -- units granted per part bought
  valid_days INTEGER NOT NULL DEFAULT 365,         -- days the grant stays usable (0 = no end)
  active INTEGER NOT NULL DEFAULT 1, sort INTEGER NOT NULL DEFAULT 100
);
INSERT INTO contribution_benefits (code, kind, name_en, name_fr, name_ar, body_en, body_fr, body_ar, units_per_part, valid_days, sort) VALUES
 ('qcm-credit', 'qcm_credit', 'QCM round credits', 'Crédits de sessions QCM', 'أرصدة جولات الاختبار',
  'Each credit pays the fee of one QCM round for you. Personal, not transferable, not convertible to cash.',
  'Chaque crédit paie les frais d’une session QCM pour vous. Personnel, non transférable, non convertible en espèces.',
  'يدفع كل رصيد رسوم جولة اختبار واحدة عنك. شخصي، غير قابل للتحويل ولا للتحويل إلى نقد.', 1, 365, 10),
 ('learning-seat', 'manual', 'Learning seat in a cohort', 'Place d’apprentissage dans une cohorte', 'مقعد تعلّم في دفعة',
  'A place in a published cohort when one opens for the service you name. The owner confirms the seat in writing.',
  'Une place dans une cohorte publiée quand elle ouvre pour le service que vous indiquez. Le propriétaire confirme la place par écrit.',
  'مقعد في دفعة منشورة عند فتحها للخدمة التي تسميها. يؤكد المالك المقعد كتابة.', 0.1, 365, 20);
CREATE TABLE benefit_grants (
  id INTEGER PRIMARY KEY AUTOINCREMENT, country_id TEXT NOT NULL DEFAULT 'tn',
  email TEXT NOT NULL, order_ref TEXT NOT NULL, benefit_id INTEGER NOT NULL, kind TEXT NOT NULL,
  units REAL NOT NULL DEFAULT 0, used REAL NOT NULL DEFAULT 0, status TEXT NOT NULL DEFAULT 'granted',   -- granted | fulfilled | expired
  expires_at TEXT, note TEXT, created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX ix_benefit_grants_email ON benefit_grants(email, kind, status);
CREATE UNIQUE INDEX ux_benefit_grants_order ON benefit_grants(order_ref, benefit_id);

-- P3: page text edited in the portal (overrides the JSON file value; the JSON stays the default).
CREATE TABLE content_text (
  slug TEXT NOT NULL, path TEXT NOT NULL,
  en TEXT NOT NULL, fr TEXT NOT NULL, ar TEXT NOT NULL,
  changed_by TEXT, changed_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (slug, path)
);
