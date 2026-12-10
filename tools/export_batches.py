#!/usr/bin/env python3
"""Build the manual-upload package: every tracked file in batches of <=90 (GitHub web upload takes ~100 at a time),
a PRIVATE folder for files that must not sit in a public repository, a manifest, and instructions.

    python3 tools/export_batches.py [--out storage/exports/w5d-upload-r8] [--base origin/main]

Reads the committed tree (git ls-files), never the working tree extras, never .env, never storage/ runtime data.
"""
import argparse, csv, os, shutil, subprocess, sys, zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
PER = 90

# Files that are tracked (or exist locally) but must not be public. Reason shown in PRIVATE-README.txt.
PRIVATE = [
    ('docs/private/', 'Private annex (recruitment pay model). Owner only.'),
    ('docs/LEGAL-REVIEW.md', 'Owner-only legal checklist. Named owner-only in the project rules.'),
    ('docs/reviews/', 'Internal role reviews; they discuss the owner portal and test credentials handling.'),
    ('docs/notes/', 'Internal working notes per session.'),
    ('docs/prompts-review-and-refined.md', 'Internal review of the master prompts; names the owner-only pages.'),
    ('data/content/pages/status.json', 'Content of an owner-only page (404 for everyone but the owner). Copy to the server, not to GitHub.'),
    ('data/content/pages/ontology.json', 'Content of an owner-only page. Copy to the server, not to GitHub.'),
    ('data/content/pages/trust-sampling.json', 'Content of an owner-only page. Copy to the server, not to GitHub.'),
]
JUNK = ('.pyc', '.DS_Store')
# Not tracked by git, not secrets, but private: the owner pay model and the non-public official documents.
EXTRA_PRIVATE_DIRS = ['docs/private', 'storage/documents-seed']


def sh(*a):
    return subprocess.run(a, cwd=ROOT, capture_output=True, text=True, check=True).stdout


def is_private(p):
    return any(p == r or (r.endswith('/') and p.startswith(r)) for r, _ in PRIVATE)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument('--out', default='storage/exports/w5d-upload-r8')
    ap.add_argument('--base', default='origin/main')
    a = ap.parse_args()
    out = os.path.join(ROOT, a.out)
    shutil.rmtree(out, ignore_errors=True)
    os.makedirs(out)

    files = [f for f in sh('git', 'ls-files').splitlines() if f and not f.endswith(JUNK)]
    changed, deleted = set(), []
    try:
        for l in sh('git', 'diff', '--name-status', a.base, 'HEAD').splitlines():
            st, p = l.split('\t', 1)
            (deleted.append(p) if st.startswith('D') else changed.add(p))
    except subprocess.CalledProcessError:
        pass
    pub = [f for f in files if not is_private(f)]
    prv = [f for f in files if is_private(f)]
    # git-ignored private material that is NOT a secret: add it from disk
    for extra in EXTRA_PRIVATE_DIRS:
        for dp, _, fs in os.walk(os.path.join(ROOT, extra)):
            for f in sorted(fs):
                p = os.path.relpath(os.path.join(dp, f), ROOT)
                if p not in prv and not p.endswith(JUNK):
                    prv.append(p)
    prv.sort()

    order = ['', 'bin/', 'config/', 'db/', 'install/', 'lang/', 'src/', 'views/', 'docs/', 'tests/', 'tools/', 'data/content/', 'data/cards', 'data/', 'htdocs/assets/_base/css', 'htdocs/assets/_base/js',
             'htdocs/assets/_base/fonts', 'htdocs/', ]

    def key(p):
        if '/' not in p:
            return (0, p)
        for i, pre in enumerate(order[1:], 1):
            if p.startswith(pre) and not p.startswith('data/qcm') and 'images/cards' not in p:
                return (i, p)
        return (90 if p.startswith('data/qcm') else 95, p)
    pub.sort(key=key)

    rows = []
    dots = []
    n = 0
    for i in range(0, len(pub), PER):
        n += 1
        b = 'batch-%02d' % n
        for p in pub[i:i + PER]:
            d = os.path.join(out, 'batches', b, p)
            os.makedirs(os.path.dirname(d), exist_ok=True)
            shutil.copy2(os.path.join(ROOT, p), d)
            rows.append((b, p, 'changed' if p in changed else 'same-as-main', os.path.getsize(os.path.join(ROOT, p))))
    for p in sorted(changed):
        if is_private(p) or p.endswith(JUNK) or p not in files:
            continue
        d = os.path.join(out, 'QUICK-changed-since-main', p)
        os.makedirs(os.path.dirname(d), exist_ok=True)
        shutil.copy2(os.path.join(ROOT, p), d)
    pn = 0
    for i in range(0, len(prv), PER):
        pn += 1
        b = 'private-%02d' % pn
        for p in prv[i:i + PER]:
            d = os.path.join(out, 'PRIVATE-batches', b, p)
            os.makedirs(os.path.dirname(d), exist_ok=True)
            shutil.copy2(os.path.join(ROOT, p), d)
            rows.append((b, p, 'private', os.path.getsize(os.path.join(ROOT, p))))
    os.makedirs(os.path.join(out, 'PRIVATE-batches'), exist_ok=True)
    # dotfiles are hidden by many file managers and skipped by some browsers when dragging folders: ship visible copies
    for p in files:
        base = os.path.basename(p)
        if base.startswith('.') and base != '.gitkeep':
            d = os.path.join(out, 'DOTFILES-visible-copies', p.replace('/', '__').lstrip('.') + '.txt')
            os.makedirs(os.path.dirname(d), exist_ok=True)
            shutil.copy2(os.path.join(ROOT, p), d)
            dots.append(p)

    with open(os.path.join(out, 'MANIFEST.csv'), 'w', newline='', encoding='utf-8') as fh:
        w = csv.writer(fh)
        w.writerow(['folder', 'path', 'status_vs_' + a.base.replace('/', '_'), 'bytes'])
        w.writerows(rows)

    nq = sum(1 for _, _, s, _ in rows if s == 'changed')
    with open(os.path.join(out, 'DELETE-ON-GITHUB.txt'), 'w', encoding='utf-8') as fh:
        fh.write('Delete these files on GitHub (they were removed from the project):\n' + '\n'.join(deleted or ['(none)']) + '\n')
    with open(os.path.join(out, 'PRIVATE-batches', 'PRIVATE-README.txt'), 'w', encoding='utf-8') as fh:
        fh.write('PRIVATE FILES (included because the owner asked for them).\n'
                 'The GitHub repository W5Downer/w5d.tech is PUBLIC. Anything uploaded there can be read by anyone and stays in its history even after deletion.\n'
                 'Upload these batches ONLY after the repository has been switched to Private (GitHub > Settings > General > Danger Zone > Change visibility).\n'
                 'Otherwise keep this folder on your own computer or on the server.\n\n')
        for r, why in PRIVATE:
            fh.write('  %-45s %s\n' % (r, why))
        fh.write('''
  docs/private/                                 (also listed above) pay model and the source texts of the official documents
  storage/documents-seed/                       the official documents that are not public (en/fr/ar drafts); the site reads them from the server folder

Also kept out of the zip on purpose, even though you asked for private files, because they are secrets or personal data (never upload them anywhere):
  .env                      real settings on the server (owner e-mail, mail password, payment keys, password hashes)
  storage/w5d.sqlite, backups, sessions, logs, app.key, db-profiles.json   the database with about 2,000 accounts, payments, the signing key and stored connection settings
  node_modules/, *.sqlite, *.log
  Back these up on the server itself (the portal backup job and your host) and never through GitHub.

The three owner-only page files (status, ontology, trust-sampling) are needed by the running site: copy them by FTP or the host file manager
to data/content/pages/ on the server. Without them those three owner-only pages simply answer 404 (nothing else breaks).

Files already on GitHub stay in its history even after you delete them from the branch. If the repository must be hidden from the public, make it private.
Keep this folder in a safe place (not a public drive).
''')
    with open(os.path.join(out, 'README-UPLOAD.txt'), 'w', encoding='utf-8') as fh:
        fh.write('''W5D OS website: manual upload package (all repository files, in batches)

Contents
  batches/batch-01 ... batch-%02d   every public file of the repository, same folder layout as the repo, at most %d files per batch
  QUICK-changed-since-main/         only the %d public files that are new or changed compared with GitHub main (%s). Upload these alone if main is otherwise current.
  PRIVATE-batches/private-01 ...    the private files, in batches of the same size. READ PRIVATE-batches/PRIVATE-README.txt FIRST: the repository is public
  DOTFILES-visible-copies/          visible .txt copies of every dotfile (.htaccess, htdocs/.htaccess, .env.example, .gitignore): rename them back if a dotfile is missing
  MANIFEST.csv                      folder, path, status against main, size, for every file
  DELETE-ON-GITHUB.txt              files to delete on GitHub

How to upload (GitHub web)
  1. Work on a NEW BRANCH (name: genspark_ai_developer), then open a pull request into main. Do not commit straight to main.
  2. GitHub > Add file > Upload files. Drag the CONTENTS of one batch folder (not the folder itself). Max about 100 files per upload: that is why a batch is %d.
  3. First batch: choose "Create a new branch for this commit and start a pull request". Next batches: pick that same branch.
  4. Dotfiles (.env.example, .gitignore, .htaccess) are in batch-01. Some browsers skip dotfiles when dragging a folder: if one is missing, use "Create new file" and paste its content.
  5. Delete the files in DELETE-ON-GITHUB.txt on the branch.
  6. Open the pull request and merge when the checks you trust pass.
  Empty folders cannot be uploaded; storage/.gitkeep in batch-01 creates storage/.

Faster, if you have git on any machine: unzip is not needed; push the branch with full history instead.

After merging, on the server: .env from .env.example, keep the private batches off the public repository (see PRIVATE-batches/PRIVATE-README.txt),
run `php bin/view.php cache` and `php bin/preflight.php`.
''' % (n, PER, nq, a.base, PER))
    print('public files', len(pub), 'batches', n, 'changed', nq, 'private', len(prv), 'in', pn, 'private batches; dotfiles', dots, 'deleted', deleted)

    zp = out + '.zip'
    if os.path.exists(zp):
        os.remove(zp)
    with zipfile.ZipFile(zp, 'w', zipfile.ZIP_DEFLATED, compresslevel=6) as z:
        for dp, _, fs in os.walk(out):
            for f in sorted(fs):
                full = os.path.join(dp, f)
                z.write(full, os.path.join(os.path.basename(out), os.path.relpath(full, out)))
    print('zip', zp, round(os.path.getsize(zp) / 1048576, 1), 'MB')


if __name__ == '__main__':
    main()
