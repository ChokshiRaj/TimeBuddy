@echo off
echo Signaling TimeBuddy Daemon to stop...
echo stop > tmp/stop_daemon.txt
echo Signal sent. The daemon will close permanently on the next loop check.
pause
