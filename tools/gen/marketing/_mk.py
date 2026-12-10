"""Helpers for the 30-day message atoms. One atom = one idea in three languages.
An atom text is a 4-tuple: (hook, fact, future, ask).  The future line is always conditional (goal + condition), never a promise."""
DAYS = []


def atom(link, img, en, fr, ar, flag=''):
    for t in (en, fr, ar):
        assert len(t) == 4, t
    return dict(link=link, img=img, en=en, fr=fr, ar=ar, flag=flag)


def day(n, theme, tags, a, b, c):
    return dict(n=n, theme=theme, tags=tags, atoms=[a, b, c])
