-- Round 16: W5D Analytics, the site's own visit counter.
-- Cookieless and anonymous: one row per day + page + language + device class + referring host, holding only counters.
-- No IP address, no user agent, no cookie, no user id and no per-visitor row is ever stored here. It is written on the
-- server, so it also counts visitors who chose "Essential only". It lives in whichever database is active (the local
-- SQLite file, or the TiDB / MySQL profile when one is switched on). `k` is a hash of the other fields (one short unique key).
CREATE TABLE analytics_daily (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  k TEXT NOT NULL UNIQUE,
  ymd TEXT NOT NULL,
  page TEXT NOT NULL DEFAULT '/',
  lang TEXT NOT NULL DEFAULT 'en',
  device TEXT NOT NULL DEFAULT 'desktop',
  ref TEXT NOT NULL DEFAULT '',
  views INTEGER NOT NULL DEFAULT 0,
  visitors INTEGER NOT NULL DEFAULT 0
);
CREATE INDEX ix_analytics_ymd ON analytics_daily(ymd);
