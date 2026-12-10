#!/usr/bin/env python3
"""Tiny S3/R2 stand-in for tests: path-style PUT/GET/HEAD/DELETE with a REAL independent AWS SigV4 check.
A request whose signature does not match is refused with 403 SignatureDoesNotMatch, exactly like R2.
Usage: python3 tests/_s3stub.py PORT ACCESS_KEY SECRET BUCKET"""
import hashlib, hmac, sys, urllib.parse
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

PORT, AK, SK, BUCKET = int(sys.argv[1]), sys.argv[2], sys.argv[3], sys.argv[4]
STORE = {}


def h(k, m): return hmac.new(k, m.encode(), hashlib.sha256).digest()


class H(BaseHTTPRequestHandler):
    protocol_version = 'HTTP/1.1'

    def log_message(self, *a): pass

    def send(self, st, body=b'', ct='application/xml', extra=None):
        self.send_response(st)
        self.send_header('Content-Length', str(len(body)) if self.command != 'HEAD' or body else str(extra.get('X-Len', 0) if extra else 0))
        self.send_header('Content-Type', ct)
        for k, v in (extra or {}).items():
            if k != 'X-Len': self.send_header(k, v)
        self.end_headers()
        if self.command != 'HEAD': self.wfile.write(body)

    def err(self, st, code):
        self.send(st, ('<Error><Code>%s</Code></Error>' % code).encode())

    def handle_any(self):
        n = int(self.headers.get('Content-Length') or 0)
        body = self.rfile.read(n) if n else b''
        auth = self.headers.get('Authorization', '')
        if not auth.startswith('AWS4-HMAC-SHA256 '): return self.err(403, 'AccessDenied')
        parts = dict(p.strip().split('=', 1) for p in auth[len('AWS4-HMAC-SHA256 '):].split(','))
        ak, scope = parts['Credential'].split('/', 1)
        signed = parts['SignedHeaders'].split(';')
        if ak != AK: return self.err(403, 'InvalidAccessKeyId')
        if hashlib.sha256(body).hexdigest() != self.headers.get('x-amz-content-sha256'): return self.err(400, 'XAmzContentSHA256Mismatch')
        path = urllib.parse.urlsplit(self.path).path
        canon_h = ''.join('%s:%s\n' % (k, (self.headers.get(k) or '').strip()) for k in signed)
        cr = '\n'.join([self.command, path, '', canon_h, parts['SignedHeaders'], self.headers.get('x-amz-content-sha256')])
        amz = self.headers.get('x-amz-date')
        sts = '\n'.join(['AWS4-HMAC-SHA256', amz, scope, hashlib.sha256(cr.encode()).hexdigest()])
        d, region, svc, term = scope.split('/')
        k = h(h(h(h(('AWS4' + SK).encode(), d), region), svc), term)
        if not hmac.compare_digest(hmac.new(k, sts.encode(), hashlib.sha256).hexdigest(), parts['Signature']): return self.err(403, 'SignatureDoesNotMatch')
        if region != 'auto' or svc != 's3': return self.err(403, 'AuthorizationHeaderMalformed')
        pre = '/' + BUCKET + '/'
        if not path.startswith(pre): return self.err(404, 'NoSuchBucket')
        key = urllib.parse.unquote(path[len(pre):])
        if self.command == 'PUT': STORE[key] = body; return self.send(200)
        if self.command == 'DELETE': STORE.pop(key, None); return self.send(204)
        if key not in STORE: return self.err(404, 'NoSuchKey')
        if self.command == 'HEAD': return self.send(200, b'', 'image/webp', {'X-Len': len(STORE[key])})
        return self.send(200, STORE[key], 'application/octet-stream')

    do_GET = do_PUT = do_HEAD = do_DELETE = handle_any


ThreadingHTTPServer(('127.0.0.1', PORT), H).serve_forever()
