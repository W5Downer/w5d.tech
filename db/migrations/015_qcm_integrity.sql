-- Round 12: full-screen QCM rounds. A round records whether it ran in full screen and how many times the person left it
-- (exit, hidden tab, reload). Staff see the counters next to the score; the score itself is never changed by them.
ALTER TABLE qcm_attempts ADD COLUMN fullscreen INTEGER NOT NULL DEFAULT 0;
ALTER TABLE qcm_attempts ADD COLUMN exits INTEGER NOT NULL DEFAULT 0;
ALTER TABLE qcm_attempts ADD COLUMN nofs INTEGER NOT NULL DEFAULT 0;
