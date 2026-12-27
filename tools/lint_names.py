"""Tiny stand-in for pyflakes: report undefined names and unused imports.

    python3 -m tools.lint_names sphinxdrill/greek/*.py
"""
import ast
import builtins
import sys


def check(path):
    tree = ast.parse(open(path, encoding="utf-8").read())
    imported, defined, used = {}, set(dir(builtins)), set()
    for node in ast.walk(tree):
        if isinstance(node, (ast.Import, ast.ImportFrom)):
            for a in node.names:
                imported[(a.asname or a.name).split(".")[0]] = node.lineno
        elif isinstance(node, (ast.FunctionDef, ast.ClassDef)):
            defined.add(node.name)
            if isinstance(node, ast.FunctionDef):
                defined.update(a.arg for a in node.args.args + node.args.kwonlyargs)
                if node.args.vararg: defined.add(node.args.vararg.arg)
        elif isinstance(node, ast.Lambda):
            defined.update(a.arg for a in node.args.args)
        elif isinstance(node, ast.Name):
            (used if isinstance(node.ctx, ast.Load) else defined).add(node.id)
        elif isinstance(node, ast.arg):
            defined.add(node.arg)
        elif isinstance(node, ast.ExceptHandler) and node.name:
            defined.add(node.name)
    for name in sorted(used - defined - set(imported)):
        print(f"{path}: undefined name {name}")
    for name, line in imported.items():
        if name not in used and not path.endswith("__init__.py"):
            print(f"{path}:{line}: unused import {name}")


for p in sys.argv[1:]:
    check(p)
