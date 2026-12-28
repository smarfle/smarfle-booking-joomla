#!/bin/sh
# Builds dist/mod_smarflebooking_v<version>.zip, the file people install in Joomla.
set -eu
cd "$(dirname "$0")"
v=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' src/mod_smarflebooking/mod_smarflebooking.xml | head -1)
grep -q "\"version\": \"$v\"" src/mod_smarflebooking/media/joomla.asset.json || { echo "joomla.asset.json has another version than $v"; exit 1; }
mkdir -p dist && rm -f dist/*.zip
(cd src/mod_smarflebooking && find . -type f ! -name '.*' | sort | zip -X -q "../../dist/mod_smarflebooking_v$v.zip" -@)
echo "dist/mod_smarflebooking_v$v.zip"
