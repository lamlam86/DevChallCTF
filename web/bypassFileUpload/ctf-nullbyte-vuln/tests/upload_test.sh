#!/usr/bin/env bash
set -e

VULN_URL="http://localhost:8081/"

FILES_DIR="$(cd "$(dirname "$0")"/sample_files && pwd)"

echo "Uploading sample.png to vulnerable..."
curl -s -F "file=@${FILES_DIR}/sample.png" ${VULN_URL} | sed -n '1,6p'

echo "Uploading sample.php to vulnerable..."
curl -s -F "file=@${FILES_DIR}/sample.php" ${VULN_URL} | sed -n '1,6p'

echo "Done."
