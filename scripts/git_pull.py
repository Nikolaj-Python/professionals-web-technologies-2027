#!/usr/bin/env python3
"""
Обновить локальную копию репозитория: git pull origin main

Использование:
  python scripts/git_pull.py
  python scripts/git_pull.py --path /path/to/repo
"""
from __future__ import annotations

import argparse
import subprocess
import sys
from pathlib import Path


def run(cmd: list[str], cwd: Path) -> None:
    print(">", " ".join(cmd))
    result = subprocess.run(
        cmd,
        cwd=cwd,
        capture_output=True,
        text=True,
        encoding="utf-8",
        errors="replace",
    )
    if result.stdout:
        print(result.stdout, end="" if result.stdout.endswith("\n") else result.stdout + "\n")
    if result.stderr:
        print(result.stderr, end="" if result.stderr.endswith("\n") else result.stderr + "\n", file=sys.stderr)
    if result.returncode != 0:
        raise SystemExit(result.returncode)


def main() -> None:
    parser = argparse.ArgumentParser(description="git pull origin main")
    parser.add_argument(
        "--path",
        type=Path,
        default=None,
        help="Путь к репозиторию (по умолчанию — корень проекта, на уровень выше scripts/)",
    )
    parser.add_argument(
        "--remote",
        default="origin",
        help="Имя remote (по умолчанию origin)",
    )
    parser.add_argument(
        "--branch",
        default="main",
        help="Ветка (по умолчанию main)",
    )
    args = parser.parse_args()

    repo_dir = args.path.resolve() if args.path else Path(__file__).resolve().parent.parent

    if not (repo_dir / ".git").exists():
        print(f"Не найден git-репозиторий: {repo_dir}", file=sys.stderr)
        raise SystemExit(1)

    run(["git", "pull", args.remote, args.branch], cwd=repo_dir)
    print("Готово.")


if __name__ == "__main__":
    main()
