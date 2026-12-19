NURO UI HOTFIX

Includes:
- Both VPNBot variants: reset user step/data before returning the persistent home reply keyboard.
- RTL and LTR panel styles: mobile layout hardening for width, cards, forms, tables, modal, and bottom navigation.

Install from /root/nuro/updates after uploading this ZIP:
  unzip -o ali-rivex-ui-hotfix.zip -d /srv/rivex
  php -l /srv/rivex/vpnbot/update/index.php
  php -l /srv/rivex/vpnbot/Default/index.php
  php -l /srv/rivex/panel/inc/layout_head.php

Take a full backup before applying. CSS and PHP syntax checks do not replace testing on an actual phone.
