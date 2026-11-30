-- Owner checklist for the company status (portal: Company status). One row per task; the evidence (reference + real date) stays on the row.
CREATE TABLE company_tasks (
  task_key TEXT PRIMARY KEY,
  done INTEGER NOT NULL DEFAULT 0,
  ref TEXT,
  ref_date TEXT,
  done_by TEXT,
  done_at TEXT,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
