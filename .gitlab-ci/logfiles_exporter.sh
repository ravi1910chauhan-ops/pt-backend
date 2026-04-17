#!/bin/bash

echo "Logfiles exporter: Starting after 60s..."
sleep 60

LOGS="/var/www/html/storage/logs/*log"
TARGET="/proc/1/fd/1" # log to PID 1 (Entrypoint process) STDOUT

while(true)
  do
    echo "Logfiles exporter: Tail ${LOGS} to ${TARGET}"

    timeout --preserve-status --signal=SIGINT --kill-after=3660 3600 \
    bash -c "trap 'exit 0' SIGINT; tail -q -n0 --follow=name --retry ${LOGS} 1>${TARGET} 2>&1;" || \
      {
        echo "Logfiles exporter: Something wrong in tail. Sleep for 1 hour."
        sleep 3600
      }

  done
