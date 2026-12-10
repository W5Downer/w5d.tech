-- Round 12: one vocabulary. "investor" becomes "contributor" in the stored role, the tables, the columns, the permissions,
-- the variable group, the contact desk and the page-text keys. Data is kept; only the names change.
-- (Index names ix_orders_investor / ix_subs_status keep their old names: they are internal and follow their tables.)
ALTER TABLE investors RENAME TO contributors;
ALTER TABLE investor_orders RENAME TO contributor_orders;
ALTER TABLE investor_subscriptions RENAME TO contributor_subscriptions;
ALTER TABLE contributor_orders RENAME COLUMN investor_id TO contributor_id;
ALTER TABLE contributor_subscriptions RENAME COLUMN investor_id TO contributor_id;
ALTER TABLE payments RENAME COLUMN investor_id TO contributor_id;
UPDATE users SET role_slug = 'contributor' WHERE role_slug = 'investor';
UPDATE roles SET slug = 'contributor', label = 'Contributor' WHERE slug = 'investor';
UPDATE permissions SET role_slug = 'contributor' WHERE role_slug = 'investor';
UPDATE permissions SET perm = 'contributors.self' WHERE perm = 'investors.self';
UPDATE permissions SET perm = 'contributors.read' WHERE perm = 'investors.read';
UPDATE permissions SET perm = 'contributors' WHERE perm = 'investors';
UPDATE variable_overrides SET path = REPLACE(path, 'investor.', 'contributor.') WHERE path LIKE 'investor.%';
UPDATE variable_audit SET path = REPLACE(path, 'investor.', 'contributor.') WHERE path LIKE 'investor.%';
UPDATE contact_messages SET desk = 'contributors' WHERE desk = 'investors';
UPDATE content_text SET slug = 'for-contributor' WHERE slug = 'for-investor';
UPDATE content_text SET slug = 'contribute' WHERE slug = 'investors';
