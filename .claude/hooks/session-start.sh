#!/bin/bash
# Start the Docker daemon if it is not running. In Claude Code cloud sessions
# the environment's setup script starts dockerd only when the container is
# built fresh; the daemon does not survive a session resume.
set -uo pipefail

# Only for cloud sessions; a local machine manages its own Docker.
[ "${CLAUDE_CODE_REMOTE:-}" = "true" ] || exit 0
# Nothing to do if Docker is not installed or is already answering.
command -v dockerd >/dev/null || exit 0
docker info >/dev/null 2>&1 && exit 0

rm -f /var/run/docker.pid
nohup dockerd >/tmp/dockerd.log 2>&1 &
for _ in $(seq 60); do
  docker info >/dev/null 2>&1 && { echo "Started dockerd."; exit 0; }
  sleep 1
done
echo "dockerd did not answer within 60s; see /tmp/dockerd.log" >&2
exit 1
