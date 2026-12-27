"""Development server: ``python -m sphinxdrill [port]``."""
import sys
from wsgiref.simple_server import make_server

from .web import application

port = int(sys.argv[1]) if len(sys.argv) > 1 else 8000
print(f"Serving on http://127.0.0.1:{port}/")
make_server("127.0.0.1", port, application).serve_forever()
