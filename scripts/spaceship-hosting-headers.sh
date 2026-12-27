#!/usr/bin/env bash
# Print the Spaceship hosting MCP Authorization header.
# Reads the token from a local env file; never writes it into the repo.
set -euo pipefail

ENV_FILE="${SPACESHIP_HOSTING_ENV:-${HOME}/.aprior/hosting.env}"

if [[ ! -f "$ENV_FILE" ]]; then
  echo "missing hosting env file: $ENV_FILE" >&2
  exit 1
fi

token=""
while IFS= read -r line || [[ -n "$line" ]]; do
  [[ "$line" =~ ^[[:space:]]*# ]] && continue
  [[ "$line" != *=* ]] && continue
  key="${line%%=*}"
  val="${line#*=}"
  key="${key#"${key%%[![:space:]]*}"}"
  key="${key%"${key##*[![:space:]]}"}"
  if [[ "$key" == "SPACESHIP_HOSTING_TOKEN" ]]; then
    val="${val#"${val%%[![:space:]]*}"}"
    val="${val%"${val##*[![:space:]]}"}"
    if [[ "$val" == \"*\" ]]; then
      val="${val:1:${#val}-2}"
    elif [[ "$val" == \'*\' ]]; then
      val="${val:1:${#val}-2}"
    fi
    token="$val"
  fi
done < "$ENV_FILE"

if [[ -z "$token" ]]; then
  echo "SPACESHIP_HOSTING_TOKEN missing in $ENV_FILE" >&2
  exit 1
fi

printf 'Authorization: Bearer %s\n' "$token"
